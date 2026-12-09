<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\QuizAttempt;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrmToRawSqlParityTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_1_single_table_leaderboard_orm_matches_raw_sql(): void
    {
        User::factory()->create(['name' => 'Admin', 'role' => 'admin', 'status' => 'active', 'points' => 500]);
        User::factory()->create(['name' => 'Inactive Student', 'role' => 'student', 'status' => 'inactive', 'points' => 400]);

        $students = [
            ['name' => 'Siti', 'points' => 80],
            ['name' => 'Budi', 'points' => 120],
            ['name' => 'Andi', 'points' => 95],
            ['name' => 'Rina', 'points' => 60],
            ['name' => 'Dewi', 'points' => 150],
            ['name' => 'Rizky', 'points' => 45],
        ];

        foreach ($students as $s) {
            User::factory()->create([
                'name' => $s['name'],
                'role' => 'student',
                'class_name' => 'XI-1',
                'status' => 'active',
                'points' => $s['points'],
            ]);
        }

        // ORM (StudentController@dashboard)
        $ormLeaderboard = User::where('role', 'student')
            ->where('status', 'active')
            ->orderByDesc('points')
            ->take(5)
            ->get();

        // Raw SQL with parameter binding
        $rawLeaderboard = DB::select(
            'SELECT id, name, email, role, class_name, points, status
             FROM users
             WHERE role = ? AND status = ?
             ORDER BY points DESC
             LIMIT ?',
            ['student', 'active', 5]
        );

        $this->assertCount(5, $rawLeaderboard);
        $this->assertSame(
            $ormLeaderboard->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'points' => (int) $u->points,
            ])->all(),
            array_map(fn (object $r) => [
                'id' => (int) $r->id,
                'name' => $r->name,
                'points' => (int) $r->points,
            ], $rawLeaderboard)
        );
    }

    public function test_process_2_belongs_to_student_materials_with_schedule_matches_left_join_raw_sql(): void
    {
        $admin = User::factory()->create(['name' => 'Ms. Sarah', 'role' => 'admin']);
        $student1 = User::factory()->create(['name' => 'Andi', 'role' => 'student']);
        $student2 = User::factory()->create(['name' => 'Siti', 'role' => 'student']);

        $schedule = Schedule::create([
            'title' => 'Grammar Bootcamp',
            'topic' => 'Present Perfect',
            'date' => now()->addDay()->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'created_by' => $admin->id,
        ]);

        $m1 = Material::create([
            'schedule_id' => $schedule->id,
            'user_id' => $student1->id,
            'title' => 'Present Perfect Summary',
            'type' => 'note',
            'description' => 'Notes from session.',
            'status' => 'pending',
        ]);
        $m1->timestamps = false;
        $m1->update(['created_at' => now()->subHour()]);

        $m2 = Material::create([
            'schedule_id' => null,
            'user_id' => $student1->id,
            'title' => 'General Vocab List',
            'type' => 'note',
            'description' => '50 daily words.',
            'status' => 'approved',
        ]);
        $m2->timestamps = false;
        $m2->update(['created_at' => now()]);

        Material::create([
            'schedule_id' => $schedule->id,
            'user_id' => $student2->id,
            'title' => 'Siti Notes',
            'type' => 'note',
            'status' => 'approved',
        ]);

        // ORM (StudentController@materials)
        $ormMyMaterials = Material::with('schedule')
            ->where('user_id', $student1->id)
            ->latest()
            ->get();

        // Raw SQL with LEFT JOIN and parameter binding
        $rawMyMaterials = DB::select(
            'SELECT materials.id,
                    materials.title,
                    materials.description,
                    materials.status,
                    materials.schedule_id,
                    schedules.title AS schedule_title
             FROM materials
             LEFT JOIN schedules ON schedules.id = materials.schedule_id
             WHERE materials.user_id = ?
             ORDER BY materials.created_at DESC',
            [$student1->id]
        );

        $this->assertCount(2, $rawMyMaterials);
        $this->assertSame(
            $ormMyMaterials->map(fn (Material $m) => [
                'id' => $m->id,
                'title' => $m->title,
                'status' => $m->status,
                'schedule_title' => $m->schedule?->title,
            ])->all(),
            array_map(fn (object $r) => [
                'id' => (int) $r->id,
                'title' => $r->title,
                'status' => $r->status,
                'schedule_title' => $r->schedule_title,
            ], $rawMyMaterials)
        );
    }

    public function test_process_3_multi_relation_approved_materials_matches_join_raw_sql(): void
    {
        $admin = User::factory()->create(['name' => 'Ms. Clara', 'role' => 'admin']);
        $student = User::factory()->create(['name' => 'Budi Santoso', 'role' => 'student']);

        $schedule = Schedule::create([
            'title' => 'Public Speaking Day',
            'topic' => 'Confidence & Intonation',
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'created_by' => $admin->id,
        ]);

        $m1 = Material::create([
            'schedule_id' => $schedule->id,
            'user_id' => $admin->id,
            'title' => 'Intonation Guide',
            'type' => 'note',
            'description' => 'Tips for speaking clearly.',
            'status' => 'approved',
        ]);
        $m1->timestamps = false;
        $m1->update(['created_at' => now()->subMinutes(10)]);

        $m2 = Material::create([
            'schedule_id' => null,
            'user_id' => $student->id,
            'title' => 'Daily Idioms List',
            'type' => 'note',
            'description' => 'Common English idioms.',
            'status' => 'approved',
        ]);
        $m2->timestamps = false;
        $m2->update(['created_at' => now()]);

        Material::create([
            'schedule_id' => $schedule->id,
            'user_id' => $student->id,
            'title' => 'Draft Notes',
            'type' => 'note',
            'status' => 'pending',
        ]);

        // ORM (StudentController@materials)
        $ormMaterials = Material::with(['author', 'schedule'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        // Raw SQL with INNER JOIN (users) + LEFT JOIN (schedules) and parameter binding
        $rawMaterials = DB::select(
            'SELECT materials.id,
                    materials.title,
                    materials.type,
                    materials.description,
                    materials.status,
                    users.name AS author_name,
                    schedules.title AS schedule_title
             FROM materials
             INNER JOIN users ON users.id = materials.user_id
             LEFT JOIN schedules ON schedules.id = materials.schedule_id
             WHERE materials.status = ?
             ORDER BY materials.created_at DESC',
            ['approved']
        );

        $this->assertCount(2, $rawMaterials);
        $this->assertSame(
            $ormMaterials->map(fn (Material $m) => [
                'id' => $m->id,
                'title' => $m->title,
                'author_name' => $m->author->name,
                'schedule_title' => $m->schedule?->title,
            ])->all(),
            array_map(fn (object $r) => [
                'id' => (int) $r->id,
                'title' => $r->title,
                'author_name' => $r->author_name,
                'schedule_title' => $r->schedule_title,
            ], $rawMaterials)
        );
    }

    public function test_process_4_database_transaction_quiz_submission_matches_raw_sql_transaction(): void
    {
        $studentOrm = User::factory()->create(['role' => 'student', 'points' => 10, 'status' => 'active']);
        $studentRaw = User::factory()->create(['role' => 'student', 'points' => 10, 'status' => 'active']);

        $correctCount = 3;
        $totalQuestions = 4;
        $pointsEarned = 30;

        // ORM Transaction (StudentController@submitGame)
        DB::transaction(function () use ($studentOrm, $correctCount, $totalQuestions, $pointsEarned) {
            QuizAttempt::create([
                'user_id' => $studentOrm->id,
                'score' => $correctCount,
                'total_questions' => $totalQuestions,
                'points_earned' => $pointsEarned,
            ]);

            if ($pointsEarned > 0) {
                $studentOrm->increment('points', $pointsEarned);
            }
        });

        // Raw SQL Transaction with BEGIN, INSERT, UPDATE, COMMIT, ROLLBACK
        try {
            DB::beginTransaction();

            DB::insert(
                'INSERT INTO quiz_attempts (user_id, score, total_questions, points_earned, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$studentRaw->id, $correctCount, $totalQuestions, $pointsEarned, now(), now()]
            );

            DB::update(
                'UPDATE users SET points = points + ?, updated_at = ? WHERE id = ?',
                [$pointsEarned, now(), $studentRaw->id]
            );

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->assertSame($studentOrm->fresh()->points, $studentRaw->fresh()->points);
        $this->assertSame(40, $studentRaw->fresh()->points);

        $ormAttempt = QuizAttempt::where('user_id', $studentOrm->id)->firstOrFail();
        $rawAttempt = QuizAttempt::where('user_id', $studentRaw->id)->firstOrFail();

        $this->assertSame($ormAttempt->score, $rawAttempt->score);
        $this->assertSame($ormAttempt->total_questions, $rawAttempt->total_questions);
        $this->assertSame($ormAttempt->points_earned, $rawAttempt->points_earned);
    }

    public function test_process_5_aggregation_class_statistics_matches_raw_sql(): void
    {
        User::factory()->create(['role' => 'student', 'class_name' => 'XI-PPLG-1', 'points' => 50, 'status' => 'active']);
        User::factory()->create(['role' => 'student', 'class_name' => 'XI-PPLG-1', 'points' => 70, 'status' => 'active']);
        User::factory()->create(['role' => 'student', 'class_name' => 'XI-PPLG-2', 'points' => 150, 'status' => 'active']);
        User::factory()->create(['role' => 'student', 'class_name' => 'XI-PPLG-2', 'points' => 90, 'status' => 'inactive']);
        User::factory()->create(['role' => 'admin', 'class_name' => 'Admin', 'points' => 0, 'status' => 'active']);

        // ORM Aggregation (AdminController@students)
        $ormStats = User::select(
            'class_name',
            DB::raw('COUNT(id) as total_students'),
            DB::raw('SUM(points) as total_points'),
            DB::raw('AVG(points) as avg_points')
        )
            ->where('role', 'student')
            ->where('status', 'active')
            ->whereNotNull('class_name')
            ->groupBy('class_name')
            ->havingRaw('COUNT(id) >= ?', [1])
            ->orderByDesc('total_points')
            ->get();

        // Raw SQL Aggregation with COUNT, SUM, AVG, GROUP BY, HAVING, and parameter binding
        $rawStats = DB::select(
            'SELECT class_name,
                    COUNT(id) AS total_students,
                    SUM(points) AS total_points,
                    AVG(points) AS avg_points
             FROM users
             WHERE role = ?
               AND status = ?
               AND class_name IS NOT NULL
             GROUP BY class_name
             HAVING COUNT(id) >= ?
             ORDER BY total_points DESC',
            ['student', 'active', 1]
        );

        $this->assertSame(
            $ormStats->map(fn ($s) => [
                'class_name' => $s->class_name,
                'total_students' => (int) $s->total_students,
                'total_points' => (int) $s->total_points,
                'avg_points' => round((float) $s->avg_points, 2),
            ])->all(),
            array_map(fn (object $r) => [
                'class_name' => $r->class_name,
                'total_students' => (int) $r->total_students,
                'total_points' => (int) $r->total_points,
                'avg_points' => round((float) $r->avg_points, 2),
            ], $rawStats)
        );
    }
}
