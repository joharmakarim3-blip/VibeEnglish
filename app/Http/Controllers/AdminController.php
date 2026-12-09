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

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStudents = User::where('role', 'student')->count();
        $upcomingSchedules = Schedule::where('date', '>=', now()->toDateString())->orderBy('date')->take(3)->get();
        $pendingMaterialsCount = Material::where('status', 'pending')->count();
        $ungradedSubmissionsCount = Submission::whereNull('score')->count();
        $announcements = Announcement::latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'upcomingSchedules',
            'pendingMaterialsCount',
            'ungradedSubmissionsCount',
            'announcements'
        ));
    }

    public function students()
    {
        $students = User::where('role', 'student')->orderByDesc('points')->get();

        $classStats = User::select(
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

        return view('admin.students', compact('students', 'classStats'));
    }

    public function deleteStudent(User $user)
    {
        if ($user->role !== 'student') {
            abort(403);
        }

        DB::table('sessions')->where('user_id', $user->id)->delete();
        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun siswa {$name} berhasil dihapus.");
    }

    public function schedules()
    {
        $schedules = Schedule::orderByDesc('date')->get();

        return view('admin.schedules', compact('schedules'));
    }

    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $data['created_by'] = $request->user()->id;
        Schedule::create($data);

        return back()->with('success', 'Jadwal pertemuan berhasil ditambahkan.');
    }

    public function deleteSchedule(Schedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }

    public function materials()
    {
        $materials = Material::with(['author', 'schedule'])->latest()->get();
        $schedules = Schedule::orderByDesc('date')->get();

        return view('admin.materials', compact('materials', 'schedules'));
    }

    public function storeMaterial(Request $request)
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
            'status' => 'approved',
        ]);

        return back()->with('success', 'Materi berhasil ditambahkan.');
    }

    public function approveMaterial(Material $material)
    {
        if ($material->status === 'approved') {
            return back()->with('success', 'Materi sudah disetujui sebelumnya.');
        }

        DB::transaction(function () use ($material) {
            $material->update(['status' => 'approved']);
            if ($material->author && $material->author->isStudent()) {
                $material->author->increment('points', 15);
            }
        });

        return back()->with('success', 'Materi siswa disetujui & siswa mendapat +15 Joyful Points!');
    }

    public function deleteMaterial(Material $material)
    {
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function attendance(Schedule $schedule)
    {
        $students = User::where('role', 'student')->where('status', 'active')->orderBy('name')->get();
        $existing = Attendance::where('schedule_id', $schedule->id)->pluck('status', 'user_id');

        return view('admin.attendance', compact('schedule', 'students', 'existing'));
    }

    public function saveAttendance(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['required', 'in:present,excused,sick,absent'],
        ]);

        $statuses = $data['statuses'] ?? [];

        foreach ($statuses as $userId => $status) {
            $wasPresent = Attendance::where('schedule_id', $schedule->id)
                ->where('user_id', $userId)
                ->where('status', 'present')
                ->exists();

            Attendance::updateOrCreate(
                ['schedule_id' => $schedule->id, 'user_id' => $userId],
                ['status' => $status]
            );

            if ($status === 'present' && ! $wasPresent) {
                User::where('id', $userId)->increment('points', 10);
            }
        }

        return redirect()->route('admin.schedules')->with('success', 'Absensi pertemuan berhasil disimpan.');
    }

    public function assignments()
    {
        $assignments = Assignment::with(['schedule', 'submissions.student'])->latest()->get();
        $schedules = Schedule::orderByDesc('date')->get();

        return view('admin.assignments', compact('assignments', 'schedules'));
    }

    public function storeAssignment(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'schedule_id' => ['nullable', 'exists:schedules,id'],
            'instructions' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'max_points' => ['required', 'integer', 'min:10', 'max:1000'],
        ]);

        Assignment::create($data);

        return back()->with('success', 'Tugas baru berhasil dibuat.');
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($submission, $data) {
            $wasUngraded = is_null($submission->score);
            $submission->update($data);

            if ($wasUngraded) {
                $submission->student->increment('points', 20);
            }
        });

        return back()->with('success', 'Nilai & feedback berhasil disimpan.');
    }

    public function announcements()
    {
        $announcements = Announcement::with('author')->latest()->get();

        return view('admin.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $data['user_id'] = $request->user()->id;
        Announcement::create($data);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function deleteAnnouncement(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function games()
    {
        $questions = \App\Models\QuizQuestion::latest()->get();

        return view('admin.games', compact('questions'));
    }

    public function storeGameQuestion(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct_option' => ['required', 'in:a,b,c,d'],
            'points' => ['required', 'integer', 'min:5', 'max:100'],
        ]);

        $data['created_by'] = $request->user()->id;
        \App\Models\QuizQuestion::create($data);

        return back()->with('success', 'Soal latihan game berhasil ditambahkan.');
    }

    public function deleteGameQuestion(\App\Models\QuizQuestion $question)
    {
        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
