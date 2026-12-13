@extends('layouts.app')

@section('title', $quiz->title . ' — Kuis VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] space-y-2">
            <a href="{{ route('student.games') }}" class="inline-block text-xs font-semibold text-slate-500 hover:text-[#14283f]">
                ← Kembali ke Daftar Kuis
            </a>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h1 class="text-xl font-bold text-[#14283f]">{{ $quiz->title }}</h1>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-[#faf8f4] border border-[#e6e1d6] text-xs font-semibold text-[#14283f]">
                        {{ $quiz->questions->count() }} soal
                    </span>
                    <span class="px-2.5 py-0.5 rounded-md bg-[#faf3e3] text-[#a46b27] text-xs font-semibold">
                        Total +{{ $quiz->questions->sum('points') }} pts
                    </span>
                </div>
            </div>
            @if($quiz->schedule)
                <p class="text-xs text-slate-500">
                    Pertemuan: {{ $quiz->schedule->title }} ({{ $quiz->schedule->date->format('d M Y') }})
                </p>
            @endif
            @if($quiz->description)
                <p class="text-sm text-slate-600">{{ $quiz->description }}</p>
            @endif
        </div>

        @if($quiz->questions->count() > 0)
            <form method="POST" action="{{ route('student.games.submit', $quiz) }}" class="space-y-3.5">
                @csrf
                @foreach($quiz->questions as $index => $q)
                    @php $options = $q->resolvedOptions(); @endphp
                    <div class="bg-white p-4 sm:p-5 rounded-xl border border-[#e6e1d6] space-y-3">
                        <div class="flex justify-between items-start gap-2">
                            <p class="font-semibold text-[#14283f] text-sm sm:text-base">{{ $index + 1 }}. {{ $q->question }}</p>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#faf3e3] text-[#a46b27] shrink-0">+{{ $q->points }} pts</span>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-2 text-sm">
                            @foreach($options as $key => $label)
                                <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-[#e6e1d6] hover:bg-[#faf8f4] has-[:checked]:border-[#14283f] has-[:checked]:bg-[#faf8f4] cursor-pointer transition">
                                    <input type="radio"
                                           name="answers[{{ $q->id }}]"
                                           value="{{ $key }}"
                                           required
                                           class="accent-[#14283f] shrink-0">
                                    <span class="text-slate-700 text-xs sm:text-sm">
                                        <strong class="uppercase text-[#14283f]">{{ $key }}.</strong> {{ $label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-end gap-3 pt-1">
                    <a href="{{ route('student.games') }}" class="px-4 py-2.5 rounded-lg border border-[#d8d1c3] bg-white text-[#14283f] font-semibold text-sm hover:bg-[#faf8f4] transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                        Kirim Jawaban Kuis
                    </button>
                </div>
            </form>
        @else
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Paket kuis ini belum memiliki soal.
            </div>
        @endif
    </div>

    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-sm font-bold text-[#14283f] mb-3">Riwayat Kuis Ini</h2>
        <div class="space-y-2">
            @forelse($quizAttempts as $att)
                <div class="p-3 rounded-lg bg-[#faf8f4] border border-[#efeae0] flex justify-between items-center text-xs">
                    <div>
                        <p class="font-semibold text-[#14283f]">Benar {{ $att->score }} / {{ $att->total_questions }}</p>
                        <p class="text-slate-400 mt-0.5">{{ $att->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="font-bold text-[#a46b27]">+{{ $att->points_earned }} pts</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">Kamu belum pernah mengerjakan paket kuis ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
