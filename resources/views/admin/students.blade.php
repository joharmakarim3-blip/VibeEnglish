@extends('layouts.app')

@section('title', 'Kelola Siswa — VibeEnglish')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-xl font-bold text-[#14283f]">Daftar Siswa</h1>
        <p class="text-sm text-slate-500 mt-0.5">Diurutkan berdasarkan poin tertinggi.</p>
    </div>

    <div class="bg-white rounded-xl border border-[#e6e1d6] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#faf8f4] text-slate-600 text-xs font-semibold border-b border-[#e6e1d6]">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Poin</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f0ece3]">
                    @forelse($students as $student)
                        <tr class="hover:bg-[#faf8f4]/70">
                            <td class="px-4 py-3 font-semibold text-[#14283f]">{{ $student->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $student->class_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $student->email }}</td>
                            <td class="px-4 py-3 font-semibold text-[#a46b27]">{{ $student->points }} pts</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-md text-xs font-medium {{ $student->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.students.delete', $student) }}" onsubmit="return confirm('Hapus akun siswa {{ $student->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs font-medium px-2.5 py-1 rounded-md text-rose-600 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada siswa terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
