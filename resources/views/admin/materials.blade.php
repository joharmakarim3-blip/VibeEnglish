@extends('layouts.app')

@section('title', 'Kelola Materi — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-4">Tambah Materi</h2>
        <form method="POST" action="{{ route('admin.materials.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Materi</label>
                <input type="text" name="title" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertemuan (opsional)</label>
                <select name="schedule_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                    <option value="">Umum</option>
                    @foreach($schedules as $s)
                        <option value="{{ $s->id }}">{{ $s->title }} ({{ $s->date->format('d M') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe</label>
                <select id="admin-material-type" name="type" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                    <option value="note">Catatan / Teks</option>
                    <option value="link">Tautan Video / Artikel</option>
                    <option value="file">File (PDF/Doc/PPT)</option>
                </select>
            </div>
            <div id="admin-material-url" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">URL</label>
                <input type="url" name="url" placeholder="https://..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div id="admin-material-file" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload File (maks. 5 MB)</label>
                <input type="file" name="file" class="w-full text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi / Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Publikasikan Materi
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <h1 class="text-lg font-bold text-[#14283f]">Daftar Materi</h1>
        @forelse($materials as $m)
            <div class="bg-white p-4 rounded-xl border {{ $m->status === 'pending' ? 'border-amber-300 bg-amber-50/30' : 'border-[#e6e1d6]' }}">
                <div class="flex flex-wrap justify-between items-start gap-2">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-sm text-[#14283f]">{{ $m->title }}</h3>
                            <span class="text-[11px] font-medium px-2 py-0.5 rounded-md {{ $m->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $m->status === 'approved' ? 'Disetujui' : 'Menunggu Review' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Oleh {{ $m->author->name }} ({{ $m->author->isAdmin() ? 'Pembina' : 'Siswa' }})
                            @if($m->schedule) · {{ $m->schedule->title }} @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($m->status === 'pending')
                            <form method="POST" action="{{ route('admin.materials.approve', $m) }}">
                                @csrf
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition">Setujui (+15 pts)</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.materials.delete', $m) }}" onsubmit="return confirm('Hapus materi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-2.5 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">Hapus</button>
                        </form>
                    </div>
                </div>
                @if($m->description)
                    <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $m->description }}</p>
                @endif
                <div class="flex flex-wrap gap-4 mt-2">
                    @if($m->url)
                        <a href="{{ $m->url }}" target="_blank" class="text-xs font-semibold text-[#14283f] hover:underline">Buka Tautan →</a>
                    @endif
                    @if($m->file_path)
                        <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" class="text-xs font-semibold text-[#14283f] hover:underline">Unduh File →</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada materi.
            </div>
        @endforelse
    </div>
</div>

<script>
    (function () {
        const select = document.getElementById('admin-material-type');
        const urlBox = document.getElementById('admin-material-url');
        const fileBox = document.getElementById('admin-material-file');
        function sync() {
            urlBox.classList.toggle('hidden', select.value !== 'link');
            fileBox.classList.toggle('hidden', select.value !== 'file');
        }
        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endsection
