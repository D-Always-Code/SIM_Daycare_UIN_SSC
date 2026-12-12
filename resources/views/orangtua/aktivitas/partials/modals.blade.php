{{-- MODAL DETAIL AKTIVITAS (READ ONLY - PERSPEKTIF ORANG TUA) --}}
<x-ui.modal id="modal-detail-aktivitas" title="Detail Catatan Kegiatan Ananda" maxWidth="md">
    <div class="space-y-3.5 text-xs">
        {{-- Card Info Header --}}
        <div class="p-3 rounded-lg border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <span style="color: var(--text-secondary);">Ananda:</span>
                    <strong id="detail_akt_anak" class="ml-1 text-[var(--primary)] text-sm block sm:inline"></strong>
                </div>
                <div class="text-right">
                    <span class="font-mono font-bold text-xs px-2 py-0.5 rounded bg-black/5 dark:bg-white/10" id="detail_akt_waktu"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Kategori Kegiatan</span>
                <span id="detail_akt_kategori" class="font-bold text-xs" style="color: var(--text-primary);"></span>
            </div>
            <div>
                <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Judul</span>
                <span id="detail_akt_judul" class="font-bold text-xs" style="color: var(--text-primary);"></span>
            </div>
        </div>

        <div>
            <span class="block font-semibold mb-1" style="color: var(--text-secondary);">Catatan & Perkembangan Ananda</span>
            <p id="detail_akt_deskripsi" class="leading-relaxed p-3 rounded-lg border" style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"></p>
        </div>

        {{-- Foto Lampiran --}}
        <div id="detail_akt_foto_wrapper" class="hidden">
            <span class="block font-semibold mb-1.5" style="color: var(--text-secondary);">Foto Dokumentasi</span>
            <div class="rounded-xl overflow-hidden border bg-black/5" style="border-color: var(--border-color);">
                <img id="detail_akt_foto_img" src="" alt="Dokumentasi Kegiatan" class="w-full rounded-xl object-cover max-h-72">
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-aktivitas')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
