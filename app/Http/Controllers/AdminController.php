<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Schedule;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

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

    public function students(Request $request)
    {
        if ($request->ajax()) {
            $query = User::where('role', 'student')
                ->select(['id', 'name', 'class_name', 'email', 'points', 'status']);

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('points', fn (User $student) => $student->points . ' pts')
                ->editColumn('status', function (User $student) {
                    $isActive = $student->status === 'active';
                    $badgeClass = $isActive
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                        : 'bg-slate-100 text-slate-600';
                    $label = $isActive ? 'Aktif' : 'Nonaktif';

                    return '<span class="px-2 py-0.5 rounded-md text-xs font-medium ' . $badgeClass . '">' . $label . '</span>';
                })
                ->addColumn('action', function (User $student) {
                    $deleteUrl = e(route('admin.students.delete', $student));
                    $confirmText = e('Hapus akun siswa ' . $student->name . '?');

                    return '<form method="POST" action="' . $deleteUrl . '" data-confirm="' . $confirmText . '" onsubmit="return confirm(this.dataset.confirm)" class="inline">'
                        . csrf_field()
                        . method_field('DELETE')
                        . '<button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-md text-rose-600 hover:bg-rose-50 transition">Hapus</button>'
                        . '</form>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('admin.students');
    }

    public function deleteStudent(User $user)
    {
        if ($user->role !== 'student') {
            abort(403);
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun siswa {$name} berhasil dihapus.");
    }

    public function schedules()
    {
        $schedules = Schedule::orderByDesc('date')->orderByDesc('start_time')->orderByDesc('id')->paginate(5);

        return view('admin.schedules', compact('schedules'));
    }

    public function storeSchedule(Request $request)
    {
        if ($request->has('schedules')) {
            $validated = $request->validate([
                'schedules' => ['required', 'array', 'min:1'],
                'schedules.*.title' => ['required', 'string', 'max:255'],
                'schedules.*.topic' => ['required', 'string', 'max:255'],
                'schedules.*.date' => ['required', 'date'],
                'schedules.*.start_time' => ['required'],
                'schedules.*.end_time' => ['required', 'after:schedules.*.start_time'],
                'schedules.*.location' => ['required', 'string', 'max:255'],
                'schedules.*.description' => ['nullable', 'string'],
            ], [
                'schedules.*.end_time.after' => 'Jam selesai harus lebih besar dari jam mulai pada setiap baris pertemuan.',
            ]);

            $items = array_values($validated['schedules']);
            $creatorId = Auth::user()->id;

            DB::transaction(function () use ($items, $creatorId) {
                foreach ($items as $item) {
                    Schedule::create([
                        'title' => $item['title'],
                        'topic' => $item['topic'],
                        'date' => $item['date'],
                        'start_time' => $item['start_time'],
                        'end_time' => $item['end_time'],
                        'location' => $item['location'],
                        'description' => $item['description'] ?? null,
                        'created_by' => $creatorId,
                    ]);
                }
            });

            $count = count($items);
            $message = $count > 1
                ? "{$count} jadwal pertemuan berhasil ditambahkan sekaligus."
                : 'Jadwal pertemuan berhasil ditambahkan.';

            return back()->with('success', $message);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $data['created_by'] = Auth::user()->id;
        Schedule::create($data);

        return back()->with('success', 'Jadwal pertemuan berhasil ditambahkan.');
    }

    public function updateSchedule(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'end_time.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $schedule->update($data);

        return back()->with('success', 'Jadwal pertemuan berhasil diperbarui.');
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
            'user_id' => Auth::user()->id,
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

        $material->update(['status' => 'approved']);

        if ($material->author && $material->author->isStudent()) {
            $material->author->update([
                'points' => $material->author->points + 15,
            ]);
        }

        return back()->with('success', 'Materi siswa disetujui & siswa mendapat +15 Joyful Points!');
    }

    public function deleteMaterial(Material $material)
    {
        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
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
            $attendance = Attendance::where('schedule_id', $schedule->id)
                ->where('user_id', $userId)
                ->first();

            $wasPresent = $attendance && $attendance->status === 'present';

            if ($attendance) {
                $attendance->update(['status' => $status]);
            } else {
                Attendance::create([
                    'schedule_id' => $schedule->id,
                    'user_id' => $userId,
                    'status' => $status,
                ]);
            }

            if ($status === 'present' && ! $wasPresent) {
                $student = User::find($userId);
                if ($student) {
                    $student->update(['points' => $student->points + 10]);
                }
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

        $wasUngraded = is_null($submission->score);
        $submission->update($data);

        if ($wasUngraded && $submission->student) {
            $submission->student->update([
                'points' => $submission->student->points + 20,
            ]);
        }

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

        $data['user_id'] = Auth::user()->id;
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
        $quizzes = Quiz::with(['schedule', 'questions'])
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->get();
        $schedules = Schedule::orderByDesc('date')->get();

        return view('admin.games', compact('quizzes', 'schedules'));
    }

    public function storeQuiz(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'schedule_id' => ['nullable', 'exists:schedules,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question' => ['required', 'string', 'max:500'],
            'questions.*.points' => ['required', 'integer', 'min:5', 'max:100'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:10'],
            'questions.*.options.*' => ['required', 'string', 'max:255'],
            'questions.*.correct_index' => ['required'],
        ], [
            'questions.required' => 'Minimal harus ada 1 soal di dalam kuis.',
            'questions.*.options.min' => 'Setiap soal minimal harus memiliki 2 opsi pilihan ganda.',
            'questions.*.options.max' => 'Setiap soal maksimal memiliki 10 opsi pilihan ganda.',
            'questions.*.options.*.required' => 'Semua kolom opsi pilihan ganda harus diisi.',
        ]);

        $creatorId = Auth::user()->id;

        DB::transaction(function () use ($data, $creatorId) {
            $quiz = Quiz::create([
                'title' => $data['title'],
                'schedule_id' => $data['schedule_id'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by' => $creatorId,
            ]);

            foreach ($data['questions'] as $item) {
                QuizQuestion::create($this->buildQuestionPayload($item, $quiz->id, $creatorId));
            }
        });

        $questionCount = count($data['questions']);

        return back()->with('success', "Paket kuis \"{$data['title']}\" dengan {$questionCount} soal berhasil dibuat.");
    }

    public function storeQuizQuestion(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'points' => ['required', 'integer', 'min:5', 'max:100'],
            'options' => ['required', 'array', 'min:2', 'max:10'],
            'options.*' => ['required', 'string', 'max:255'],
            'correct_index' => ['required'],
        ], [
            'options.min' => 'Minimal harus ada 2 opsi pilihan ganda.',
            'options.max' => 'Maksimal 10 opsi pilihan ganda.',
            'options.*.required' => 'Semua kolom opsi pilihan ganda harus diisi.',
        ]);

        QuizQuestion::create($this->buildQuestionPayload($data, $quiz->id, Auth::user()->id));

        return back()->with('success', "Soal baru berhasil ditambahkan ke kuis \"{$quiz->title}\".");
    }

    public function deleteQuiz(Quiz $quiz)
    {
        $title = $quiz->title;
        $quiz->delete();

        return back()->with('success', "Paket kuis \"{$title}\" berhasil dihapus.");
    }

    public function deleteGameQuestion(QuizQuestion $question)
    {
        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    private function buildQuestionPayload(array $item, int $quizId, int $creatorId): array
    {
        $letters = range('a', 'z');
        $mappedOptions = [];
        $correctLetter = 'a';
        $i = 0;

        foreach ($item['options'] as $origKey => $optText) {
            $letter = $letters[$i];
            $mappedOptions[$letter] = trim((string) $optText);

            if ((string) $origKey === (string) $item['correct_index']) {
                $correctLetter = $letter;
            }

            $i++;
        }

        return [
            'quiz_id' => $quizId,
            'question' => $item['question'],
            'options' => $mappedOptions,
            'option_a' => $mappedOptions['a'] ?? null,
            'option_b' => $mappedOptions['b'] ?? null,
            'option_c' => $mappedOptions['c'] ?? null,
            'option_d' => $mappedOptions['d'] ?? null,
            'correct_option' => $correctLetter,
            'points' => (int) $item['points'],
            'created_by' => $creatorId,
        ];
    }
}
