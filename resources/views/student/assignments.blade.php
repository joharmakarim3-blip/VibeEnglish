@extends('layouts.app')

@section('title', 'Tugas Saya — VibeEnglish')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-xl font-bold text-[#14283f]">Tugas</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kumpulkan jawaban tugas dan lihat nilai serta feedback pembina.</p>
    </div>

    <div class="space-y-4">
        @forelse($assignments as $a)
            @php $sub = $mySubmissions[$a->id] ?? null; @endphp
            <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] space-y-3.5">
                <div class="flex flex-wrap justify-between items-start gap-2">
                    <div>
                        <h3 class="font-semibold text-[#14283f] text-base">{{ $a->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Deadline: {{ $a->deadline->format('d M Y, H:i') }}</p>
                    </div>
                    @if($sub && !is_null($sub->score))
                        <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">Nilai: {{ $sub->score }} / {{ $a->max_points }}</span>
                    @elseif($sub)
                        <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">Sudah Dikumpulkan</span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">Belum Dikumpulkan</span>
                    @endif
                </div>

                <p class="text-sm text-slate-600">{{ $a->instructions }}</p>

                @if($sub && $sub->feedback)
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                        <span class="font-semibold">Feedback Pembina:</span> {{ $sub->feedback }}
                    </div>
                @endif

                <form method="POST" action="{{ route('student.assignments.submit', $a) }}" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-[#efeae0]">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jawaban</label>
                        <textarea name="content" rows="3" required placeholder="Tulis jawaban Anda di sini..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">{{ $sub->content ?? '' }}</textarea>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="space-y-1">
                            <input type="file" name="file" class="text-xs text-slate-600">
                            @if($sub && $sub->file_path)
                                <p class="text-xs text-slate-500">
                                    Lampiran tersimpan:
                                    <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="font-semibold text-[#14283f] hover:underline">Lihat file</a>
                                </p>
                            @endif
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#14283f] text-white font-semibold text-xs hover:bg-[#1e3a59] transition">
                            {{ $sub ? 'Perbarui Jawaban' : 'Kumpulkan Tugas' }}
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada tugas saat ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
