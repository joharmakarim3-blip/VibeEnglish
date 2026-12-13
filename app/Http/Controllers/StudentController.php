<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Schedule;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $upcomingSchedules = Schedule::where('date', '>=', now()->toDateString())->orderBy('date')->take(3)->get();
        $announcements = Announcement::latest()->take(3)->get();

        $totalSessions = Schedule::count();
        $presentCount = Attendance::where('user_id', $user->id)->where('status', 'present')->count();
        $attendanceRate = $totalSessions > 0 ? round(($presentCount / $totalSessions) * 100) : 0;

        $leaderboard = User::where('role', 'student')
            ->where('status', 'active')
            ->orderByDesc('points')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'user',
            'upcomingSchedules',
            'announcements',
            'attendanceRate',
            'presentCount',
            'totalSessions',
            'leaderboard'
        ));
    }

    public function schedules()
    {
        $schedules = Schedule::orderByDesc('date')->orderByDesc('start_time')->orderByDesc('id')->paginate(5);
        $myAttendances = Attendance::where('user_id', Auth::user()->id)->pluck('status', 'schedule_id');

        return view('student.schedules', compact('schedules', 'myAttendances'));
    }

    public function materials()
    {
        $approvedMaterials = Material::with(['author', 'schedule'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        $myMaterials = Material::with('schedule')
            ->where('user_id', Auth::user()->id)
            ->latest()
            ->get();

        $schedules = Schedule::orderByDesc('date')->get();

        return view('student.materials', compact('approvedMaterials', 'myMaterials', 'schedules'));
    }

    public function submitMaterial(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'schedule_id' => ['nullable', 'exists:schedules,id'],
            'type' => ['required', 'in:note,link,file'],
            'url' => ['nullable', 'url'],
            'file' => ['nullable', 'file', 'max:5120'],
            'description' => ['nullable', 'string'],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');
        }

        Material::create([
            'schedule_id' => $data['schedule_id'] ?? null,
            'user_id' => Auth::user()->id,
            'title' => $data['title'],
            'type' => $data['type'],
            'url' => $data['url'] ?? null,
            'file_path' => $filePath,
            'description' => $data['description'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Materi kamu berhasil dikirim! Pembina akan meninjaunya segera.');
    }

    public function assignments()
    {
        $assignments = Assignment::with('schedule')->latest()->get();
        $mySubmissions = Submission::where('user_id', Auth::user()->id)
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments', compact('assignments', 'mySubmissions'));
    }

    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'file' => ['nullable', 'file', 'max:5120'],
        ]);

        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('user_id', Auth::user()->id)
            ->first();

        $filePath = $existing ? $existing->file_path : null;
        if ($request->hasFile('file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        if ($existing) {
            $existing->update([
                'content' => $data['content'],
                'file_path' => $filePath,
            ]);
        } else {
            Submission::create([
                'assignment_id' => $assignment->id,
                'user_id' => Auth::user()->id,
                'content' => $data['content'],
                'file_path' => $filePath,
            ]);
        }

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function games()
    {
        $quizzes = Quiz::with(['schedule', 'questions'])
            ->withCount('questions')
            ->latest()
            ->get();

        $attempts = QuizAttempt::with('quiz')
            ->where('user_id', Auth::user()->id)
            ->latest()
            ->take(8)
            ->get();

        $bestAttempts = QuizAttempt::where('user_id', Auth::user()->id)
            ->whereNotNull('quiz_id')
            ->get()
            ->groupBy('quiz_id')
            ->map(fn ($items) => $items->sortByDesc('score')->first());

        return view('student.games', compact('quizzes', 'attempts', 'bestAttempts'));
    }

    public function showQuiz(Quiz $quiz)
    {
        $quiz->load(['schedule', 'questions']);
        $quizAttempts = QuizAttempt::where('user_id', Auth::user()->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->take(5)
            ->get();

        return view('student.quiz-play', compact('quiz', 'quizAttempts'));
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $questions = $quiz->questions()->get();
        if ($questions->isEmpty()) {
            return redirect()->route('student.games');
        }

        $data = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['required', 'string', 'max:10'],
        ]);

        $answers = $data['answers'] ?? [];
        $correctCount = 0;
        $pointsEarned = 0;

        foreach ($questions as $q) {
            $validOptions = $q->resolvedOptions();
            $chosen = isset($answers[$q->id]) ? strtolower((string) $answers[$q->id]) : null;

            if ($chosen !== null && array_key_exists($chosen, $validOptions) && $chosen === strtolower($q->correct_option)) {
                $correctCount++;
                $pointsEarned += $q->points;
            }
        }

        $user = Auth::user();

        DB::transaction(function () use ($quiz, $user, $correctCount, $questions, $pointsEarned) {
            QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => $user->id,
                'score' => $correctCount,
                'total_questions' => $questions->count(),
                'points_earned' => $pointsEarned,
            ]);

            if ($pointsEarned > 0) {
                User::whereKey($user->id)->increment('points', $pointsEarned);
            }
        });

        return redirect()
            ->route('student.games')
            ->with('success', "Kuis \"{$quiz->title}\" selesai! Kamu menjawab benar {$correctCount} dari {$questions->count()} soal dan mendapat +{$pointsEarned} Joyful Points!");
    }
}
