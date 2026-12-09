@extends('layouts.app')

@section('title', 'Kelola Kuis Latihan — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-1">Tambah Soal Kuis</h2>
        <p class="text-xs text-slate-500 mb-4">Soal akan muncul di halaman Kuis siswa.</p>
        <form method="POST" action="{{ route('admin.games.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertanyaan</label>
                <textarea name="question" rows="2" required placeholder="Contoh: What is the synonym of 'Happy'?" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan A</label>
                    <input type="text" name="option_a" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan B</label>
                    <input type="text" name="option_b" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan C</label>
                    <input type="text" name="option_c" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan D</label>
                    <input type="text" name="option_d" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jawaban Benar</label>
                    <select name="correct_option" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Poin</label>
                    <input type="number" name="points" value="10" min="5" max="100" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Simpan Soal
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <h1 class="text-lg font-bold text-[#14283f]">Daftar Soal Kuis ({{ $questions->count() }})</h1>
        @forelse($questions as $index => $q)
            <div class="bg-white p-4 rounded-xl border border-[#e6e1d6] flex justify-between items-start gap-4">
                <div class="space-y-1.5">
                    <p class="font-semibold text-sm text-[#14283f]">{{ $index + 1 }}. {{ $q->question }}</p>
                    <div class="grid sm:grid-cols-2 gap-x-6 gap-y-1 text-xs text-slate-600">
                        <span class="{{ $q->correct_option === 'a' ? 'font-semibold text-emerald-700' : '' }}">A. {{ $q->option_a }}</span>
                        <span class="{{ $q->correct_option === 'b' ? 'font-semibold text-emerald-700' : '' }}">B. {{ $q->option_b }}</span>
                        <span class="{{ $q->correct_option === 'c' ? 'font-semibold text-emerald-700' : '' }}">C. {{ $q->option_c }}</span>
                        <span class="{{ $q->correct_option === 'd' ? 'font-semibold text-emerald-700' : '' }}">D. {{ $q->option_d }}</span>
                    </div>
                    <p class="text-[11px] font-medium text-[#a46b27]">+{{ $q->points }} pts</p>
                </div>
                <form method="POST" action="{{ route('admin.games.delete', $q) }}" onsubmit="return confirm('Hapus soal ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-2.5 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">Hapus</button>
                </form>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada soal kuis. Tambahkan soal pertama lewat formulir di samping.
            </div>
        @endforelse
    </div>
</div>
@endsection
