<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\QuizQuestion;
use App\Models\Schedule;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->student = User::factory()->create([
            'role' => 'student',
            'class_name' => 'XI-1',
            'points' => 0,
            'status' => 'active',
        ]);
    }

    public function test_admin_dashboard_and_student_management(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        Material::create([
            'user_id' => $this->student->id,
            'title' => 'Pending Mat',
            'type' => 'note',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertViewHas('pendingMaterialsCount', 1)
            ->assertViewHas('ungradedSubmissionsCount', 0);

        $topStudent = User::factory()->create([
            'role' => 'student',
            'class_name' => 'XI-2',
            'points' => 50,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->get(route('admin.students'))
            ->assertStatus(200)
            ->assertSeeInOrder([$topStudent->name, $this->student->name]);

        $this->actingAs($this->student)->get(route('admin.students'))->assertStatus(403);

        // Cannot delete another admin
        $otherAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($this->admin)
            ->delete(route('admin.students.delete', $otherAdmin))
            ->assertStatus(403);

        // Can delete student
        $this->actingAs($this->admin)
            ->delete(route('admin.students.delete', $this->student))
            ->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $this->student->id]);
    }

    public function test_admin_can_manage_schedules_and_attendance_without_duplicate_points(): void
    {
        $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
            'title' => 'Grammar Workshop',
            'topic' => 'Tenses',
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'description' => 'Latihan tenses dasar.',
        ])->assertRedirect();

        $schedule = Schedule::firstOrFail();

        // Invalid end_time before start_time
        $this->actingAs($this->admin)->post(route('admin.schedules.store'), [
            'title' => 'Invalid',
            'topic' => 'Test',
            'date' => now()->addDays(3)->toDateString(),
            'start_time' => '17:00',
            'end_time' => '15:00',
            'location' => 'Lab',
        ])->assertSessionHasErrors('end_time');

        // Save attendance present twice -> points only +10 once
        $this->actingAs($this->admin)->post(route('admin.attendance.save', $schedule), [
            'statuses' => [$this->student->id => 'present'],
        ])->assertRedirect(route('admin.schedules'));

        $this->actingAs($this->admin)->post(route('admin.attendance.save', $schedule), [
            'statuses' => [$this->student->id => 'present'],
        ])->assertRedirect(route('admin.schedules'));

        $this->assertEquals(10, $this->student->fresh()->points);

        // Delete schedule
        $this->actingAs($this->admin)
            ->delete(route('admin.schedules.delete', $schedule))
            ->assertRedirect();
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_store_approve_once_and_delete_materials(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('vocab.pdf', 100);
        $this->actingAs($this->admin)->post(route('admin.materials.store'), [
            'title' => 'Materi Pembina',
            'type' => 'file',
            'file' => $file,
            'description' => 'File PDF',
        ])->assertRedirect();

        $adminMat = Material::where('title', 'Materi Pembina')->firstOrFail();
        $this->assertEquals('approved', $adminMat->status);
        $filePath = $adminMat->getAttribute('file_path');
        $this->assertTrue(Storage::disk('public')->exists($filePath));

        // Delete material also removes stored file
        $this->actingAs($this->admin)->delete(route('admin.materials.delete', $adminMat))->assertRedirect();
        $this->assertFalse(Storage::disk('public')->exists($filePath));

        // Pending student material -> approve twice only gives +15 once
        $studentMat = Material::create([
            'user_id' => $this->student->id,
            'title' => 'Catatan Siswa',
            'type' => 'note',
            'description' => 'Idioms list',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin)->post(route('admin.materials.approve', $studentMat))->assertRedirect();
        $this->actingAs($this->admin)->post(route('admin.materials.approve', $studentMat))->assertRedirect();

        $this->assertEquals('approved', $studentMat->fresh()->status);
        $this->assertEquals(15, $this->student->fresh()->points);
    }

    public function test_admin_can_create_assignment_and_grade_submission_once_for_bonus_points(): void
    {
        $this->actingAs($this->admin)->post(route('admin.assignments.store'), [
            'title' => 'Essay Writing',
            'instructions' => 'Tulis 100 kata.',
            'deadline' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'max_points' => 100,
        ])->assertRedirect();

        $assignment = Assignment::firstOrFail();
        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $this->student->id,
            'content' => 'My essay content.',
        ]);

        // Grade first time -> +20 pts
        $this->actingAs($this->admin)->post(route('admin.submissions.grade', $submission), [
            'score' => 90,
            'feedback' => 'Bagus!',
        ])->assertRedirect();

        // Update grade -> no additional +20 pts
        $this->actingAs($this->admin)->post(route('admin.submissions.grade', $submission), [
            'score' => 95,
            'feedback' => 'Sangat bagus!',
        ])->assertRedirect();

        // Invalid score and max_points rejected
        $this->actingAs($this->admin)->post(route('admin.assignments.store'), [
            'title' => 'Invalid Max Points',
            'instructions' => 'Test',
            'deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'max_points' => 5,
        ])->assertSessionHasErrors('max_points');

        $this->actingAs($this->admin)->post(route('admin.submissions.grade', $submission), [
            'score' => 150,
        ])->assertSessionHasErrors('score');

        $this->actingAs($this->student)->get(route('admin.assignments'))->assertStatus(403);

        $this->assertEquals(95, $submission->fresh()->score);
        $this->assertEquals(20, $this->student->fresh()->points);
    }

    public function test_admin_can_manage_announcements_and_game_questions(): void
    {
        $this->actingAs($this->admin)->post(route('admin.announcements.store'), [
            'title' => '',
            'body' => '',
        ])->assertSessionHasErrors(['title', 'body']);

        $this->actingAs($this->student)->get(route('admin.announcements'))->assertStatus(403);

        $this->actingAs($this->admin)->post(route('admin.announcements.store'), [
            'title' => 'Lomba Speech',
            'body' => 'Pendaftaran dibuka.',
        ])->assertRedirect();

        $announcement = Announcement::firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.announcements.delete', $announcement))->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        $this->actingAs($this->admin)->post(route('admin.games.store'), [
            'question' => 'Invalid Q',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'correct_option' => 'z',
            'points' => 1,
        ])->assertSessionHasErrors(['correct_option', 'points']);

        $this->actingAs($this->student)->get(route('admin.games'))->assertStatus(403);

        $this->actingAs($this->admin)->post(route('admin.games.store'), [
            'question' => "Synonym of 'Happy'?",
            'option_a' => 'Sad',
            'option_b' => 'Joyful',
            'option_c' => 'Angry',
            'option_d' => 'Tired',
            'correct_option' => 'b',
            'points' => 15,
        ])->assertRedirect();

        $question = QuizQuestion::firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.games.delete', $question))->assertRedirect();
        $this->assertDatabaseMissing('quiz_questions', ['id' => $question->id]);
    }
}
