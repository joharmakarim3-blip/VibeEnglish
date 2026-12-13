@extends('layouts.app')

@section('title', 'Pengumuman — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-4">Buat Pengumuman</h2>
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul</label>
                <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman</label>
                <textarea name="body" rows="4" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Publikasikan
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <h1 class="text-lg font-bold text-[#14283f]">Daftar Pengumuman</h1>
        @forelse($announcements as $item)
            <div class="bg-white p-4 rounded-xl border border-[#e6e1d6] flex justify-between items-start gap-4">
                <div>
                    <h3 class="font-semibold text-sm text-[#14283f]">{{ $item->title }}</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $item->created_at->format('d M Y, H:i') }}</p>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $item->body }}</p>
                </div>
                <form method="POST" action="{{ route('admin.announcements.delete', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-2.5 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">Hapus</button>
                </form>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada pengumuman.
            </div>
        @endforelse
    </div>
</div>
@endsection

