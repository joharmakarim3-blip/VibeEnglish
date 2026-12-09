<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_upcoming_schedules_and_announcements(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Belum ada jadwal terdekat.')
            ->assertSee('Belum ada pengumuman.');

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        Schedule::create([
            'title' => 'Past Session',
            'topic' => 'Old Topic',
            'date' => now()->subDays(2)->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'created_by' => $admin->id,
        ]);

        for ($i = 1; $i <= 4; $i++) {
            Schedule::create([
                'title' => "Upcoming Session {$i}",
                'topic' => "Topic {$i}",
                'date' => now()->addDays($i)->toDateString(),
                'start_time' => '15:30',
                'end_time' => '17:00',
                'location' => 'English Lab',
                'created_by' => $admin->id,
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            Announcement::create([
                'title' => "Info Ekskul {$i}",
                'body' => "Isi {$i}",
                'user_id' => $admin->id,
            ]);
        }

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Upcoming Session 1');
        $response->assertSee('Upcoming Session 3');
        $response->assertDontSee('Upcoming Session 4');
        $response->assertDontSee('Past Session');
    }

    public function test_student_can_register_and_receives_welcome_points(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'class_name' => 'PPLG XI-2',
            'email' => 'budi@vibeenglish.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'budi@vibeenglish.test',
            'role' => 'student',
            'points' => 10,
            'status' => 'active',
        ]);
    }

    public function test_register_rejects_duplicate_email_and_short_password(): void
    {
        User::factory()->create(['email' => 'dup@vibeenglish.test']);

        $response = $this->post('/register', [
            'name' => 'Test',
            'class_name' => 'XI-1',
            'email' => 'dup@vibeenglish.test',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_and_student_redirect_to_respective_dashboards_on_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@vibeenglish.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $student = User::factory()->create([
            'email' => 'siswa@vibeenglish.test',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'active',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect(route('landing'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'inactive@vibeenglish.test',
            'password' => Hash::make('password'),
            'role' => 'student',
            'status' => 'inactive',
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@vibeenglish.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_middleware_blocks_cross_role_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'status' => 'active']);

        $this->actingAs($student)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($admin)->get('/student/dashboard')->assertStatus(403);
    }
}
