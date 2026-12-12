{{-- MODAL CHECK-IN & STATUS KEHADIRAN TERPADU --}}
<x-ui.modal id="modal-checkin" title="Presensi Kehadiran Anak" maxWidth="sm">
    <form id="form-checkin" method="POST" action="{{ route('pengasuh.kehadiran.checkin') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="anak_id" id="checkin_input_anak_id">

        <div class="p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
            <span id="checkin_display_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
        </div>

        {{-- Status Kehadiran --}}
        <div class="space-y-1.5">
            <label for="checkin_select_status" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Kehadiran <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select
                    name="status"
                    id="checkin_select_status"
                    onchange="toggleCheckinWaktu(this.value)"
                    class="w-full h-9 px-3 text-xs rounded-lg border outline-none font-semibold cursor-pointer appearance-none"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                    required
                >
                    <option value="hadir">🟢 Hadir di Daycare</option>
                    <option value="sakit">🩺 Sakit</option>
                    <option value="izin">📋 Izin</option>
                    <option value="alpa">❌ Alpa (Tanpa Keterangan)</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Waktu Masuk (Ditampilkan jika Hadir) --}}
        @php
            $nowJam = \Carbon\Carbon::now()->format('H:i');
            $defaultJamMasuk = ($nowJam >= '07:00' && $nowJam <= '18:00') ? $nowJam : '07:30';
        @endphp
        <div id="checkin_waktu_wrapper">
            <x-ui.input
                label="Waktu Datang (Check-in)"
                name="jam_masuk"
                id="checkin_input_jam_masuk"
                type="time"
                min="07:00"
                max="18:00"
                value="{{ $defaultJamMasuk }}"
            />
        </div>

        {{-- Catatan / Keterangan Bebas --}}
        <div class="space-y-1.5">
            <label id="checkin_catatan_label" for="checkin_catatan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Bebas / Pesan Orang Tua
            </label>
            <textarea
                id="checkin_catatan"
                name="catatan"
                rows="3"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Pesan pengantar orang tua, titipan obat, atau alasan izin/sakit..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-checkin')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-checkin" class="!bg-emerald-600 hover:!bg-emerald-700">
            Simpan Presensi
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL CHECK-IN SERENTAK (BULK CHECK-IN) --}}
@if($kelompok)
<x-ui.modal id="modal-bulk-checkin" title="Check-in Serentak Rombongan" maxWidth="sm">
    <form id="form-bulk-checkin" method="POST" action="{{ route('pengasuh.kehadiran.bulk-checkin') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="kelompok_id" value="{{ $kelompok->id }}">

        <div class="p-3 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-xs font-bold block" style="color: var(--text-primary);">
                Check-in untuk {{ $totalBelumDatang }} Anak Belum Datang
            </span>
            <p class="text-[11px]" style="color: var(--text-secondary);">
                Tindakan ini akan otomatis menandai status <strong>Hadir</strong> untuk semua anak di kelompok {{ $kelompok->nama_kelompok }} yang belum presensi hari ini.
            </p>
        </div>

        <x-ui.input
            label="Waktu Kedatangan Serentak"
            name="jam_masuk"
            type="time"
            min="07:00"
            max="18:00"
            value="{{ $defaultJamMasuk }}"
            required
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-bulk-checkin')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-bulk-checkin" class="!bg-emerald-600 hover:!bg-emerald-700">
            Check-in Serentak Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>
@endif

{{-- MODAL LIHAT DETAIL CATATAN PRESENSI LENGKAP --}}
<x-ui.modal id="modal-detail-catatan" title="Rincian Catatan Presensi" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak:</span>
                <span id="detail_catatan_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <x-ui.badge variant="primary">Presensi</x-ui.badge>
        </div>

        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                Catatan / Pesan Pengantar Lengkap:
            </span>
            <p id="detail_catatan_teks" class="text-xs leading-relaxed whitespace-pre-line" style="color: var(--text-secondary);">
                -
            </p>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-catatan')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
