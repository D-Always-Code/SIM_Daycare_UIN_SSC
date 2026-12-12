{{-- MODAL TINJAU & VERIFIKASI PENDAFTARAN --}}
<x-ui.modal id="modal-verifikasi" title="Tinjau & Verifikasi Pendaftaran" maxWidth="xl">
    <div class="space-y-4">
        {{-- Banner Status Verifikasi --}}
        <div id="modal-status-banner" class="p-3.5 rounded-xl border flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div id="modal-status-icon" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs bg-slate-100 dark:bg-slate-800 text-slate-600 shrink-0">
                    📋
                </div>
                <div class="min-w-0">
                    <div id="modal-nomor" class="text-xs font-bold truncate" style="color: var(--text-primary);">#REG-0000</div>
                    <div id="modal-status-text" class="text-[11px] font-medium" style="color: var(--text-secondary);">Status Pendaftaran</div>
                </div>
            </div>
            <div id="modal-badge-container" class="shrink-0"></div>
        </div>

        {{-- Profil Calon Anak --}}
        <div class="p-4 rounded-xl border space-y-3.5" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            <div class="flex items-center gap-3">
                <div id="modal-foto-placeholder" class="w-11 h-11 rounded-full text-white font-bold flex items-center justify-center text-sm border shrink-0" style="background-color: var(--primary);">
                    AN
                </div>
                <img id="modal-foto-img" src="" alt="Foto Anak" class="w-11 h-11 rounded-full object-cover border hidden shrink-0" style="border-color: var(--border-color);">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        <h3 id="modal-anak-nama" class="text-sm font-bold truncate" style="color: var(--text-primary);">-</h3>
                        <span id="modal-paket-badge" class="px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0">
                            Paket Reguler
                        </span>
                    </div>
                    <p class="text-xs mt-0.5" style="color: var(--text-secondary);">
                        Panggilan: <span id="modal-nama-panggilan" class="font-semibold" style="color: var(--text-primary);">-</span>
                    </p>
                </div>
            </div>

            {{-- Data Calon Anak (Vertikal ke bawah, tidak menyamping) --}}
            <div class="pt-3 border-t text-xs space-y-2" style="border-color: var(--border-color);">
                <div class="flex items-center justify-between pb-1.5 border-b border-dashed" style="border-color: var(--border-color);">
                    <span style="color: var(--text-secondary);">Jenis Kelamin</span>
                    <span id="modal-jenis-kelamin" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
                <div class="flex items-center justify-between pb-1.5 border-b border-dashed" style="border-color: var(--border-color);">
                    <span style="color: var(--text-secondary);">Usia Saat Ini</span>
                    <span id="modal-usia" class="font-bold text-xs text-[var(--primary)]">-</span>
                </div>
                <div class="flex items-center justify-between pb-1.5 border-b border-dashed" style="border-color: var(--border-color);">
                    <span style="color: var(--text-secondary);">Tempat, Tanggal Lahir</span>
                    <span id="modal-ttl" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
                <div class="flex items-center justify-between" style="border-color: var(--border-color);">
                    <span style="color: var(--text-secondary);">NIK Calon Anak</span>
                    <span id="modal-nik" class="font-mono font-semibold" style="color: var(--text-primary);">-</span>
                </div>
            </div>

            {{-- Riwayat Alergi & Catatan Medis Khusus --}}
            <div class="pt-3 border-t text-xs space-y-2.5" style="border-color: var(--border-color);">
                <div>
                    <div id="modal-riwayat-alergi-status" class="block text-[10px] uppercase font-semibold text-slate-400 mb-1">
                        Riwayat Alergi
                    </div>
                    <div id="modal-riwayat-alergi-box" class="p-2.5 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p id="modal-riwayat-alergi" class="leading-relaxed" style="color: var(--text-secondary);">
                            -
                        </p>
                    </div>
                </div>

                <div>
                    <div id="modal-catatan-medis-status" class="block text-[10px] uppercase font-semibold text-slate-400 mb-1">
                        Catatan Medis Khusus
                    </div>
                    <div id="modal-catatan-medis-box" class="p-2.5 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p id="modal-catatan-medis" class="leading-relaxed" style="color: var(--text-secondary);">
                            -
                        </p>
                    </div>
                </div>
            </div>

            {{-- Dokumen Berkas Persyaratan (Akta, KK, Bukti Bayar) --}}
            <div class="pt-3 border-t text-xs space-y-2" style="border-color: var(--border-color);">
                <span class="block text-[10px] uppercase font-semibold text-slate-400">Dokumen Berkas Terlampir</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Akta Kelahiran</span>
                        <div id="modal-berkas-akta">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Kartu Keluarga</span>
                        <div id="modal-berkas-kk">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Bukti Bayar (Pihak 3)</span>
                        <div id="modal-berkas-bukti-pembayaran">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Orang Tua & Pengajuan --}}
        <div class="p-4 rounded-xl border space-y-2.5 text-xs" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Orang Tua / Wali</span>
                <span id="modal-ortu-nama" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Kontak HP / WhatsApp</span>
                <div id="modal-ortu-kontak-container">
                    <span id="modal-ortu-kontak" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
            </div>
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Tanggal Pengajuan</span>
                <span id="modal-tanggal-daftar" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex items-center justify-between" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Kelompok Saat Ini</span>
                <span id="modal-kelompok-saat-ini" class="font-bold text-emerald-600 dark:text-emerald-400">-</span>
            </div>
        </div>

        {{-- Form Putusan Verifikasi (Admin Action Box) --}}
        <div class="p-4 rounded-xl border space-y-3.5 text-xs" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            <div class="flex items-center gap-2 pb-2 border-b" style="border-color: var(--border-color);">
                <div class="w-6 h-6 rounded-md flex items-center justify-center font-bold text-xs bg-[var(--primary)] text-white">
                    ⚖️
                </div>
                <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                    Putusan Verifikasi & Ploting Kelompok
                </h4>
            </div>

            <form id="form-verifikasi" method="POST" action="" class="space-y-3.5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                        Keputusan Status <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border cursor-pointer hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                               style="border-color: var(--border-color);">
                            <input type="radio" name="status" value="diterima" id="status-diterima" class="text-[var(--primary)]" onchange="handleStatusChange('diterima')">
                            <span class="text-xs font-semibold text-[#2E7D5B]">✓ Terima</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 rounded-lg border cursor-pointer hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                               style="border-color: var(--border-color);">
                            <input type="radio" name="status" value="menunggu" id="status-menunggu" class="text-[var(--primary)]" onchange="handleStatusChange('menunggu')">
                            <span class="text-xs font-semibold text-[#D99A2B]">⏳ Tunda</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 rounded-lg border cursor-pointer hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                               style="border-color: var(--border-color);">
                            <input type="radio" name="status" value="ditolak" id="status-ditolak" class="text-[var(--primary)]" onchange="handleStatusChange('ditolak')">
                            <span class="text-xs font-semibold text-[#D64545]">✕ Tolak</span>
                        </label>
                    </div>
                </div>

                {{-- Penempatan Kelompok (Hanya saat status diterima) --}}
                <div id="kelompok-container" class="space-y-1.5">
                    <x-ui.select
                        label="Penempatan Kelompok Usia Anak"
                        id="modal-select-kelompok"
                        name="kelompok_id"
                        placeholder="-- Pilih Kelompok Usia --"
                    >
                        @foreach($kelompoks as $kelompok)
                            @php
                                $minM = 0; $maxM = 999;
                                if (preg_match('/(\d+)\s*(bulan|thn|tahun)?\s*[-–]\s*(\d+)\s*(bulan|thn|tahun)/i', $kelompok->rentang_usia, $m)) {
                                    $v1 = (int) $m[1];
                                    $u1 = strtolower($m[2] ?? '');
                                    $v2 = (int) $m[3];
                                    $u2 = strtolower($m[4] ?? '');
                                    if (!$u1) $u1 = $u2;
                                    $minM = (str_contains($u1, 'th') || str_contains($u1, 'tahun')) ? $v1 * 12 : $v1;
                                    $maxM = (str_contains($u2, 'th') || str_contains($u2, 'tahun')) ? $v2 * 12 : $v2;
                                }
                            @endphp
                            <option value="{{ $kelompok->id }}" data-min-months="{{ $minM }}" data-max-months="{{ $maxM }}">
                                {{ $kelompok->nama_kelompok }} ({{ $kelompok->rentang_usia }}) - Kapasitas: {{ $kelompok->kapasitas }} anak
                            </option>
                        @endforeach
                    </x-ui.select>
                    
                    {{-- Keterangan Otomatisasi Kelompok Berdasarkan Usia --}}
                    <div id="modal-kelompok-auto-info" class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400 hidden flex items-center gap-1.5 mt-1">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Otomatis dipilih sesuai usia anak: <b id="modal-kelompok-auto-name">-</b></span>
                    </div>

                    <p class="text-[11px]" style="color: var(--text-muted);">
                        Calon anak akan resmi terdaftar pada kelompok ini dan status akun aktif.
                    </p>
                </div>

                {{-- Catatan Admin --}}
                <div class="space-y-1.5">
                    <label for="modal-catatan-admin" class="block text-xs font-semibold" style="color: var(--text-primary);">
                        Catatan Verifikasi / Alasan Putusan
                    </label>
                    <textarea
                        id="modal-catatan-admin"
                        name="catatan_admin"
                        rows="2"
                        class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-colors"
                        style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);"
                        placeholder="Contoh: Dokumen lengkap. Pembayaran pihak ketiga telah diverifikasi. Anak mulai masuk per tanggal..."
                    ></textarea>
                </div>
            </form>
        </div>
    </div>

    <x-slot name="footer">
        <button
            type="button"
            onclick="closeModal('modal-verifikasi')"
            class="px-4 py-2 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-primary);"
        >
            Batal
        </button>
        <button
            type="submit"
            form="form-verifikasi"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white shadow-xs transition-opacity hover:opacity-90 cursor-pointer"
            style="background-color: var(--primary);"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>Simpan Keputusan Verifikasi</span>
        </button>
    </x-slot>
</x-ui.modal>

{{-- MODAL HAPUS PENDAFTARAN --}}
<x-ui.modal id="modal-delete-pendaftaran" title="Hapus Berkas Pendaftaran" maxWidth="sm">
    <form id="form-delete-pendaftaran" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="space-y-2 text-xs">
            <p style="color: var(--text-secondary);">
                Apakah Anda yakin ingin menghapus berkas pendaftaran ini?
            </p>
            <p class="p-2 rounded-lg bg-red-50 dark:bg-red-950/30 text-[#D64545] border border-red-200 dark:border-red-900/40 text-[11px]">
                Data riwayat pendaftaran ini akan dihapus secara permanen dari sistem.
            </p>
        </div>
    </form>
    <x-slot name="footer">
        <button
            type="button"
            onclick="closeModal('modal-delete-pendaftaran')"
            class="px-4 py-2 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-primary);"
        >
            Batal
        </button>
        <button
            type="submit"
            form="form-delete-pendaftaran"
            class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-xs transition-colors cursor-pointer"
        >
            Hapus Berkas
        </button>
    </x-slot>
</x-ui.modal>
