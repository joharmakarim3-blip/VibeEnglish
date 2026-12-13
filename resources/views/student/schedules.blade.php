@extends('layouts.app')

@section('title', 'Jadwal & Absensi — VibeEnglish')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-xl font-bold text-[#14283f]">Jadwal & Kehadiran</h1>
        <p class="text-sm text-slate-500 mt-0.5">Daftar jadwal pertemuan beserta status absensi Anda.</p>
    </div>

    <div class="space-y-3">
        @forelse($schedules as $s)
            @php
                $status = $myAttendances[$s->id] ?? null;
                if ($status === 'present') {
                    $badgeLabel = 'Hadir';
                    $badgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                } elseif ($status === 'excused') {
                    $badgeLabel = 'Izin';
                    $badgeClass = 'bg-amber-50 text-amber-800 border border-amber-200';
                } elseif ($status === 'sick') {
                    $badgeLabel = 'Sakit';
                    $badgeClass = 'bg-sky-50 text-sky-700 border border-sky-200';
                } elseif ($status === 'absent') {
                    $badgeLabel = 'Alpha';
                    $badgeClass = 'bg-rose-50 text-rose-700 border border-rose-200';
                } else {
                    $badgeLabel = 'Belum Diabsen';
                    $badgeClass = 'bg-slate-100 text-slate-600';
                }
            @endphp
            <div class="bg-white p-4 rounded-xl border border-[#e6e1d6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-[#14283f] text-sm">{{ $s->title }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Topik: {{ $s->topic }} · {{ $s->date->format('d M Y') }} ({{ substr((string) $s->start_time, 0, 5) }}–{{ substr((string) $s->end_time, 0, 5) }}) · {{ $s->location }}
                    </p>
                    @if($s->description)
                        <p class="text-sm text-slate-600 mt-2">{{ $s->description }}</p>
                    @endif
                </div>
                <span class="px-3 py-1 rounded-md text-xs font-semibold shrink-0 w-fit {{ $badgeClass }}">
                    {{ $badgeLabel }}
                </span>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada jadwal pertemuan.
            </div>
        @endforelse

        {{ $schedules->links('partials.pagination') }}
    </div>
</div>
@endsection
