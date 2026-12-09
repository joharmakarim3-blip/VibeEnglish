@extends('layouts.app')

@section('title', 'Jadwal & Absensi — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-4">Tambah Jadwal</h2>
        <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pertemuan</label>
                <input type="text" name="title" required placeholder="Contoh: Weekly Speaking Club" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Topik</label>
                <input type="text" name="topic" required placeholder="Contoh: Daily Idioms" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="date" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label>
                    <input type="time" name="start_time" required value="15:30" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label>
                    <input type="time" name="end_time" required value="17:00" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="location" required value="English Lab" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (opsional)</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Simpan Jadwal
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <h1 class="text-lg font-bold text-[#14283f]">Daftar Jadwal Pertemuan</h1>
        @forelse($schedules as $schedule)
            <div class="bg-white p-4 rounded-xl border border-[#e6e1d6] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-semibold text-[#14283f] text-sm">{{ $schedule->title }}</h3>
                        <span class="text-xs px-2 py-0.5 rounded-md bg-[#faf8f4] border border-[#e6e1d6] text-slate-600">{{ $schedule->date->format('d M Y') }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Topik: {{ $schedule->topic }} · {{ substr((string) $schedule->start_time, 0, 5) }}–{{ substr((string) $schedule->end_time, 0, 5) }} · {{ $schedule->location }}
                    </p>
                    @if($schedule->description)
                        <p class="text-sm text-slate-600 mt-2">{{ $schedule->description }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.attendance', $schedule) }}" class="px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                        Isi Absensi
                    </a>
                    <form method="POST" action="{{ route('admin.schedules.delete', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-2.5 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada jadwal pertemuan.
            </div>
        @endforelse
    </div>
</div>
@endsection
