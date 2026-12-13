@extends('layouts.app')

@section('title', 'Dashboard Siswa — VibeEnglish')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-[#14283f]">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan aktivitas belajar Anda di VibeEnglish.</p>
        </div>
        <a href="{{ route('student.materials') }}" class="inline-block text-center px-4 py-2 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
            + Kirim Materi
        </a>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-[#e6e1d6]">
            <p class="text-xs font-medium text-slate-500">Joyful Points</p>
            <p class="text-2xl font-bold text-[#a46b27] mt-1">{{ $user->points }} pts</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-[#e6e1d6]">
            <p class="text-xs font-medium text-slate-500">Kehadiran</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $attendanceRate }}%</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ $presentCount }} dari {{ $totalSessions }} pertemuan</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-[#e6e1d6]">
            <p class="text-xs font-medium text-slate-500">Kelas</p>
            <p class="text-2xl font-bold text-[#14283f] mt-1">{{ $user->class_name }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-5 rounded-xl border border-[#e6e1d6]">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-sm font-bold text-[#14283f]">Jadwal Terdekat</h2>
                    <a href="{{ route('student.schedules') }}" class="text-xs font-medium text-[#14283f] hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-2.5">
                    @forelse($upcomingSchedules as $s)
                        <div class="p-3.5 rounded-lg bg-[#faf8f4] border border-[#efeae0]">
                            <p class="font-semibold text-sm text-[#14283f]">{{ $s->title }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $s->date->format('d M Y') }} · {{ substr((string) $s->start_time, 0, 5) }}–{{ substr((string) $s->end_time, 0, 5) }} · {{ $s->location }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada jadwal terdekat.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-[#e6e1d6]">
                <h2 class="text-sm font-bold text-[#14283f] mb-4">Pengumuman</h2>
                <div class="space-y-2.5">
                    @forelse($announcements as $item)
                        <div class="p-3.5 rounded-lg bg-[#fcfaf5] border border-[#efeae0]">
                            <p class="font-semibold text-sm text-[#14283f]">{{ $item->title }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $item->created_at?->format('d M Y, H:i') }}</p>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $item->body }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
            <h2 class="text-sm font-bold text-[#14283f] mb-4">Top 5 Poin</h2>
            <div class="space-y-2.5">
                @forelse($leaderboard as $index => $leader)
                    @php
                        $rankStyles = [
                            0 => [
                                'card' => 'bg-amber-50/80 border border-amber-300',
                                'badge' => 'bg-gradient-to-br from-amber-300 via-amber-400 to-yellow-500 text-[#14283f] font-bold shadow-sm',
                            ],
                            1 => [
                                'card' => 'bg-slate-100/90 border border-slate-300',
                                'badge' => 'bg-gradient-to-br from-slate-200 via-slate-300 to-slate-400 text-[#14283f] font-bold shadow-sm',
                            ],
                            2 => [
                                'card' => 'bg-orange-50/80 border border-orange-300',
                                'badge' => 'bg-gradient-to-br from-[#e09f5a] to-[#b45309] text-white font-bold shadow-sm',
                            ],
                        ];
                        $isCurrentUser = $leader->id === $user->id;
                        $cardClass = $rankStyles[$index]['card']
                            ?? ($isCurrentUser ? 'bg-[#f4ebd8] border border-[#e2cfa6]' : 'bg-[#faf8f4] border border-[#efeae0]');
                        if ($isCurrentUser && isset($rankStyles[$index])) {
                            $cardClass .= ' ring-2 ring-[#a46b27]/40';
                        }
                        $badgeClass = $rankStyles[$index]['badge'] ?? 'bg-[#14283f] text-white font-semibold';
                    @endphp
                    <div class="flex items-center justify-between p-3 rounded-lg {{ $cardClass }}">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-md {{ $badgeClass }} text-xs flex items-center justify-center">{{ $index + 1 }}</span>
                            <div>
                                <p class="text-sm font-semibold text-[#14283f]">{{ $leader->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $leader->class_name }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-[#a46b27]">{{ $leader->points }} pts</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data leaderboard.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
