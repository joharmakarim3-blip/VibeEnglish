@extends('layouts.app')

@section('title', 'Kuis Latihan — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div>
            <h1 class="text-xl font-bold text-[#14283f]">Kuis Latihan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Jawab soal dari pembina untuk mendapatkan Joyful Points.</p>
        </div>

        @if($questions->count() > 0)
            <form method="POST" action="{{ route('student.games.submit') }}" class="space-y-3.5">
                @csrf
                @foreach($questions as $index => $q)
                    <div class="bg-white p-4 rounded-xl border border-[#e6e1d6] space-y-3">
                        <div class="flex justify-between items-start gap-2">
                            <p class="font-semibold text-[#14283f] text-sm">{{ $index + 1 }}. {{ $q->question }}</p>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#faf3e3] text-[#a46b27] shrink-0">+{{ $q->points }} pts</span>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-2 text-sm">
                            @foreach(['a' => $q->option_a, 'b' => $q->option_b, 'c' => $q->option_c, 'd' => $q->option_d] as $key => $label)
                                <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-[#e6e1d6] hover:bg-[#faf8f4] cursor-pointer">
                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}" required class="accent-[#14283f]">
                                    <span class="text-slate-700 text-xs sm:text-sm"><strong class="uppercase">{{ $key }}.</strong> {{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                    Kirim Jawaban
                </button>
            </form>
        @else
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada soal latihan yang tersedia.
            </div>
        @endif
    </div>

    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-sm font-bold text-[#14283f] mb-3">Riwayat Kuis</h2>
        <div class="space-y-2">
            @forelse($attempts as $att)
                <div class="p-3 rounded-lg bg-[#faf8f4] border border-[#efeae0] flex justify-between items-center text-xs">
                    <div>
                        <p class="font-semibold text-[#14283f]">Benar {{ $att->score }} / {{ $att->total_questions }}</p>
                        <p class="text-slate-400 mt-0.5">{{ $att->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="font-bold text-[#a46b27]">+{{ $att->points_earned }} pts</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada riwayat percobaan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
