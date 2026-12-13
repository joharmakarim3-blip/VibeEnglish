@extends('layouts.app')

@section('title', 'Tugas & Penilaian — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-4">Buat Tugas</h2>
        <form method="POST" action="{{ route('admin.assignments.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Tugas</label>
                <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertemuan (opsional)</label>
                <select name="schedule_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                    <option value="">Umum</option>
                    @foreach($schedules as $s)
                        <option value="{{ $s->id }}">{{ $s->title }} ({{ $s->date->format('d M Y') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Instruksi</label>
                <textarea name="instructions" rows="3" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deadline</label>
                <input type="datetime-local" name="deadline" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Maksimal Nilai</label>
                <input type="number" name="max_points" value="100" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Buat Tugas
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <h1 class="text-lg font-bold text-[#14283f]">Daftar Tugas & Jawaban Siswa</h1>
        @forelse($assignments as $a)
            <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] space-y-4">
                <div>
                    <h3 class="font-semibold text-[#14283f] text-base">{{ $a->title }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Deadline: {{ $a->deadline->format('d M Y, H:i') }}</p>
                    <p class="text-sm text-slate-600 mt-2">{{ $a->instructions }}</p>
                </div>

                <div class="border-t border-[#efeae0] pt-3.5 space-y-3">
                    <h4 class="text-xs font-semibold text-slate-500">Pengumpulan Siswa ({{ $a->submissions->count() }})</h4>
                    @forelse($a->submissions as $sub)
                        <div class="p-3.5 rounded-lg bg-[#faf8f4] border border-[#efeae0] space-y-2">
                            <div class="flex flex-wrap justify-between items-center gap-2">
                                <span class="font-semibold text-sm text-[#14283f]">{{ $sub->student->name }} <span class="font-normal text-slate-500">({{ $sub->student->class_name }})</span></span>
                                @if(!is_null($sub->score))
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">Nilai: {{ $sub->score }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">Belum Dinilai</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-700">{{ $sub->content }}</p>
                            @if($sub->file_path)
                                <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="inline-block text-xs font-semibold text-[#14283f] hover:underline">Lihat Lampiran →</a>
                            @endif

                            <form method="POST" action="{{ route('admin.submissions.grade', $sub) }}" class="flex flex-wrap gap-2 pt-2">
                                @csrf
                                <input type="number" name="score" value="{{ $sub->score }}" min="0" max="100" placeholder="Nilai (0-100)" required class="w-28 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:border-[#14283f]">
                                <input type="text" name="feedback" value="{{ $sub->feedback }}" placeholder="Feedback (opsional)..." class="flex-1 min-w-[180px] px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs focus:outline-none focus:border-[#14283f]">
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">Simpan Nilai</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada siswa yang mengumpulkan.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada tugas yang dibuat.
            </div>
        @endforelse
    </div>
</div>
@endsection
