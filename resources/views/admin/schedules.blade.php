@extends('layouts.app')

@section('title', 'Jadwal & Absensi — VibeEnglish')

@section('content')
@php
    $oldSchedules = old('schedules');
    $initialRows = is_array($oldSchedules) && count($oldSchedules) > 0
        ? array_values($oldSchedules)
        : [[
            'title' => '',
            'topic' => '',
            'date' => '',
            'start_time' => '15:30',
            'end_time' => '17:00',
            'location' => 'English Lab',
            'description' => '',
        ]];
@endphp

<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <div class="flex items-center justify-between gap-2 mb-1">
            <h2 class="text-base font-bold text-[#14283f]">Tambah Jadwal Pertemuan</h2>
            <span id="schedule-row-counter" class="px-2 py-0.5 rounded-md bg-[#faf8f4] border border-[#e6e1d6] text-[11px] font-semibold text-[#14283f]">
                {{ count($initialRows) }} baris
            </span>
        </div>
        <p class="text-xs text-slate-500 mb-4">Tambahkan satu atau beberapa pertemuan sekaligus secara dinamis.</p>

        <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-3.5" id="dynamic-schedules-form">
            @csrf

            <div id="schedule-rows-container" class="space-y-3.5">
                @foreach($initialRows as $idx => $row)
                    <div data-schedule-row class="p-3.5 rounded-xl bg-[#faf8f4] border border-[#e6e1d6] space-y-2.5">
                        <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-[#e6e1d6]">
                            <span data-row-label class="text-xs font-bold text-[#14283f]">Pertemuan #{{ $idx + 1 }}</span>
                            <button type="button"
                                    data-remove-schedule-row
                                    class="{{ count($initialRows) > 1 ? '' : 'hidden' }} text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline">
                                Hapus Baris
                            </button>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pertemuan</label>
                            <input type="text"
                                   data-field="title"
                                   name="schedules[{{ $idx }}][title]"
                                   value="{{ $row['title'] ?? '' }}"
                                   required
                                   placeholder="Contoh: Pertemuan 1 — Weekly Speaking"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Topik</label>
                            <input type="text"
                                   data-field="topic"
                                   name="schedules[{{ $idx }}][topic]"
                                   value="{{ $row['topic'] ?? '' }}"
                                   required
                                   placeholder="Contoh: Daily Idioms"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                                <input type="date"
                                       data-field="date"
                                       name="schedules[{{ $idx }}][date]"
                                       value="{{ $row['date'] ?? '' }}"
                                       required
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                                <input type="text"
                                       data-field="location"
                                       name="schedules[{{ $idx }}][location]"
                                       value="{{ $row['location'] ?? 'English Lab' }}"
                                       required
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label>
                                <input type="time"
                                       data-field="start_time"
                                       name="schedules[{{ $idx }}][start_time]"
                                       value="{{ $row['start_time'] ?? '15:30' }}"
                                       required
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label>
                                <input type="time"
                                       data-field="end_time"
                                       name="schedules[{{ $idx }}][end_time]"
                                       value="{{ $row['end_time'] ?? '17:00' }}"
                                       required
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (opsional)</label>
                            <textarea data-field="description"
                                      name="schedules[{{ $idx }}][description]"
                                      rows="2"
                                      class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]">{{ $row['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button"
                    id="add-schedule-row-btn"
                    class="w-full py-2 rounded-lg border border-dashed border-[#bfb6a4] bg-[#faf8f4] text-[#14283f] font-semibold text-xs hover:bg-[#efeae0] transition flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                <span>Tambah Pertemuan Lagi</span>
            </button>

            <button type="submit"
                    id="submit-schedules-btn"
                    class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                {{ count($initialRows) > 1 ? 'Simpan ' . count($initialRows) . ' Jadwal Pertemuan' : 'Simpan Jadwal' }}
            </button>
        </form>
    </div>

    <div class="lg:col-span-7 space-y-3">
        <div class="flex items-center justify-between gap-2">
            <h1 class="text-lg font-bold text-[#14283f]">Daftar Jadwal Pertemuan</h1>
            <span class="text-xs text-slate-500">Total: {{ $schedules->total() }} pertemuan</span>
        </div>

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
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $schedule->description }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('admin.attendance', $schedule) }}" class="px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                        Isi Absensi
                    </a>
                    <button type="button"
                            data-edit-schedule
                            data-update-url="{{ route('admin.schedules.update', $schedule) }}"
                            data-title="{{ $schedule->title }}"
                            data-topic="{{ $schedule->topic }}"
                            data-date="{{ $schedule->date->format('Y-m-d') }}"
                            data-start-time="{{ substr((string) $schedule->start_time, 0, 5) }}"
                            data-end-time="{{ substr((string) $schedule->end_time, 0, 5) }}"
                            data-location="{{ $schedule->location }}"
                            data-description="{{ $schedule->description ?? '' }}"
                            class="px-2.5 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-[#14283f] text-xs font-semibold hover:bg-[#efeae0] transition">
                        Edit
                    </button>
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

        {{ $schedules->links('partials.pagination') }}
    </div>
</div>

{{-- Modal Edit Jadwal Pertemuan --}}
<div id="schedule-edit-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="schedule-edit-modal-title">
    <div class="bg-white w-full max-w-lg rounded-2xl border border-[#e6e1d6] shadow-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#e6e1d6] bg-[#faf8f4] flex items-center justify-between gap-3">
            <h3 id="schedule-edit-modal-title" class="font-bold text-base text-[#14283f]">Edit Jadwal Pertemuan</h3>
            <button type="button" id="schedule-edit-close" aria-label="Tutup" class="p-1.5 rounded-lg text-slate-500 hover:text-[#14283f] hover:bg-slate-200/60 transition">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="schedule-edit-form" method="POST" action="#" class="p-5 space-y-3">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pertemuan</label>
                <input type="text" id="edit-schedule-title" name="title" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Topik</label>
                <input type="text" id="edit-schedule-topic" name="topic" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
            </div>

            <div class="grid sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                    <input type="date" id="edit-schedule-date" name="date" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" id="edit-schedule-location" name="location" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label>
                    <input type="time" id="edit-schedule-start" name="start_time" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label>
                    <input type="time" id="edit-schedule-end" name="end_time" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (opsional)</label>
                <textarea id="edit-schedule-description" name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" id="schedule-edit-cancel" class="px-4 py-2 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-[#14283f] text-xs font-semibold hover:bg-[#efeae0] transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const container = document.getElementById('schedule-rows-container');
        const addBtn = document.getElementById('add-schedule-row-btn');
        const submitBtn = document.getElementById('submit-schedules-btn');
        const counterBadge = document.getElementById('schedule-row-counter');
        let nextIndex = container ? container.querySelectorAll('[data-schedule-row]').length : 1;

        function addDaysIso(isoDate, days) {
            if (!isoDate) return '';
            const parts = isoDate.split('-').map(Number);
            if (parts.length !== 3 || parts.some(isNaN)) return '';
            const d = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2] + days));
            return d.toISOString().slice(0, 10);
        }

        function refreshRowUI() {
            const rows = container.querySelectorAll('[data-schedule-row]');
            const total = rows.length;

            rows.forEach((row, idx) => {
                const label = row.querySelector('[data-row-label]');
                if (label) label.textContent = 'Pertemuan #' + (idx + 1);

                const removeBtn = row.querySelector('[data-remove-schedule-row]');
                if (removeBtn) removeBtn.classList.toggle('hidden', total <= 1);
            });

            if (counterBadge) {
                counterBadge.textContent = total + ' baris';
            }
            if (submitBtn) {
                submitBtn.textContent = total > 1
                    ? 'Simpan ' + total + ' Jadwal Pertemuan'
                    : 'Simpan Jadwal';
            }
        }

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                const rows = container.querySelectorAll('[data-schedule-row]');
                const lastRow = rows[rows.length - 1];
                const clone = lastRow.cloneNode(true);
                const idx = nextIndex++;

                const lastDate = lastRow.querySelector('[data-field="date"]')?.value || '';
                const lastStart = lastRow.querySelector('[data-field="start_time"]')?.value || '15:30';
                const lastEnd = lastRow.querySelector('[data-field="end_time"]')?.value || '17:00';
                const lastLocation = lastRow.querySelector('[data-field="location"]')?.value || 'English Lab';

                clone.querySelectorAll('[data-field]').forEach((input) => {
                    const field = input.dataset.field;
                    input.name = 'schedules[' + idx + '][' + field + ']';

                    if (field === 'date') {
                        input.value = addDaysIso(lastDate, 7);
                    } else if (field === 'start_time') {
                        input.value = lastStart;
                    } else if (field === 'end_time') {
                        input.value = lastEnd;
                    } else if (field === 'location') {
                        input.value = lastLocation;
                    } else {
                        input.value = '';
                    }
                });

                container.appendChild(clone);
                refreshRowUI();

                const titleInput = clone.querySelector('[data-field="title"]');
                if (titleInput) titleInput.focus();
            });

            container.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('[data-remove-schedule-row]');
                if (!removeBtn) return;

                const rows = container.querySelectorAll('[data-schedule-row]');
                if (rows.length <= 1) return;

                removeBtn.closest('[data-schedule-row]').remove();
                refreshRowUI();
            });
        }

        // Modal Edit Jadwal Pertemuan
        const editModal = document.getElementById('schedule-edit-modal');
        const editForm = document.getElementById('schedule-edit-form');
        const closeEditBtn = document.getElementById('schedule-edit-close');
        const cancelEditBtn = document.getElementById('schedule-edit-cancel');

        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function openEditModal(btn) {
            editForm.action = btn.dataset.updateUrl;
            document.getElementById('edit-schedule-title').value = btn.dataset.title || '';
            document.getElementById('edit-schedule-topic').value = btn.dataset.topic || '';
            document.getElementById('edit-schedule-date').value = btn.dataset.date || '';
            document.getElementById('edit-schedule-start').value = btn.dataset.startTime || '15:30';
            document.getElementById('edit-schedule-end').value = btn.dataset.endTime || '17:00';
            document.getElementById('edit-schedule-location').value = btn.dataset.location || '';
            document.getElementById('edit-schedule-description').value = btn.dataset.description || '';

            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        document.addEventListener('click', function (e) {
            const editBtn = e.target.closest('[data-edit-schedule]');
            if (editBtn) {
                openEditModal(editBtn);
                return;
            }
            if (e.target === editModal) {
                closeEditModal();
            }
        });

        if (closeEditBtn) closeEditBtn.addEventListener('click', closeEditModal);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && editModal && !editModal.classList.contains('hidden')) {
                closeEditModal();
            }
        });
    })();
</script>
@endsection
