@extends('layouts.app')

@section('title', 'Materi Belajar — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <h2 class="text-base font-bold text-[#14283f] mb-1">Kirim Materi</h2>
        <p class="text-xs text-slate-500 mb-4">Bagikan catatan, tautan, atau file belajar untuk ditinjau pembina (+15 pts jika disetujui).</p>
        <form method="POST" action="{{ route('student.materials.submit') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Materi</label>
                <input type="text" name="title" required placeholder="Contoh: Daily Vocabulary" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertemuan (opsional)</label>
                <select name="schedule_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                    <option value="">Umum</option>
                    @foreach($schedules as $s)
                        <option value="{{ $s->id }}">{{ $s->title }} ({{ $s->date->format('d M Y') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe</label>
                <select id="student-material-type" name="type" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                    <option value="note">Catatan / Teks</option>
                    <option value="link">Tautan Video / Artikel</option>
                    <option value="file">Upload File (PDF/Doc)</option>
                </select>
            </div>
            <div id="student-material-url" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">URL</label>
                <input type="url" name="url" placeholder="https://..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>
            <div id="student-material-file" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload File (maks. 5 MB)</label>
                <input type="file" name="file" class="w-full text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi / Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Kirim ke Pembina
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-6">
        @if($myMaterials->count() > 0)
            <div class="space-y-3">
                <h2 class="text-base font-bold text-[#14283f]">Kiriman Saya</h2>
                @foreach($myMaterials as $m)
                    <div class="bg-white p-4 rounded-xl border border-[#e6e1d6]">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <h3 class="font-semibold text-[#14283f] text-sm">{{ $m->title }}</h3>
                                @if($m->description)
                                    <p class="text-xs text-slate-600 mt-1 whitespace-pre-line">{{ $m->description }}</p>
                                @endif
                            </div>
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold shrink-0 {{ $m->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $m->status === 'approved' ? 'Disetujui' : 'Menunggu Review Pembina' }}
                            </span>
                        </div>
                        @if($m->url || $m->file_path)
                            <div class="flex flex-wrap items-center gap-2.5 mt-3">
                                @if($m->url)
                                    <a href="{{ $m->url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-xs font-semibold text-[#14283f] hover:bg-[#efeae0] transition">
                                        <span>Buka Tautan →</span>
                                    </a>
                                @endif
                                @if($m->file_path)
                                    <button type="button"
                                            data-material-preview
                                            data-preview-url="{{ route('materials.view', $m) }}"
                                            data-download-url="{{ route('materials.download', $m) }}"
                                            data-title="{{ $m->title }}"
                                            data-ext="{{ strtolower(pathinfo($m->file_path, PATHINFO_EXTENSION)) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Lihat Materi</span>
                                    </button>
                                    <a href="{{ route('materials.download', $m) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-xs font-semibold text-[#14283f] hover:bg-[#efeae0] transition">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                                        <span>Unduh File</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="space-y-3">
            <h1 class="text-lg font-bold text-[#14283f]">Materi Belajar</h1>
            @forelse($approvedMaterials as $m)
                <div class="bg-white p-4 rounded-xl border border-[#e6e1d6]">
                    <h3 class="font-semibold text-sm text-[#14283f]">{{ $m->title }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Oleh {{ $m->author->name }} @if($m->schedule) · {{ $m->schedule->title }} @endif</p>
                    @if($m->description)
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $m->description }}</p>
                    @endif
                    @if($m->url || $m->file_path)
                        <div class="flex flex-wrap items-center gap-2.5 mt-3">
                            @if($m->url)
                                <a href="{{ $m->url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-xs font-semibold text-[#14283f] hover:bg-[#efeae0] transition">
                                    <span>Buka Tautan →</span>
                                </a>
                            @endif
                            @if($m->file_path)
                                <button type="button"
                                        data-material-preview
                                        data-preview-url="{{ route('materials.view', $m) }}"
                                        data-download-url="{{ route('materials.download', $m) }}"
                                        data-title="{{ $m->title }}"
                                        data-ext="{{ strtolower(pathinfo($m->file_path, PATHINFO_EXTENSION)) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Lihat Materi</span>
                                </button>
                                <a href="{{ route('materials.download', $m) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-xs font-semibold text-[#14283f] hover:bg-[#efeae0] transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                                    <span>Unduh File</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                    Belum ada materi belajar yang tersedia.
                </div>
            @endforelse
        </div>
    </div>
</div>

@include('partials.material-preview-modal')

<script>
    (function () {
        const select = document.getElementById('student-material-type');
        const urlBox = document.getElementById('student-material-url');
        const fileBox = document.getElementById('student-material-file');
        function sync() {
            urlBox.classList.toggle('hidden', select.value !== 'link');
            fileBox.classList.toggle('hidden', select.value !== 'file');
        }
        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endsection
