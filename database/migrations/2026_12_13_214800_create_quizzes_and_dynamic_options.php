<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('schedule_id')->nullable()->constrained('schedules')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->foreignId('quiz_id')->nullable()->after('id')->constrained('quizzes')->cascadeOnDelete();
            $table->json('options')->nullable()->after('question');
            $table->string('option_a')->nullable()->change();
            $table->string('option_b')->nullable()->change();
            $table->string('option_c')->nullable()->change();
            $table->string('option_d')->nullable()->change();
            $table->string('correct_option', 10)->change();
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->foreignId('quiz_id')->nullable()->after('id')->constrained('quizzes')->nullOnDelete();
        });

        // Migrasikan soal lama (jika ada) ke dalam satu paket kuis default agar data tidak hilang
        $legacyQuestions = DB::table('quiz_questions')->whereNull('quiz_id')->orderBy('id')->get();
        if ($legacyQuestions->isNotEmpty()) {
            $creatorId = $legacyQuestions->first()->created_by
                ?? DB::table('users')->where('role', 'admin')->value('id')
                ?? DB::table('users')->value('id');

            if ($creatorId) {
                $now = now();
                $defaultQuizId = DB::table('quizzes')->insertGetId([
                    'title' => 'Kuis Latihan Dasar',
                    'description' => 'Kumpulan soal latihan bahasa Inggris.',
                    'schedule_id' => null,
                    'created_by' => $creatorId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($legacyQuestions as $q) {
                    $options = array_filter([
                        'a' => $q->option_a,
                        'b' => $q->option_b,
                        'c' => $q->option_c,
                        'd' => $q->option_d,
                    ], fn ($v) => $v !== null && $v !== '');

                    DB::table('quiz_questions')
                        ->where('id', $q->id)
                        ->update([
                            'quiz_id' => $defaultQuizId,
                            'options' => json_encode($options),
                        ]);
                }

                DB::table('quiz_attempts')
                    ->whereNull('quiz_id')
                    ->update(['quiz_id' => $defaultQuizId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quiz_id');
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quiz_id');
            $table->dropColumn('options');
        });

        Schema::dropIfExists('quizzes');
    }
};
