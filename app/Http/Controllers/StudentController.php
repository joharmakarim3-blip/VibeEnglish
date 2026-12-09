<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Schedule;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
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

    public function schedules(Request $request)
    {
        $schedules = Schedule::orderByDesc('date')->get();
        $myAttendances = Attendance::where('user_id', $request->user()->id)->pluck('status', 'schedule_id');

        return view('student.schedules', compact('schedules', 'myAttendances'));
    }

    public function materials(Request $request)
    {
        $approvedMaterials = Material::with(['author', 'schedule'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        $myMaterials = Material::with('schedule')
            ->where('user_id', $request->user()->id)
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
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'type' => $data['type'],
            'url' => $data['url'] ?? null,
            'file_path' => $filePath,
            'description' => $data['description'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Materi kamu berhasil dikirim! Pembina akan meninjaunya segera.');
    }

    public function assignments(Request $request)
    {
        $assignments = Assignment::with('schedule')->latest()->get();
        $mySubmissions = Submission::where('user_id', $request->user()->id)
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
            ->where('user_id', $request->user()->id)
            ->first();

        $filePath = $existing?->file_path;
        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => $request->user()->id,
            ],
            [
                'content' => $data['content'],
                'file_path' => $filePath,
            ]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function games(Request $request)
    {
        $questions = \App\Models\QuizQuestion::latest()->get();
        $attempts = \App\Models\QuizAttempt::where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get();

        return view('student.games', compact('questions', 'attempts'));
    }

    public function submitGame(Request $request)
    {
        $questions = \App\Models\QuizQuestion::all();
        if ($questions->isEmpty()) {
            return back();
        }

        $data = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['in:a,b,c,d'],
        ]);

        $answers = $data['answers'] ?? [];
        $correctCount = 0;
        $pointsEarned = 0;

        foreach ($questions as $q) {
            if (isset($answers[$q->id]) && $answers[$q->id] === $q->correct_option) {
                $correctCount++;
                $pointsEarned += $q->points;
            }
        }

        DB::transaction(function () use ($request, $questions, $correctCount, $pointsEarned) {
            \App\Models\QuizAttempt::create([
                'user_id' => $request->user()->id,
                'score' => $correctCount,
                'total_questions' => $questions->count(),
                'points_earned' => $pointsEarned,
            ]);

            if ($pointsEarned > 0) {
                $request->user()->increment('points', $pointsEarned);
            }
        });

        return back()->with('success', "Game selesai! Kamu menjawab benar {$correctCount} dari {$questions->count()} soal dan mendapat +{$pointsEarned} Joyful Points!");
    }
}
