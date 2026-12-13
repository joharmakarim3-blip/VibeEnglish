<div id="material-preview-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-[2px] p-3 sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="material-preview-title">
    <div class="bg-white w-full max-w-4xl rounded-2xl border border-[#e6e1d6] shadow-2xl flex flex-col max-h-[92vh] overflow-hidden">
        <div class="px-4 sm:px-5 py-3.5 border-b border-[#e6e1d6] bg-[#faf8f4] flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span id="material-preview-badge" class="px-2 py-0.5 rounded-md bg-[#14283f] text-[#f4d28a] text-[11px] font-bold uppercase shrink-0">FILE</span>
                <h3 id="material-preview-title" class="font-bold text-sm sm:text-base text-[#14283f] truncate">Pratinjau Materi</h3>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="material-preview-newtab"
                   href="#"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#d8d1c3] bg-white text-[#14283f] text-xs font-semibold hover:bg-[#f3efe6] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                    <span>Buka Tab Baru</span>
                </a>
                <a id="material-preview-download"
                   href="#"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>Unduh</span>
                </a>
                <button type="button"
                        id="material-preview-close"
                        aria-label="Tutup pratinjau"
                        class="p-1.5 rounded-lg text-slate-500 hover:text-[#14283f] hover:bg-slate-200/60 transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>

        <div id="material-preview-body" class="p-4 sm:p-5 overflow-auto bg-[#f8f6f1] flex-1 flex items-center justify-center min-h-[280px]">
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('material-preview-modal');
        if (!modal || modal.dataset.bound === '1') return;
        modal.dataset.bound = '1';

        const titleEl = document.getElementById('material-preview-title');
        const badgeEl = document.getElementById('material-preview-badge');
        const bodyEl = document.getElementById('material-preview-body');
        const newTabEl = document.getElementById('material-preview-newtab');
        const downloadEl = document.getElementById('material-preview-download');
        const closeBtn = document.getElementById('material-preview-close');

        const imageExts = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'bmp', 'svg'];
        const frameExts = ['pdf', 'txt', 'csv', 'md'];
        const videoExts = ['mp4', 'webm', 'ogg'];
        const audioExts = ['mp3', 'wav', 'm4a'];

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            bodyEl.innerHTML = '';
            document.body.classList.remove('overflow-hidden');
        }

        function openModal(btn) {
            const previewUrl = btn.dataset.previewUrl || '#';
            const downloadUrl = btn.dataset.downloadUrl || previewUrl;
            const title = btn.dataset.title || 'Materi';
            const ext = (btn.dataset.ext || '').toLowerCase();

            titleEl.textContent = title;
            badgeEl.textContent = ext ? ext.toUpperCase() : 'FILE';
            newTabEl.href = previewUrl;
            downloadEl.href = downloadUrl;
            bodyEl.innerHTML = '';

            if (imageExts.includes(ext)) {
                const img = document.createElement('img');
                img.src = previewUrl;
                img.alt = title;
                img.className = 'max-h-[72vh] w-auto mx-auto rounded-xl border border-[#e6e1d6] bg-white shadow-sm object-contain';
                bodyEl.appendChild(img);
            } else if (frameExts.includes(ext)) {
                const iframe = document.createElement('iframe');
                iframe.src = previewUrl;
                iframe.title = title;
                iframe.className = 'w-full h-[72vh] rounded-xl border border-[#e6e1d6] bg-white';
                bodyEl.appendChild(iframe);
            } else if (videoExts.includes(ext)) {
                const video = document.createElement('video');
                video.src = previewUrl;
                video.controls = true;
                video.className = 'max-h-[72vh] w-full rounded-xl bg-black';
                bodyEl.appendChild(video);
            } else if (audioExts.includes(ext)) {
                const wrap = document.createElement('div');
                wrap.className = 'w-full max-w-md bg-white p-6 rounded-xl border border-[#e6e1d6] text-center space-y-3';
                const label = document.createElement('p');
                label.className = 'text-sm font-semibold text-[#14283f]';
                label.textContent = title;
                const audio = document.createElement('audio');
                audio.src = previewUrl;
                audio.controls = true;
                audio.className = 'w-full';
                wrap.appendChild(label);
                wrap.appendChild(audio);
                bodyEl.appendChild(wrap);
            } else {
                const card = document.createElement('div');
                card.className = 'max-w-md w-full bg-white p-6 rounded-xl border border-[#e6e1d6] text-center space-y-3';

                const iconWrap = document.createElement('div');
                iconWrap.className = 'w-12 h-12 rounded-xl bg-[#faf8f4] border border-[#e6e1d6] mx-auto flex items-center justify-center text-[#14283f] font-bold text-xs uppercase';
                iconWrap.textContent = ext ? '.' + ext : 'FILE';

                const heading = document.createElement('p');
                heading.className = 'text-sm font-bold text-[#14283f]';
                heading.textContent = title;

                const desc = document.createElement('p');
                desc.className = 'text-xs text-slate-500 leading-relaxed';
                desc.textContent = 'Format file ini tidak mendukung pratinjau langsung di dalam halaman browser. Silakan buka di tab baru atau unduh file untuk membacanya.';

                const actions = document.createElement('div');
                actions.className = 'pt-2 flex flex-wrap items-center justify-center gap-2.5';

                const dlBtn = document.createElement('a');
                dlBtn.href = downloadUrl;
                dlBtn.className = 'px-4 py-2 rounded-lg bg-[#14283f] text-white text-xs font-semibold hover:bg-[#1e3a59] transition';
                dlBtn.textContent = 'Unduh File Materi';

                actions.appendChild(dlBtn);
                card.appendChild(iconWrap);
                card.appendChild(heading);
                card.appendChild(desc);
                card.appendChild(actions);
                bodyEl.appendChild(card);
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-material-preview]');
            if (trigger) {
                e.preventDefault();
                openModal(trigger);
                return;
            }
            if (e.target === modal) {
                closeModal();
            }
        });

        closeBtn.addEventListener('click', closeModal);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
