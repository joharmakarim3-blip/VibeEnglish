@extends('layouts.app')

@section('title', 'Dashboard Admin — VibeEnglish')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-xl font-bold text-[#14283f]">Dashboard Admin</h1>
        <p class="text-sm text-slate-500 mt-0.5">Ringkasan aktivitas dan hal yang perlu ditindaklanjuti.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.students') }}" class="bg-white p-4 rounded-xl border border-[#e6e1d6] hover:border-[#14283f]/40 transition">
            <p class="text-xs font-medium text-slate-500">Total Siswa</p>
            <p class="text-2xl font-bold text-[#14283f] mt-1">{{ $totalStudents }}</p>
        </a>
        <a href="{{ route('admin.schedules') }}" class="bg-white p-4 rounded-xl border border-[#e6e1d6] hover:border-[#14283f]/40 transition">
            <p class="text-xs font-medium text-slate-500">Jadwal Mendatang</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $upcomingSchedules->count() }}</p>
        </a>
        <a href="{{ route('admin.materials') }}" class="bg-white p-4 rounded-xl border border-[#e6e1d6] hover:border-[#14283f]/40 transition">
            <p class="text-xs font-medium text-slate-500">Materi Pending</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingMaterialsCount }}</p>
        </a>
        <a href="{{ route('admin.assignments') }}" class="bg-white p-4 rounded-xl border border-[#e6e1d6] hover:border-[#14283f]/40 transition">
            <p class="text-xs font-medium text-slate-500">Tugas Belum Dinilai</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ $ungradedSubmissionsCount }}</p>
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl border border-[#e6e1d6]">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-bold text-[#14283f]">Jadwal Terdekat</h2>
                <a href="{{ route('admin.schedules') }}" class="text-xs font-medium text-[#14283f] hover:underline">Kelola</a>
            </div>
            <div class="space-y-2.5">
                @forelse($upcomingSchedules as $schedule)
                    <div class="p-3.5 rounded-lg bg-[#faf8f4] border border-[#efeae0] flex justify-between items-center gap-3">
                        <div>
                            <p class="font-semibold text-sm text-[#14283f]">{{ $schedule->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $schedule->date->format('d M Y') }} · {{ substr((string) $schedule->start_time, 0, 5) }}–{{ substr((string) $schedule->end_time, 0, 5) }}
                            </p>
                        </div>
                        <a href="{{ route('admin.attendance', $schedule) }}" class="shrink-0 text-xs font-semibold px-3 py-1.5 rounded-lg bg-[#14283f] text-white hover:bg-[#1e3a59] transition">
                            Absensi
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada jadwal mendatang.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#e6e1d6]">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-bold text-[#14283f]">Pengumuman Terbaru</h2>
                <a href="{{ route('admin.announcements') }}" class="text-xs font-medium text-[#14283f] hover:underline">Kelola</a>
            </div>
            <div class="space-y-2.5">
                @forelse($announcements as $item)
                    <div class="p-3.5 rounded-lg bg-[#fcfaf5] border border-[#efeae0]">
                        <p class="font-semibold text-sm text-[#14283f]">{{ $item->title }}</p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $item->body }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
