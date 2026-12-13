@extends('layouts.app')

@section('title', 'Kelola Kuis Latihan — VibeEnglish')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    {{-- Form Buat Paket Kuis Baru --}}
    <div class="lg:col-span-5 bg-white p-5 rounded-xl border border-[#e6e1d6] h-fit">
        <div class="flex items-center justify-between gap-2 mb-1">
            <h2 class="text-base font-bold text-[#14283f]">Buat Paket Kuis Baru</h2>
            <span id="quiz-question-counter" class="px-2 py-0.5 rounded-md bg-[#faf8f4] border border-[#e6e1d6] text-[11px] font-semibold text-[#14283f]">
                1 soal
            </span>
        </div>
        <p class="text-xs text-slate-500 mb-4">Buat kuis beserta daftar soal dan opsi pilihan ganda yang dapat ditambah sesuai kebutuhan.</p>

        <form method="POST" action="{{ route('admin.games.store') }}" class="space-y-4" id="create-quiz-form">
            @csrf

            <div class="space-y-3 pb-3.5 border-b border-[#efeae0]">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Kuis</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           required
                           placeholder="Contoh: Quiz 1 — Daily Vocabulary"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pertemuan (opsional)</label>
                    <select name="schedule_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
                        <option value="">Umum</option>
                        @foreach($schedules as $s)
                            <option value="{{ $s->id }}" {{ (string) old('schedule_id') === (string) $s->id ? 'selected' : '' }}>
                                {{ $s->title }} ({{ $s->date->format('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi / Instruksi (opsional)</label>
                    <textarea name="description"
                              rows="2"
                              placeholder="Contoh: Pilih satu jawaban yang paling tepat."
                              class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Daftar Soal Dinamis --}}
            <div id="quiz-questions-container" class="space-y-3.5">
                <div data-question-card data-q-index="0" class="p-3.5 rounded-xl bg-[#faf8f4] border border-[#e6e1d6] space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#e6e1d6]">
                        <span data-question-label class="text-xs font-bold text-[#14283f]">Soal #1</span>
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-1.5 text-xs text-slate-600 font-medium">
                                <span>Poin:</span>
                                <input type="number"
                                       data-q-points
                                       name="questions[0][points]"
                                       value="10"
                                       min="5"
                                       max="100"
                                       required
                                       class="w-16 px-2 py-1 rounded-md border border-slate-300 bg-white text-xs font-semibold text-[#14283f] focus:outline-none focus:border-[#14283f]">
                            </label>
                            <button type="button"
                                    data-remove-question
                                    class="hidden text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline">
                                Hapus Soal
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pertanyaan</label>
                        <textarea data-q-text
                                  name="questions[0][question]"
                                  rows="2"
                                  required
                                  placeholder="Contoh: What is the synonym of 'Happy'?"
                                  class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]"></textarea>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-slate-700">Opsi Pilihan Ganda</label>
                            <span class="text-[11px] text-emerald-700 font-medium">Pilih radio untuk jawaban benar</span>
                        </div>

                        <div data-options-list class="space-y-2">
                            @foreach(['A', 'B', 'C', 'D'] as $optIdx => $letter)
                                <div data-option-row class="flex items-center gap-2">
                                    <input type="radio"
                                           data-opt-radio
                                           name="questions[0][correct_index]"
                                           value="{{ $optIdx }}"
                                           {{ $optIdx === 0 ? 'checked' : '' }}
                                           title="Tandai sebagai jawaban benar"
                                           class="accent-emerald-700 w-4 h-4 shrink-0 cursor-pointer">
                                    <span data-opt-letter class="w-6 h-6 rounded-md bg-white border border-[#d8d1c3] text-[11px] font-bold text-[#14283f] flex items-center justify-center shrink-0">
                                        {{ $letter }}
                                    </span>
                                    <input type="text"
                                           data-opt-input
                                           name="questions[0][options][{{ $optIdx }}]"
                                           required
                                           placeholder="Pilihan {{ $letter }}"
                                           class="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm focus:outline-none focus:border-[#14283f]">
                                    <button type="button"
                                            data-remove-option
                                            title="Hapus opsi ini"
                                            class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <button type="button"
                                data-add-option
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#14283f] hover:text-[#1e3a59] px-2.5 py-1 rounded-md bg-white border border-[#d8d1c3] hover:bg-[#efeae0] transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                            <span>Tambah Opsi Pilihan</span>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button"
                    id="add-quiz-question-btn"
                    class="w-full py-2 rounded-lg border border-dashed border-[#bfb6a4] bg-[#faf8f4] text-[#14283f] font-semibold text-xs hover:bg-[#efeae0] transition flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                <span>Tambah Soal Lagi</span>
            </button>

            <button type="submit"
                    id="submit-quiz-btn"
                    class="w-full py-2.5 rounded-lg bg-[#14283f] text-white font-semibold text-sm hover:bg-[#1e3a59] transition">
                Simpan Paket Kuis
            </button>
        </form>
    </div>

    {{-- Daftar Paket Kuis --}}
    <div class="lg:col-span-7 space-y-4">
        <div class="flex items-center justify-between gap-2">
            <h1 class="text-lg font-bold text-[#14283f]">Daftar Paket Kuis ({{ $quizzes->count() }})</h1>
        </div>

        @forelse($quizzes as $qIndex => $quiz)
            @php
                $totalPoints = $quiz->questions->sum('points');
            @endphp
            <div class="bg-white rounded-xl border border-[#e6e1d6] overflow-hidden">
                <div class="p-4 sm:p-5 flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-base text-[#14283f]">{{ $quiz->title }}</h3>
                            <span class="px-2 py-0.5 rounded-md bg-[#faf8f4] border border-[#e6e1d6] text-[11px] font-semibold text-[#14283f]">
                                {{ $quiz->questions->count() }} soal
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-[#faf3e3] text-[#a46b27] text-[11px] font-semibold">
                                Total +{{ $totalPoints }} pts
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">
                            @if($quiz->schedule)
                                Pertemuan: {{ $quiz->schedule->title }} ({{ $quiz->schedule->date->format('d M Y') }}) ·
                            @else
                                Kuis Umum ·
                            @endif
                            Dikerjakan {{ $quiz->attempts_count }} kali
                        </p>
                        @if($quiz->description)
                            <p class="text-xs sm:text-sm text-slate-600 pt-1">{{ $quiz->description }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button"
                                data-open-add-question
                                data-quiz-title="{{ $quiz->title }}"
                                data-store-url="{{ route('admin.games.questions.store', $quiz) }}"
                                class="px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                            + Tambah Soal
                        </button>
                        <button type="button"
                                data-toggle-quiz-questions="quiz-panel-{{ $quiz->id }}"
                                class="px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-[#14283f] text-xs font-semibold hover:bg-[#efeae0] transition">
                            {{ $qIndex === 0 ? 'Sembunyikan Soal' : 'Lihat Soal' }}
                        </button>
                        <form method="POST" action="{{ route('admin.games.quizzes.delete', $quiz) }}" onsubmit="return confirm('Hapus paket kuis ini beserta seluruh soal di dalamnya?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-2.5 py-1.5 rounded-lg text-rose-600 text-xs font-medium hover:bg-rose-50 transition">Hapus</button>
                        </form>
                    </div>
                </div>

                <div id="quiz-panel-{{ $quiz->id }}" class="{{ $qIndex === 0 ? '' : 'hidden' }} border-t border-[#efeae0] bg-[#fcfbf8] p-4 sm:p-5 space-y-3">
                    @forelse($quiz->questions as $idx => $q)
                        @php $opts = $q->resolvedOptions(); @endphp
                        <div class="bg-white p-3.5 rounded-xl border border-[#e6e1d6] flex justify-between items-start gap-3">
                            <div class="space-y-2 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-sm text-[#14283f]">{{ $idx + 1 }}. {{ $q->question }}</p>
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#faf3e3] text-[#a46b27]">+{{ $q->points }} pts</span>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-x-5 gap-y-1.5 text-xs text-slate-600">
                                    @foreach($opts as $letter => $optText)
                                        @php $isCorrect = strtolower($q->correct_option) === strtolower($letter); @endphp
                                        <div class="flex items-start gap-1.5 {{ $isCorrect ? 'font-semibold text-emerald-700' : '' }}">
                                            <span class="uppercase shrink-0">{{ $letter }}.</span>
                                            <span>{{ $optText }}</span>
                                            @if($isCorrect)
                                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 shrink-0">Benar</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.games.delete', $q) }}" onsubmit="return confirm('Hapus soal ini dari kuis?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-2 py-1 rounded-md text-rose-600 text-xs font-medium hover:bg-rose-50 transition shrink-0">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada soal di paket kuis ini.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-xl border border-[#e6e1d6] text-sm text-slate-500">
                Belum ada paket kuis. Buat paket kuis pertama melalui formulir di samping.
            </div>
        @endforelse
    </div>
</div>

{{-- Modal Tambah Soal ke Paket Kuis yang Sudah Ada --}}
<div id="add-question-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="add-question-modal-title">
    <div class="bg-white w-full max-w-lg rounded-2xl border border-[#e6e1d6] shadow-2xl overflow-hidden max-h-[92vh] flex flex-col">
        <div class="px-5 py-3.5 border-b border-[#e6e1d6] bg-[#faf8f4] flex items-center justify-between gap-3">
            <div>
                <h3 id="add-question-modal-title" class="font-bold text-sm sm:text-base text-[#14283f]">Tambah Soal Kuis</h3>
                <p id="add-question-modal-subtitle" class="text-xs text-slate-500"></p>
            </div>
            <button type="button" id="add-question-modal-close" aria-label="Tutup" class="p-1.5 rounded-lg text-slate-500 hover:text-[#14283f] hover:bg-slate-200/60 transition">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="add-single-question-form" method="POST" action="#" class="p-5 space-y-3.5 overflow-y-auto">
            @csrf

            <div class="flex items-center justify-between gap-3">
                <label class="block text-xs font-semibold text-slate-700">Pertanyaan Baru</label>
                <label class="flex items-center gap-1.5 text-xs text-slate-600 font-medium">
                    <span>Poin:</span>
                    <input type="number" name="points" value="10" min="5" max="100" required class="w-16 px-2 py-1 rounded-md border border-slate-300 text-xs font-semibold text-[#14283f] focus:outline-none focus:border-[#14283f]">
                </label>
            </div>

            <textarea name="question" rows="2" required placeholder="Tulis pertanyaan..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]"></textarea>

            <div data-single-question-options-box class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-semibold text-slate-700">Opsi Pilihan Ganda</label>
                    <span class="text-[11px] text-emerald-700 font-medium">Pilih radio untuk jawaban benar</span>
                </div>

                <div data-modal-options-list class="space-y-2"></div>

                <button type="button"
                        id="modal-add-option-btn"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#14283f] hover:text-[#1e3a59] px-2.5 py-1 rounded-md bg-[#faf8f4] border border-[#d8d1c3] hover:bg-[#efeae0] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                    <span>Tambah Opsi Pilihan</span>
                </button>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" id="add-question-modal-cancel" class="px-4 py-2 rounded-lg border border-[#d8d1c3] bg-[#faf8f4] text-[#14283f] text-xs font-semibold hover:bg-[#efeae0] transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                    Simpan Soal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const LETTERS = 'ABCDEFGHIJ'.split('');
        const MIN_OPTIONS = 2;
        const MAX_OPTIONS = LETTERS.length;

        const questionsContainer = document.getElementById('quiz-questions-container');
        const addQuestionBtn = document.getElementById('add-quiz-question-btn');
        const questionCounter = document.getElementById('quiz-question-counter');
        let nextQuestionIdx = 1;

        function buildOptionRowElement(radioName, inputNamePrefix, optIdx, isChecked) {
            const letter = LETTERS[optIdx] || String(optIdx + 1);
            const row = document.createElement('div');
            row.setAttribute('data-option-row', '');
            row.className = 'flex items-center gap-2';

            row.innerHTML =
                '<input type="radio" data-opt-radio name="' + radioName + '" value="' + optIdx + '" ' + (isChecked ? 'checked' : '') + ' title="Tandai sebagai jawaban benar" class="accent-emerald-700 w-4 h-4 shrink-0 cursor-pointer">' +
                '<span data-opt-letter class="w-6 h-6 rounded-md bg-white border border-[#d8d1c3] text-[11px] font-bold text-[#14283f] flex items-center justify-center shrink-0">' + letter + '</span>' +
                '<input type="text" data-opt-input name="' + inputNamePrefix + '[' + optIdx + ']" required placeholder="Pilihan ' + letter + '" class="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm focus:outline-none focus:border-[#14283f]">' +
                '<button type="button" data-remove-option title="Hapus opsi ini" class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition shrink-0">' +
                    '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>' +
                '</button>';

            return row;
        }

        function syncOptionsInList(optionsList, radioName, inputNamePrefix, addBtn) {
            const rows = Array.from(optionsList.querySelectorAll('[data-option-row]'));
            let hasChecked = rows.some((r) => r.querySelector('[data-opt-radio]')?.checked);

            rows.forEach((row, idx) => {
                const letter = LETTERS[idx] || String(idx + 1);
                const radio = row.querySelector('[data-opt-radio]');
                const badge = row.querySelector('[data-opt-letter]');
                const input = row.querySelector('[data-opt-input]');
                const removeBtn = row.querySelector('[data-remove-option]');

                if (radio) {
                    radio.name = radioName;
                    radio.value = String(idx);
                    if (!hasChecked && idx === 0) {
                        radio.checked = true;
                        hasChecked = true;
                    }
                }
                if (badge) badge.textContent = letter;
                if (input) {
                    input.name = inputNamePrefix + '[' + idx + ']';
                    input.placeholder = 'Pilihan ' + letter;
                }
                if (removeBtn) {
                    const canRemove = rows.length > MIN_OPTIONS;
                    removeBtn.disabled = !canRemove;
                    removeBtn.classList.toggle('opacity-30', !canRemove);
                    removeBtn.classList.toggle('pointer-events-none', !canRemove);
                }
            });

            if (addBtn) {
                const canAdd = rows.length < MAX_OPTIONS;
                addBtn.classList.toggle('hidden', !canAdd);
            }
        }

        function syncAllQuestions() {
            const cards = Array.from(questionsContainer.querySelectorAll('[data-question-card]'));
            const total = cards.length;

            cards.forEach((card, visualIdx) => {
                const qIdx = card.dataset.qIndex;
                const label = card.querySelector('[data-question-label]');
                if (label) label.textContent = 'Soal #' + (visualIdx + 1);

                const removeQBtn = card.querySelector('[data-remove-question]');
                if (removeQBtn) removeQBtn.classList.toggle('hidden', total <= 1);

                const optionsList = card.querySelector('[data-options-list]');
                const addOptBtn = card.querySelector('[data-add-option]');
                if (optionsList) {
                    syncOptionsInList(
                        optionsList,
                        'questions[' + qIdx + '][correct_index]',
                        'questions[' + qIdx + '][options]',
                        addOptBtn
                    );
                }
            });

            if (questionCounter) {
                questionCounter.textContent = total + ' soal';
            }
        }

        if (questionsContainer && addQuestionBtn) {
            syncAllQuestions();

            addQuestionBtn.addEventListener('click', function () {
                const qIdx = nextQuestionIdx++;
                const card = document.createElement('div');
                card.setAttribute('data-question-card', '');
                card.dataset.qIndex = String(qIdx);
                card.className = 'p-3.5 rounded-xl bg-[#faf8f4] border border-[#e6e1d6] space-y-3';

                card.innerHTML =
                    '<div class="flex items-center justify-between gap-2 pb-2 border-b border-[#e6e1d6]">' +
                        '<span data-question-label class="text-xs font-bold text-[#14283f]">Soal</span>' +
                        '<div class="flex items-center gap-2">' +
                            '<label class="flex items-center gap-1.5 text-xs text-slate-600 font-medium">' +
                                '<span>Poin:</span>' +
                                '<input type="number" data-q-points name="questions[' + qIdx + '][points]" value="10" min="5" max="100" required class="w-16 px-2 py-1 rounded-md border border-slate-300 bg-white text-xs font-semibold text-[#14283f] focus:outline-none focus:border-[#14283f]">' +
                            '</label>' +
                            '<button type="button" data-remove-question class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline">Hapus Soal</button>' +
                        '</div>' +
                    '</div>' +
                    '<div>' +
                        '<label class="block text-xs font-semibold text-slate-700 mb-1">Pertanyaan</label>' +
                        '<textarea data-q-text name="questions[' + qIdx + '][question]" rows="2" required placeholder="Tulis pertanyaan..." class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:border-[#14283f]"></textarea>' +
                    '</div>' +
                    '<div class="space-y-2">' +
                        '<div class="flex items-center justify-between gap-2">' +
                            '<label class="block text-xs font-semibold text-slate-700">Opsi Pilihan Ganda</label>' +
                            '<span class="text-[11px] text-emerald-700 font-medium">Pilih radio untuk jawaban benar</span>' +
                        '</div>' +
                        '<div data-options-list class="space-y-2"></div>' +
                        '<button type="button" data-add-option class="inline-flex items-center gap-1 text-xs font-semibold text-[#14283f] hover:text-[#1e3a59] px-2.5 py-1 rounded-md bg-white border border-[#d8d1c3] hover:bg-[#efeae0] transition">' +
                            '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>' +
                            '<span>Tambah Opsi Pilihan</span>' +
                        '</button>' +
                    '</div>';

                const optList = card.querySelector('[data-options-list]');
                for (let i = 0; i < 4; i++) {
                    optList.appendChild(
                        buildOptionRowElement(
                            'questions[' + qIdx + '][correct_index]',
                            'questions[' + qIdx + '][options]',
                            i,
                            i === 0
                        )
                    );
                }

                questionsContainer.appendChild(card);
                syncAllQuestions();

                const textarea = card.querySelector('[data-q-text]');
                if (textarea) textarea.focus();
            });

            questionsContainer.addEventListener('click', function (e) {
                const addOptBtn = e.target.closest('[data-add-option]');
                if (addOptBtn) {
                    const card = addOptBtn.closest('[data-question-card]');
                    const qIdx = card.dataset.qIndex;
                    const optList = card.querySelector('[data-options-list]');
                    const currentCount = optList.querySelectorAll('[data-option-row]').length;
                    if (currentCount >= MAX_OPTIONS) return;

                    const newRow = buildOptionRowElement(
                        'questions[' + qIdx + '][correct_index]',
                        'questions[' + qIdx + '][options]',
                        currentCount,
                        false
                    );
                    optList.appendChild(newRow);
                    syncAllQuestions();
                    newRow.querySelector('[data-opt-input]')?.focus();
                    return;
                }

                const removeOptBtn = e.target.closest('[data-remove-option]');
                if (removeOptBtn) {
                    const card = removeOptBtn.closest('[data-question-card]');
                    const optList = card.querySelector('[data-options-list]');
                    if (optList.querySelectorAll('[data-option-row]').length <= MIN_OPTIONS) return;

                    removeOptBtn.closest('[data-option-row]').remove();
                    syncAllQuestions();
                    return;
                }

                const removeQBtn = e.target.closest('[data-remove-question]');
                if (removeQBtn) {
                    if (questionsContainer.querySelectorAll('[data-question-card]').length <= 1) return;
                    removeQBtn.closest('[data-question-card]').remove();
                    syncAllQuestions();
                }
            });
        }

        // Toggle tampil/sembunyikan daftar soal pada kartu paket kuis
        document.addEventListener('click', function (e) {
            const toggleBtn = e.target.closest('[data-toggle-quiz-questions]');
            if (toggleBtn) {
                const targetId = toggleBtn.dataset.toggleQuizQuestions;
                const panel = document.getElementById(targetId);
                if (!panel) return;
                const isHidden = panel.classList.toggle('hidden');
                toggleBtn.textContent = isHidden ? 'Lihat Soal' : 'Sembunyikan Soal';
            }
        });

        // Modal Tambah Soal ke Paket Kuis yang Sudah Ada
        const modal = document.getElementById('add-question-modal');
        const modalForm = document.getElementById('add-single-question-form');
        const modalSubtitle = document.getElementById('add-question-modal-subtitle');
        const modalOptionsList = modal ? modal.querySelector('[data-modal-options-list]') : null;
        const modalAddOptionBtn = document.getElementById('modal-add-option-btn');
        const modalCloseBtn = document.getElementById('add-question-modal-close');
        const modalCancelBtn = document.getElementById('add-question-modal-cancel');

        function resetModalOptions() {
            if (!modalOptionsList) return;
            modalOptionsList.innerHTML = '';
            for (let i = 0; i < 4; i++) {
                modalOptionsList.appendChild(
                    buildOptionRowElement('correct_index', 'options', i, i === 0)
                );
            }
            syncOptionsInList(modalOptionsList, 'correct_index', 'options', modalAddOptionBtn);
        }

        function closeAddQuestionModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function openAddQuestionModal(btn) {
            modalForm.reset();
            modalForm.action = btn.dataset.storeUrl;
            modalSubtitle.textContent = 'Paket Kuis: ' + (btn.dataset.quizTitle || '');
            resetModalOptions();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        if (modal && modalOptionsList && modalAddOptionBtn) {
            modalAddOptionBtn.addEventListener('click', function () {
                const count = modalOptionsList.querySelectorAll('[data-option-row]').length;
                if (count >= MAX_OPTIONS) return;
                const row = buildOptionRowElement('correct_index', 'options', count, false);
                modalOptionsList.appendChild(row);
                syncOptionsInList(modalOptionsList, 'correct_index', 'options', modalAddOptionBtn);
                row.querySelector('[data-opt-input]')?.focus();
            });

            modalOptionsList.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('[data-remove-option]');
                if (!removeBtn) return;
                if (modalOptionsList.querySelectorAll('[data-option-row]').length <= MIN_OPTIONS) return;
                removeBtn.closest('[data-option-row]').remove();
                syncOptionsInList(modalOptionsList, 'correct_index', 'options', modalAddOptionBtn);
            });

            document.addEventListener('click', function (e) {
                const openBtn = e.target.closest('[data-open-add-question]');
                if (openBtn) {
                    openAddQuestionModal(openBtn);
                    return;
                }
                if (e.target === modal) {
                    closeAddQuestionModal();
                }
            });

            if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeAddQuestionModal);
            if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeAddQuestionModal);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeAddQuestionModal();
                }
            });
        }
    })();
</script>
@endsection
