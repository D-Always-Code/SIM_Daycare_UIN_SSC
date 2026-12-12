{{-- MODAL 1: FORMULIR PENDAFTARAN CALON ANAK BARU --}}
<x-ui.modal id="modal-tambah-pendaftaran" title="Pendaftaran Calon Anak Baru" maxWidth="xl">
    <form id="form-tambah-pendaftaran" action="{{ route('orangtua.pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="_method" id="pendaftaran_method" value="POST">

        {{-- Section 1: Identitas Calon Anak --}}
        <div class="space-y-4">
            <div class="flex items-center gap-2 pb-2 border-b" style="border-color: var(--border-color);">
                <div class="w-6 h-6 rounded-md flex items-center justify-center font-bold text-xs bg-[var(--primary)] text-white">
                    1
                </div>
                <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                    Identitas Calon Anak
                </h4>
            </div>

            <div class="space-y-3.5">
                {{-- Nama Lengkap & Panggilan --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            Nama Lengkap Anak <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            required
                            maxlength="100"
                            placeholder="Contoh: Muhammad Farhan Al-Fatih"
                            value="{{ old('nama_lengkap') }}"
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]/30"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            Nama Panggilan <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_panggilan"
                            required
                            maxlength="50"
                            placeholder="Contoh: Farhan"
                            value="{{ old('nama_panggilan') }}"
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]/30"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </div>
                </div>

                {{-- NIK & Jenis Kelamin --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <select
                            name="jenis_kelamin"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] cursor-pointer"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>👦 Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>👧 Perempuan (P)</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            NIK Anak <span class="text-[11px] font-normal text-slate-400">(Opsional / KIA)</span>
                        </label>
                        <input
                            type="text"
                            name="nik"
                            maxlength="16"
                            placeholder="16 digit angka sesuai KK / KIA"
                            value="{{ old('nik') }}"
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]/30 font-mono"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </div>
                </div>

                {{-- Tempat & Tanggal Lahir --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            Tempat Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="tempat_lahir"
                            required
                            maxlength="100"
                            placeholder="Kota kelahiran, misal: Jakarta"
                            value="{{ old('tempat_lahir') }}"
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] focus:ring-1 focus:ring-[var(--primary)]/30"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                            Tanggal Lahir <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            required
                            max="{{ now()->format('Y-m-d') }}"
                            value="{{ old('tanggal_lahir') }}"
                            class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] cursor-pointer"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </div>
                </div>

                {{-- Riwayat Alergi --}}
                <div class="space-y-1">
                    <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                        Riwayat Alergi & Pantangan Makanan/Obat <span class="text-[11px] font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea
                        name="riwayat_alergi"
                        rows="2"
                        placeholder="Contoh: Alergi susu sapi, telur, kacang, dingin, antibiotik tertentu..."
                        class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] leading-relaxed"
                        style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                    >{{ old('riwayat_alergi') }}</textarea>
                </div>

                {{-- Catatan Medis & Riwayat Penyakit --}}
                <div class="space-y-1">
                    <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                        Catatan Medis & Riwayat Penyakit <span class="text-[11px] font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea
                        name="catatan_medis"
                        rows="2"
                        placeholder="Contoh: Riwayat asma ringan, pernah kejang demam, obat rutin yang perlu diminum..."
                        class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-all focus:border-[var(--primary)] leading-relaxed"
                        style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                    >{{ old('catatan_medis', old('catatan_khusus')) }}</textarea>
                </div>

                {{-- Upload Foto Calon Anak --}}
                <div class="space-y-1">
                    <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                        Pas Foto Calon Anak <span class="text-[11px] font-normal text-slate-400">(Opsional, JPG/PNG maks. 2MB)</span>
                    </label>
                    <input
                        type="file"
                        name="foto"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[var(--primary)] file:text-white hover:file:opacity-90 cursor-pointer"
                    >
                </div>
            </div>
        </div>

        {{-- Section 2: Pilihan Paket Layanan Daycare --}}
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md flex items-center justify-center font-bold text-xs bg-[var(--primary)] text-white">
                        2
                    </div>
                    <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                        Paket Layanan Daycare
                    </h4>
                </div>
                <span class="text-[11px] font-semibold text-emerald-600">Paket Reguler (Full Day)</span>
            </div>

            <input type="hidden" name="paket_layanan" value="Paket Reguler (Full Day Bulanan)">

            <div class="p-4 rounded-xl border bg-emerald-50/50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-800/50 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-bold text-emerald-900 dark:text-emerald-200">
                            Paket Reguler (Full Day Bulanan)
                        </span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">
                            Program Utama Daycare
                        </span>
                    </div>
                    <span class="text-xs font-mono font-bold text-emerald-800 dark:text-emerald-300">
                        07.00 – 16.00 WIB (Senin – Jumat)
                    </span>
                </div>
                <p class="text-xs text-emerald-800/80 dark:text-emerald-300/80 leading-relaxed">
                    Layanan pengasuhan dan stimulasi tumbuh kembang anak terpadu:Jurnal Belajar Harian, Makanan begizi, 2x Snack Buah, Tidur Siang Ruang AC & Dokumentasi Foto Real-time.
                </p>
                <div class="pt-2 border-t border-emerald-200/60 dark:border-emerald-800/40 text-[11px] text-slate-500 dark:text-slate-400">
                    💡 <em>Catatan: Khusus kebutuhan penitipan insidental (harian), silakan hubungi langsung pengelola / Admin Daycare via WhatsApp.</em>
                </div>
            </div>
        </div>

        {{-- Section 3: Unggah Berkas Dokumen --}}
        <div class="space-y-3 pt-2">
            <div class="flex items-center gap-2 pb-2 border-b" style="border-color: var(--border-color);">
                <div class="w-6 h-6 rounded-md flex items-center justify-center font-bold text-xs bg-[var(--primary)] text-white">
                    3
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                        Dokumen Berkas Persyaratan
                    </h4>
                    <p class="text-[11px]" style="color: var(--text-muted);">
                        Unggah berkas kelengkapan administrasi dan bukti pembayaran via pihak ketiga.
                    </p>
                </div>
            </div>

            <div class="space-y-3">
                {{-- Berkas 1: Akta Kelahiran --}}
                <div class="p-3.5 rounded-xl border space-y-2 transition-all hover:border-[var(--primary)]/40" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold flex items-center gap-2" style="color: var(--text-primary);">
                            <span class="w-5 h-5 rounded-md flex items-center justify-center text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">1</span>
                            <span>Akta Kelahiran Calon Anak</span>
                        </label>
                        <span class="text-[10px] text-slate-400 font-medium">PDF/JPG (Maks. 4MB)</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed pl-7">
                        Scan atau foto dokumen Akta Kelahiran resmi ananda yang masih terbaca jelas.
                    </p>
                    <div class="pl-7">
                        <input
                            type="file"
                            name="berkas_akta"
                            accept="application/pdf,image/jpeg,image/png,image/jpg"
                            class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[var(--bg-surface)] file:text-[var(--text-primary)] file:border file:border-[var(--border-color)] hover:file:bg-black/5 cursor-pointer"
                        >
                    </div>
                </div>

                {{-- Berkas 2: Kartu Keluarga (KK) --}}
                <div class="p-3.5 rounded-xl border space-y-2 transition-all hover:border-[var(--primary)]/40" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold flex items-center gap-2" style="color: var(--text-primary);">
                            <span class="w-5 h-5 rounded-md flex items-center justify-center text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">2</span>
                            <span>Kartu Keluarga (KK)</span>
                        </label>
                        <span class="text-[10px] text-slate-400 font-medium">PDF/JPG (Maks. 4MB)</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed pl-7">
                        Scan atau foto dokumen Kartu Keluarga orang tua/wali asli atau legalisir.
                    </p>
                    <div class="pl-7">
                        <input
                            type="file"
                            name="berkas_kk"
                            accept="application/pdf,image/jpeg,image/png,image/jpg"
                            class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[var(--bg-surface)] file:text-[var(--text-primary)] file:border file:border-[var(--border-color)] hover:file:bg-black/5 cursor-pointer"
                        >
                    </div>
                </div>

                {{-- Berkas 3: Bukti Pembayaran (Pihak Ketiga) --}}
                <div class="p-3.5 rounded-xl border space-y-2 transition-all hover:border-[var(--primary)]/40" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold flex items-center gap-2" style="color: var(--text-primary);">
                            <span class="w-5 h-5 rounded-md flex items-center justify-center text-[10px] font-bold bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300">3</span>
                            <span>Bukti Pembayaran (Pihak Ketiga)</span>
                        </label>
                        <span class="text-[10px] text-slate-400 font-medium">PDF/JPG/PNG (Maks. 4MB)</span>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed pl-7">
                        Bukti transaksi/transfer pembayaran pendaftaran via pihak ketiga (bukan langsung ke daycare).
                    </p>
                    <div class="pl-7">
                        <input
                            type="file"
                            name="bukti_pembayaran"
                            accept="application/pdf,image/jpeg,image/png,image/jpg"
                            class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[var(--bg-surface)] file:text-[var(--text-primary)] file:border file:border-[var(--border-color)] hover:file:bg-black/5 cursor-pointer"
                        >
                    </div>
                </div>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button
            type="button"
            onclick="closeModal('modal-tambah-pendaftaran')"
            class="px-4 py-2 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-primary);"
        >
            Batal
        </button>
        <button
            type="submit"
            form="form-tambah-pendaftaran"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white shadow-xs transition-opacity hover:opacity-90 cursor-pointer"
            style="background-color: var(--primary);"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span id="btn-submit-pendaftaran-text">Kirim Pendaftaran</span>
        </button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 2: RINCIAN DETAIL PENDAFTARAN --}}
<x-ui.modal id="modal-detail-pendaftaran" title="Rincian Berkas Pendaftaran" maxWidth="lg">
    <div class="space-y-4">
        {{-- Banner Status Verifikasi --}}
        <div id="detail-status-banner" class="p-3.5 rounded-xl border flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div id="detail-status-icon" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs bg-slate-100 dark:bg-slate-800 text-slate-600 shrink-0">
                    📋
                </div>
                <div class="min-w-0">
                    <div id="detail-nomor" class="text-xs font-bold truncate" style="color: var(--text-primary);">#REG-0000</div>
                    <div id="detail-status-text" class="text-[11px] font-medium" style="color: var(--text-secondary);">Status Pendaftaran</div>
                </div>
            </div>
            <div id="detail-badge-container" class="shrink-0"></div>
        </div>

        {{-- Profil Calon Anak --}}
        <div class="p-4 rounded-xl border space-y-3.5" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            <div class="flex items-center gap-3">
                <div id="detail-foto-placeholder" class="w-11 h-11 rounded-full text-white font-bold flex items-center justify-center text-sm border shrink-0" style="background-color: var(--primary);">
                    AN
                </div>
                <img id="detail-foto-img" src="" alt="Foto Anak" class="w-11 h-11 rounded-full object-cover border hidden shrink-0" style="border-color: var(--border-color);">
                <div class="min-w-0">
                    <h3 id="detail-nama-lengkap" class="text-sm font-bold truncate" style="color: var(--text-primary);">-</h3>
                    <p class="text-xs" style="color: var(--text-secondary);">Panggilan: <span id="detail-nama-panggilan" class="font-semibold" style="color: var(--text-primary);">-</span></p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t text-xs" style="border-color: var(--border-color);">
                <div>
                    <span class="block text-[10px] uppercase font-semibold text-slate-400">Jenis Kelamin</span>
                    <span id="detail-jenis-kelamin" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-semibold text-slate-400">Usia Saat Ini</span>
                    <span id="detail-usia" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-semibold text-slate-400">Tempat, Tgl Lahir</span>
                    <span id="detail-ttl" class="font-semibold" style="color: var(--text-primary);">-</span>
                </div>
                <div>
                    <span class="block text-[10px] uppercase font-semibold text-slate-400">NIK Anak</span>
                    <span id="detail-nik" class="font-mono font-semibold" style="color: var(--text-primary);">-</span>
                </div>
            </div>

            <div class="pt-3 border-t text-xs space-y-2" style="border-color: var(--border-color);">
                <div>
                    <div id="detail-alergi-status" class="block text-[10px] uppercase font-semibold text-amber-600 dark:text-amber-400 mb-1">
                        ⚠️ Riwayat Alergi & Pantangan
                    </div>
                    <div id="detail-riwayat-alergi-box" class="p-2.5 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p id="detail-riwayat-alergi" class="leading-relaxed" style="color: var(--text-secondary);">
                            -
                        </p>
                    </div>
                </div>
                <div>
                    <div id="detail-medis-status" class="block text-[10px] uppercase font-semibold text-rose-600 dark:text-rose-400 mb-1">
                        🏥 Catatan Medis & Riwayat Penyakit
                    </div>
                    <div id="detail-catatan-medis-box" class="p-2.5 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p id="detail-catatan-medis" class="leading-relaxed" style="color: var(--text-secondary);">
                            -
                        </p>
                    </div>
                </div>
            </div>

            {{-- Dokumen Persyaratan --}}
            <div class="pt-3 border-t text-xs space-y-2" style="border-color: var(--border-color);">
                <span class="block text-[10px] uppercase font-semibold text-slate-400">Dokumen Berkas Terlampir</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Akta Kelahiran</span>
                        <div id="detail-berkas-akta">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Kartu Keluarga</span>
                        <div id="detail-berkas-kk">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                    <div class="p-2.5 rounded-lg border flex flex-col justify-between gap-1.5" style="border-color: var(--border-color); background-color: var(--bg-app);">
                        <span class="text-[11px] font-semibold" style="color: var(--text-secondary);">Bukti Bayar (Pihak 3)</span>
                        <div id="detail-bukti-pembayaran">
                            <span class="text-[11px] text-slate-400 italic">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Layanan & Verifikasi --}}
        <div class="p-4 rounded-xl border space-y-2.5 text-xs" style="border-color: var(--border-color); background-color: var(--bg-surface);">
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Paket Layanan</span>
                <span id="detail-paket" class="font-bold text-[var(--primary)]">-</span>
            </div>
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Tanggal Pengajuan</span>
                <span id="detail-tgl-daftar" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Kelompok Ditetapkan</span>
                <span id="detail-kelompok" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex items-center justify-between pb-2 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Petugas Verifikasi</span>
                <span id="detail-verifikator" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="pt-1">
                <span class="block text-[10px] uppercase font-semibold text-slate-400">Catatan Admin</span>
                <p id="detail-catatan-admin" class="mt-1 border p-2.5 rounded-lg text-xs leading-relaxed" style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                    -
                </p>
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <button
            type="button"
            onclick="closeModal('modal-detail-pendaftaran')"
            class="px-4 py-2 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer"
            style="border-color: var(--border-color); color: var(--text-primary);"
        >
            Tutup
        </button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 3: KONFIRMASI BATALKAN PENDAFTARAN --}}
<x-ui.modal id="modal-batal-pendaftaran" title="Konfirmasi Batalkan Pendaftaran" maxWidth="sm">
    <div class="space-y-3 text-center sm:text-left">
        <p class="text-xs" style="color: var(--text-secondary);">
            Apakah Anda yakin ingin membatalkan pengajuan pendaftaran untuk calon ananda:
        </p>
        <div class="p-3 rounded-lg border text-xs font-bold text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-950/30 border-rose-200 dark:border-rose-900/50" id="batal-nama-anak">
            Nama Calon Anak
        </div>
        <p class="text-[11px] leading-relaxed" style="color: var(--text-muted);">
            Berkas pendaftaran yang belum diproses admin akan dihapus dari antrean sistem. Tindakan ini tidak dapat dibatalkan.
        </p>
    </div>

    <x-slot name="footer">
        <form id="form-batal-pendaftaran" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    onclick="closeModal('modal-batal-pendaftaran')"
                    class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                    style="border-color: var(--border-color); color: var(--text-primary);"
                >
                    Kembali
                </button>
                <button
                    type="submit"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors"
                >
                    Ya, Batalkan Pendaftaran
                </button>
            </div>
        </form>
    </x-slot>
</x-ui.modal>
