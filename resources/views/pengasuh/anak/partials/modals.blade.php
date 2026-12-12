{{-- MODAL DETAIL PROFIL LENGKAP ANAK (DESAIN SAMA DENGAN ADMIN) --}}
<x-ui.modal id="modal-detail-anak" title="Profil Lengkap Anak" maxWidth="md">
    <div id="detail-anak-content" class="space-y-4">
        {{-- Header Identitas Singkat --}}
        <div class="flex items-center gap-3.5 pb-3 border-b" style="border-color: var(--border-color);">
            <div id="detail_modal_avatar" class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-base bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 shrink-0">
                -
            </div>
            <div>
                <h4 id="detail_modal_nama" class="font-bold text-sm" style="color: var(--text-primary);">-</h4>
                <p id="detail_modal_sub" class="text-xs" style="color: var(--text-secondary);">-</p>
            </div>
        </div>

        {{-- 6-Grid Info (Sama persis dengan Admin) --}}
        <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">Jenis Kelamin</span>
                <p id="detail_modal_gender" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">Usia</span>
                <p id="detail_modal_usia" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">Tanggal Lahir</span>
                <p id="detail_modal_tgl_lahir" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">Kelompok</span>
                <p id="detail_modal_kelompok" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">NIK</span>
                <p id="detail_modal_nik" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
            <div class="p-2.5 rounded-lg border" style="border-color: var(--border-color); background-color: var(--bg-app);">
                <span style="color: var(--text-secondary);">Pengasuh Ananda</span>
                <p id="detail_modal_pengasuh" class="font-semibold mt-0.5" style="color: var(--text-primary);">-</p>
            </div>
        </div>

        {{-- Data Orang Tua --}}
        <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
            <span class="font-semibold" style="color: var(--text-primary);">Data Orang Tua:</span>
            <p id="detail_modal_ortu_nama" class="font-medium" style="color: var(--text-primary);">-</p>
            <p id="detail_modal_ortu_kontak" style="color: var(--text-secondary);">-</p>
        </div>

        {{-- Riwayat Alergi --}}
        <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
            <span class="font-semibold text-amber-600 dark:text-amber-400">⚠️ Riwayat Alergi:</span>
            <p id="detail_modal_alergi" style="color: var(--text-secondary);">-</p>
        </div>

        {{-- Catatan Medis & Riwayat Penyakit --}}
        <div class="p-3 rounded-lg border space-y-1 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
            <span class="font-semibold text-rose-600 dark:text-rose-400">🏥 Catatan Medis & Riwayat Penyakit:</span>
            <p id="detail_modal_medis" style="color: var(--text-secondary);">-</p>
        </div>

        {{-- Daftar Penjemput Resmi --}}
        <div class="p-3 rounded-lg border space-y-2 text-xs" style="border-color: var(--border-color); background-color: var(--bg-app);">
            <div class="flex items-center justify-between">
                <span class="font-semibold" style="color: var(--text-primary);">Daftar Penjemput Resmi:</span>
                <span id="detail_modal_penjemput_count" class="text-[11px] font-semibold text-[var(--primary)]">-</span>
            </div>
            <div id="detail_modal_penjemput_list" class="space-y-1.5">
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-anak')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
