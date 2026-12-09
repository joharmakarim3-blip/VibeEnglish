@extends('layouts.app')

@section('title', 'Absensi Pertemuan — VibeEnglish')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div>
        <a href="{{ route('admin.schedules') }}" class="text-xs font-medium text-slate-500 hover:text-[#14283f]">← Kembali ke Jadwal</a>
        <h1 class="text-xl font-bold text-[#14283f] mt-1">Absensi: {{ $schedule->title }}</h1>
        <p class="text-sm text-slate-500">{{ $schedule->date->format('d M Y') }} · {{ $schedule->topic }}</p>
    </div>

    <form method="POST" action="{{ route('admin.attendance.save', $schedule) }}" class="bg-white rounded-xl border border-[#e6e1d6] overflow-hidden">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#faf8f4] text-slate-600 text-xs font-semibold border-b border-[#e6e1d6]">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0ece3]">
                    @forelse($students as $student)
                        @php $current = $existing[$student->id] ?? 'present'; @endphp
                        <tr>
                            <td class="px-4 py-3 font-semibold text-[#14283f]">{{ $student->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $student->class_name }}</td>
                            <td class="px-4 py-3">
                                <select name="statuses[{{ $student->id }}]" class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                                    <option value="present" {{ $current === 'present' ? 'selected' : '' }}>Hadir (+10 pts)</option>
                                    <option value="excused" {{ $current === 'excused' ? 'selected' : '' }}>Izin</option>
                                    <option value="sick" {{ $current === 'sick' ? 'selected' : '' }}>Sakit</option>
                                    <option value="absent" {{ $current === 'absent' ? 'selected' : '' }}>Alpha</option>
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada siswa aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 bg-[#faf8f4] border-t border-[#e6e1d6] text-right">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Simpan Absensi
            </button>
        </div>
    </form>
</div>
@endsection
