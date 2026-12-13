@extends('layouts.app')

@section('title', 'Kuis Latihan — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div>
            <h1 class="text-xl font-bold text-[#14283f]">Paket Kuis Latihan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pilih paket kuis dari pembina dan kumpulkan Joyful Points.</p>
        </div>

        <div class="space-y-3.5">
            @forelse($quizzes as $quiz)
                @php
                    $questionCount = $quiz->questions->count();
                    $maxPoints = $quiz->questions->sum('points');
                    $best = $bestAttempts[$quiz->id] ?? null;
                @endphp
                <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-base text-[#14283f]">{{ $quiz->title }}</h3>
                            @if($best)
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                    Skor Terbaik: {{ $best->score }} / {{ $best->total_questions }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-medium">
                                    Belum Dikerjakan
                                </span>
                            @endif
                        </div>

                        <p class="text-xs text-slate-500">
                            {{ $questionCount }} soal · Maks. <strong class="text-[#a46b27]">+{{ $maxPoints }} pts</strong>
                            @if($quiz->schedule)
                                · {{ $quiz->schedule->title }} ({{ $quiz->schedule->date->format('d M Y') }})
                            @endif
                        </p>

                        @if($quiz->description)
                            <p class="text-xs sm:text-sm text-slate-600 pt-0.5">{{ $quiz->description }}</p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        @if($questionCount > 0)
                            <a href="{{ route('student.games.show', $quiz) }}"
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                                <span>{{ $best ? 'Kerjakan Lagi' : 'Kerjakan Kuis' }}</span>
                                <span>→</span>
                            </a>
                        @else
                            <span class="inline-block px-3.5 py-2 rounded-lg bg-slate-100 text-slate-400 text-xs font-semibold">
                                Belum Ada Soal
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                    Belum ada paket kuis latihan yang tersedia.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-sm font-bold text-[#14283f] mb-3">Riwayat Kuis Saya</h2>
        <div class="space-y-2.5">
            @forelse($attempts as $att)
                <div class="p-3 rounded-lg bg-[#faf8f4] border border-[#efeae0] flex justify-between items-start gap-2 text-xs">
                    <div class="min-w-0">
                        <p class="font-semibold text-[#14283f] truncate">{{ $att->quiz?->title ?? 'Kuis Latihan' }}</p>
                        <p class="text-slate-600 mt-0.5">Benar {{ $att->score }} / {{ $att->total_questions }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $att->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="font-bold text-[#a46b27] shrink-0">+{{ $att->points_earned }} pts</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada riwayat percobaan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
