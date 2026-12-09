@extends('layouts.app')

@section('title', 'VibeEnglish — Klub Bahasa Inggris')

@section('content')
<div class="space-y-8">
    <section class="rounded-2xl bg-[#14283f] text-white px-6 py-10 sm:px-10 sm:py-12">
        <div class="max-w-2xl space-y-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#f4d28a]">Klub Bahasa Inggris</p>
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
                Belajar bahasa Inggris bersama, tanpa takut salah.
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                Pantau jadwal pertemuan, akses materi belajar, kumpulkan tugas, dan kerjakan kuis latihan di satu tempat.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg bg-[#f4d28a] text-[#14283f] text-sm font-semibold hover:bg-[#f7dc9e] transition">
                    Gabung sebagai anggota
                </a>
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg border border-white/25 text-white text-sm font-medium hover:bg-white/10 transition">
                    Masuk
                </a>
            </div>
        </div>
    </section>

    <section class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-[#e6e1d6] bg-white p-5">
            <h2 class="text-base font-bold text-[#14283f] mb-4">Jadwal terdekat</h2>
            <div class="space-y-3">
                @forelse($upcomingSchedules as $schedule)
                    <div class="rounded-lg border border-[#efeae0] bg-[#faf8f4] p-3.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-sm text-[#14283f]">{{ $schedule->title }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $schedule->topic }}</p>
                            </div>
                            <span class="shrink-0 rounded-md bg-white border border-[#e6e1d6] px-2 py-0.5 text-xs font-medium text-[#14283f]">
                                {{ $schedule->date->format('d M Y') }}
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">
                            {{ substr((string) $schedule->start_time, 0, 5) }}–{{ substr((string) $schedule->end_time, 0, 5) }} · {{ $schedule->location }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada jadwal terdekat.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-[#e6e1d6] bg-white p-5">
            <h2 class="text-base font-bold text-[#14283f] mb-4">Pengumuman</h2>
            <div class="space-y-3">
                @forelse($announcements as $item)
                    <div class="rounded-lg border border-[#efeae0] bg-[#fcfaf5] p-3.5">
                        <h3 class="text-sm font-semibold text-[#14283f]">{{ $item->title }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $item->body }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
