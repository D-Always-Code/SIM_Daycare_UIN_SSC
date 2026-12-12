{{-- Modal Baca Catatan Detail Kondisi Kesehatan Ananda (Read Only) --}}
<div id="modal-detail-catatan" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs hidden transition-opacity duration-200">
    <div class="relative w-full max-w-md rounded-2xl border shadow-xl p-5 space-y-4"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        
        <div class="flex items-start justify-between gap-3 pb-3 border-b" style="border-color: var(--border-color);">
            <div class="min-w-0">
                <h3 class="text-sm font-bold truncate" style="color: var(--text-primary);" id="modal-anak-nama">
                    Detail Catatan Kesehatan Ananda
                </h3>
                <p class="text-xs mt-0.5" style="color: var(--text-secondary);">
                    Catatan observasi & tindakan dari pengasuh daycare
                </p>
            </div>
            <button
                type="button"
                onclick="closeDetailModal()"
                class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="space-y-3">
            <div class="grid grid-cols-3 gap-2 text-xs">
                <div class="p-2.5 rounded-lg border text-center" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Suhu</span>
                    <span class="font-bold font-mono text-sm mt-0.5 block text-[var(--primary)]" id="modal-suhu">-</span>
                </div>
                <div class="p-2.5 rounded-lg border text-center" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Kondisi</span>
                    <span class="font-bold text-xs mt-0.5 block" style="color: var(--text-primary);" id="modal-kondisi">-</span>
                </div>
                <div class="p-2.5 rounded-lg border text-center" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Waktu Cek</span>
                    <span class="font-mono text-xs mt-0.5 block" style="color: var(--text-secondary);" id="modal-waktu">-</span>
                </div>
            </div>

            <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Catatan Pengasuh & Tindakan:</span>
                <p class="text-xs leading-relaxed whitespace-pre-line" style="color: var(--text-primary);" id="modal-catatan">
                    -
                </p>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <x-ui.button variant="secondary" size="sm" type="button" onclick="closeDetailModal()">
                Tutup
            </x-ui.button>
        </div>

    </div>
</div>
