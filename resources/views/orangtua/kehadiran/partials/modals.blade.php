{{-- MODAL DETAIL CATATAN PRESENSI LENGKAP --}}
<x-ui.modal id="modal-detail-catatan" title="Catatan Presensi Ananda" maxWidth="sm">
    <div class="space-y-3.5">
        <div class="p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Ananda:</span>
            <span id="detail_catatan_display_nama" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
        </div>

        <div>
            <span class="text-xs font-semibold block mb-1" style="color: var(--text-primary);">Pesan / Keterangan Presensi:</span>
            <div id="detail_catatan_display_teks"
                 class="p-3.5 rounded-xl border text-xs leading-relaxed whitespace-pre-wrap"
                 style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-secondary);">
                -
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-catatan')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
