{{-- Komponen Lightbox / Mode View Zoom Foto Penjemput (z-[100] agar di atas modal lain) --}}
<div id="modal-zoom-foto-penjemput"
     class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
     onclick="if (event.target === this) closeZoomFotoPenjemput()">
    <div class="w-full max-w-2xl rounded-2xl border shadow-2xl overflow-hidden flex flex-col max-h-[90vh]"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        {{-- Header Toolbar --}}
        <div class="px-4 py-3 border-b flex items-center justify-between gap-3"
             style="border-color: var(--border-color);">
            <div class="min-w-0">
                <h4 id="zoom_penjemput_nama" class="text-sm font-bold truncate" style="color: var(--text-primary);">-</h4>
                <p id="zoom_penjemput_hubungan" class="text-[11px] truncate" style="color: var(--text-muted);">-</p>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" onclick="adjustZoomFotoPenjemput(-0.25)"
                        class="px-2 py-1 rounded-lg border text-xs font-bold hover:bg-black/5 dark:hover:bg-white/10 cursor-pointer"
                        style="border-color: var(--border-color); color: var(--text-primary);" title="Perkecil">−</button>
                <span id="zoom_penjemput_scale_label" class="text-[11px] font-semibold w-11 text-center" style="color: var(--text-secondary);">100%</span>
                <button type="button" onclick="adjustZoomFotoPenjemput(0.25)"
                        class="px-2 py-1 rounded-lg border text-xs font-bold hover:bg-black/5 dark:hover:bg-white/10 cursor-pointer"
                        style="border-color: var(--border-color); color: var(--text-primary);" title="Perbesar">+</button>
                <button type="button" onclick="resetZoomFotoPenjemput()"
                        class="px-2 py-1 rounded-lg border text-[11px] font-medium hover:bg-black/5 dark:hover:bg-white/10 cursor-pointer"
                        style="border-color: var(--border-color); color: var(--text-secondary);">Reset</button>
                <a id="zoom_penjemput_open_tab" href="#" target="_blank"
                   class="px-2 py-1 rounded-lg border text-[11px] font-medium hover:bg-black/5 dark:hover:bg-white/10"
                   style="border-color: var(--border-color); color: var(--text-secondary);" title="Buka di tab baru">Tab Baru</a>
                <button type="button" onclick="closeZoomFotoPenjemput()"
                        class="p-1.5 rounded-lg hover:bg-black/10 dark:hover:bg-white/10 cursor-pointer"
                        style="color: var(--text-secondary);" title="Tutup">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Area Gambar Zoomable --}}
        <div class="flex-1 overflow-auto bg-black/90 flex items-center justify-center p-4 min-h-[300px]">
            <img id="zoom_penjemput_img"
                 src=""
                 alt="Foto Penjemput"
                 onclick="toggleZoomFotoPenjemput()"
                 class="max-h-[65vh] max-w-full object-contain transition-transform duration-200 cursor-zoom-in select-none"
                 style="transform: scale(1); transform-origin: center center;">
        </div>

        {{-- Footer Verifikasi --}}
        <div class="px-4 py-2.5 border-t flex items-center justify-between gap-3 text-[11px]"
             style="border-color: var(--border-color);">
            <span class="text-amber-600 dark:text-amber-400 font-medium">
                Klik gambar untuk zoom cepat • Cocokkan wajah &amp; nama lengkap dengan KTP fisik penjemput.
            </span>
            <x-ui.button variant="secondary" size="sm" type="button" onclick="closeZoomFotoPenjemput()">
                Tutup
            </x-ui.button>
        </div>
    </div>
</div>

@once
<script>
    window._zoomPenjemputScale = 1;

    function applyZoomFotoPenjemput() {
        const img = document.getElementById('zoom_penjemput_img');
        const label = document.getElementById('zoom_penjemput_scale_label');
        if (img) {
            img.style.transform = `scale(${window._zoomPenjemputScale})`;
            img.classList.toggle('cursor-zoom-in', window._zoomPenjemputScale <= 1);
            img.classList.toggle('cursor-zoom-out', window._zoomPenjemputScale > 1);
        }
        if (label) {
            label.innerText = Math.round(window._zoomPenjemputScale * 100) + '%';
        }
    }

    function adjustZoomFotoPenjemput(delta) {
        window._zoomPenjemputScale = Math.min(3, Math.max(0.5, window._zoomPenjemputScale + delta));
        applyZoomFotoPenjemput();
    }

    function resetZoomFotoPenjemput() {
        window._zoomPenjemputScale = 1;
        applyZoomFotoPenjemput();
    }

    function toggleZoomFotoPenjemput() {
        window._zoomPenjemputScale = window._zoomPenjemputScale > 1 ? 1 : 1.75;
        applyZoomFotoPenjemput();
    }

    function openZoomFotoPenjemput(url, nama, hubungan) {
        const modal = document.getElementById('modal-zoom-foto-penjemput');
        const img = document.getElementById('zoom_penjemput_img');
        const openTab = document.getElementById('zoom_penjemput_open_tab');
        if (img) img.src = url;
        if (openTab) openTab.href = url;
        document.getElementById('zoom_penjemput_nama').innerText = nama || '-';
        document.getElementById('zoom_penjemput_hubungan').innerText = hubungan || '-';
        resetZoomFotoPenjemput();
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeZoomFotoPenjemput() {
        const modal = document.getElementById('modal-zoom-foto-penjemput');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeZoomFotoPenjemput();
        }
    });
</script>
@endonce
