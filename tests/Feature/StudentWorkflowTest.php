<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Schedule;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentWorkflowTest extends TestCase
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
            'class_name' => 'XI-2',
            'points' => 10,
            'status' => 'active',
        ]);
    }

    public function test_student_dashboard_and_schedules_show_attendance_rate_and_badges(): void
    {
        // Empty schedules -> 0% attendanceRate without division by zero
        $this->actingAs($this->student)->get(route('student.dashboard'))
            ->assertStatus(200)
            ->assertSee('0%');

        $otherStudent = User::factory()->create(['role' => 'student', 'status' => 'active', 'points' => 5]);

        $schedule = Schedule::create([
            'title' => 'Conversation Club',
            'topic' => 'Travel',
            'date' => now()->addDay()->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'created_by' => $this->admin->id,
        ]);

        $unrecordedSchedule = Schedule::create([
            'title' => 'Debate Club',
            'topic' => 'Tech',
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'created_by' => $this->admin->id,
        ]);

        Attendance::create([
            'schedule_id' => $schedule->id,
            'user_id' => $this->student->id,
            'status' => 'present',
        ]);

        Attendance::create([
            'schedule_id' => $unrecordedSchedule->id,
            'user_id' => $otherStudent->id,
            'status' => 'absent',
        ]);

        $this->actingAs($this->student)->get(route('student.dashboard'))
            ->assertStatus(200)
            ->assertSee('50%')
            ->assertSee($this->student->name);

        $this->actingAs($this->student)->get(route('student.schedules'))
            ->assertStatus(200)
            ->assertSee('Conversation Club')
            ->assertSee('Hadir')
            ->assertSee('Debate Club')
            ->assertSee('Belum Diabsen');

        $this->actingAs($this->admin)->get(route('student.schedules'))->assertStatus(403);
    }

    public function test_student_can_view_approved_materials_and_submit_pending_material(): void
    {
        Material::create([
            'user_id' => $this->admin->id,
            'title' => 'Approved Guide',
            'type' => 'note',
            'status' => 'approved',
        ]);

        $this->actingAs($this->student)->post(route('student.materials.submit'), [
            'title' => 'Invalid URL',
            'type' => 'link',
            'url' => 'not-a-valid-url',
        ])->assertSessionHasErrors('url');

        $this->actingAs($this->admin)->get(route('student.materials'))->assertStatus(403);

        $this->actingAs($this->student)->post(route('student.materials.submit'), [
            'title' => 'Student Notes',
            'type' => 'note',
            'description' => 'My notes',
        ])->assertRedirect();

        $this->assertDatabaseHas('materials', [
            'user_id' => $this->student->id,
            'title' => 'Student Notes',
            'status' => 'pending',
        ]);

        $this->actingAs($this->student)->get(route('student.materials'))
            ->assertStatus(200)
            ->assertSee('Approved Guide')
            ->assertSee('Student Notes')
            ->assertSee('Menunggu Review Pembina');
    }

    public function test_student_assignment_submission_preserves_existing_file_on_text_update(): void
    {
        Storage::fake('public');

        $assignment = Assignment::create([
            'title' => 'Reading Comprehension',
            'instructions' => 'Summarize the article.',
            'deadline' => now()->addDays(3),
            'max_points' => 100,
        ]);

        $file = UploadedFile::fake()->create('answer.pdf', 120);
        $this->actingAs($this->student)->post(route('student.assignments.submit', $assignment), [
            'content' => 'First draft',
            'file' => $file,
        ])->assertRedirect();

        $submission = Submission::where('assignment_id', $assignment->id)->firstOrFail();
        $originalPath = $submission->file_path;
        $this->assertNotNull($originalPath);

        // Update text without re-uploading file -> file_path must remain preserved
        $this->actingAs($this->student)->post(route('student.assignments.submit', $assignment), [
            'content' => 'Updated draft',
        ])->assertRedirect();

        $this->assertEquals('Updated draft', $submission->fresh()->content);
        $this->assertEquals($originalPath, $submission->fresh()->file_path);
    }

    public function test_student_can_play_quiz_game_and_earn_points(): void
    {
        // Empty quiz returns back without creating attempt
        $this->actingAs($this->student)->post(route('student.games.submit'), [])->assertRedirect();
        $this->assertEquals(0, QuizAttempt::count());

        $q1 = QuizQuestion::create([
            'question' => 'Past tense of go?',
            'option_a' => 'Goed',
            'option_b' => 'Went',
            'option_c' => 'Gone',
            'option_d' => 'Going',
            'correct_option' => 'b',
            'points' => 10,
            'created_by' => $this->admin->id,
        ]);

        $q2 = QuizQuestion::create([
            'question' => 'Plural of child?',
            'option_a' => 'Childs',
            'option_b' => 'Childes',
            'option_c' => 'Children',
            'option_d' => 'Child',
            'correct_option' => 'c',
            'points' => 15,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->student)->post(route('student.games.submit'), [
            'answers' => [
                $q1->id => 'b',
                $q2->id => 'a',
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('quiz_attempts', [
            'user_id' => $this->student->id,
            'score' => 1,
            'total_questions' => 2,
            'points_earned' => 10,
        ]);

        $this->assertEquals(20, $this->student->fresh()->points);
    }
}
