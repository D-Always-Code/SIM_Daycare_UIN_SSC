{{-- MODAL 1: SIAPKAN ANTREAN / CATAT PENJEMPUTAN ANAK --}}
<x-ui.modal id="modal-catat-penjemputan" title="Catat / Siapkan Penjemputan Anak" maxWidth="md">
    <form id="form-catat-penjemputan" method="POST" action="{{ route('pengasuh.penjemputan.catat') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        {{-- Info Anak Terpilih (Ditampilkan jika dibuka langsung dari Card Anak) --}}
        <div id="modal_catat_anak_banner" class="p-3 rounded-xl border flex items-center justify-between gap-3 hidden"
             style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-full bg-[var(--primary)]/10 text-[var(--primary)] flex items-center justify-center font-bold text-sm shrink-0 border border-[var(--primary)]/20" id="modal_catat_display_initial">
                    A
                </div>
                <div class="min-w-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Anak Binaan:</span>
                    <h4 id="modal_catat_display_nama" class="font-bold text-sm truncate" style="color: var(--text-primary);">-</h4>
                    <p id="modal_catat_display_sub" class="text-xs truncate mt-0.5" style="color: var(--text-secondary);">-</p>
                </div>
            </div>
            <button type="button" onclick="resetAnakSelectionInModal()" class="text-xs font-semibold text-[var(--primary)] hover:underline shrink-0">
                Pilih Lain
            </button>
        </div>

        {{-- Dropdown Pilih Anak Binaan (Ditampilkan jika dibuka dari tombol header atas) --}}
        <div id="wrapper_select_anak" class="space-y-1.5">
            <x-ui.select label="Pilih Anak Binaan" name="anak_id" id="modal_select_anak_penjemputan" onchange="handlePilihAnak(this.value)" required>
                <option value="">-- Pilih Anak Binaan --</option>
                @foreach($allAnaks as $a)
                    <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->usia }})</option>
                @endforeach
            </x-ui.select>
        </div>

        {{-- PILIH STATUS ALUR PENJEMPUTAN (DEFAULT: MENUNGGU DIJEMPUT) --}}
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Alur Penjemputan <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-2.5">
                <label id="card_opt_menunggu" class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-amber-500 bg-amber-50/80 dark:bg-amber-950/30">
                    <input type="radio" name="status_penjemputan" value="menunggu" class="sr-only" checked onchange="toggleJamPulangInput(this.value)">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-amber-800 dark:text-amber-300">Menunggu Dijemput</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 leading-tight">Wali OTW / ruang tunggu</span>
                </label>

                <label id="card_opt_sudah_dijemput" class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center border-slate-200 dark:border-slate-800 hover:border-indigo-400">
                    <input type="radio" name="status_penjemputan" value="sudah_dijemput" class="sr-only" onchange="toggleJamPulangInput(this.value)">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Serah Terima Langsung</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 leading-tight">Wali tiba & anak pulang</span>
                </label>
            </div>
        </div>

        {{-- Pilih Siapa Yang Menjemput --}}
        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Pihak Penjemput Terotorisasi <span class="text-red-500">*</span>
                </label>
                <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Terverifikasi
                </span>
            </div>
            <select
                id="modal_select_penjemput_resmi"
                name="dijemput_oleh"
                required
                class="w-full h-9 px-3 text-xs rounded-lg border outline-none cursor-pointer transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                onchange="handleSelectPenjemputChange(this.value)"
            >
                <option value="">-- Pilih Penjemput Terdaftar --</option>
            </select>
        </div>

        {{-- Opsi Input Manual jika Wali Darurat / Khusus Lainnya --}}
        <div id="wrapper_penjemput_manual" class="space-y-1.5 hidden p-3 rounded-xl border border-amber-300 dark:border-amber-900/60 bg-amber-50/50 dark:bg-amber-950/20">
            <label class="block text-xs font-bold text-amber-900 dark:text-amber-300">
                Nama & Hubungan Penjemput Khusus <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="modal_input_penjemput_manual"
                placeholder="Contoh: Bibi Rina (Sudah izin tertulis via WA Ortu)"
                class="w-full h-9 px-3 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
            <p class="text-[11px] text-amber-700 dark:text-amber-400">
                *Harap pastikan konfirmasi/izin dari orang tua sudah diterima pengasuh.
            </p>
        </div>

        {{-- Waktu Pulang (Hanya wajib jika status 'sudah_dijemput') --}}
        <div id="wrapper_jam_pulang" class="hidden space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Waktu Serah Terima Pulang <span class="text-red-500">*</span>
            </label>
            <input
                type="time"
                id="input_jam_pulang"
                name="jam_pulang"
                min="07:00"
                max="18:00"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                disabled
                class="w-full h-9 px-3 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
        </div>

        {{-- Catatan Serah Terima --}}
        <div class="space-y-1.5">
            <label for="modal_catatan_penjemputan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Penjemputan / Kondisi Anak <span class="text-[11px] font-normal" style="color: var(--text-muted);">(Opsional)</span>
            </label>
            <textarea
                id="modal_catatan_penjemputan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Tuliskan catatan kondisi anak atau barang bawaan (opsional)..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-catat-penjemputan')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-catat-penjemputan">
            Simpan Data Penjemputan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 2: KONFIRMASI UBAH MENJADI 'SUDAH DIJEMPUT' --}}
<x-ui.modal id="modal-konfirmasi-kepulangan" title="Konfirmasi Serah Terima Kepulangan" maxWidth="sm">
    <form id="form-konfirmasi-kepulangan" method="POST" action="" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        {{-- Child Info Banner --}}
        <div class="p-3 rounded-xl border flex items-center gap-3 bg-emerald-50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/50">
            <div class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-400 block">Serah Terima Kepulangan:</span>
                <h4 id="konfirmasi_display_nama_anak" class="font-bold text-sm text-emerald-950 dark:text-emerald-200 truncate">-</h4>
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pihak Penjemput Resmi <span class="text-red-500">*</span>
            </label>
            <select
                id="konfirmasi_select_penjemput"
                name="dijemput_oleh"
                required
                class="w-full h-9 px-3 text-xs rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                onchange="handleKonfirmasiPenjemputChange(this.value)"
            >
                <option value="">-- Pilih Penjemput --</option>
            </select>
        </div>

        {{-- Preview Foto Wajah & Pengingat Pencocokan KTP Fisik --}}
        <div id="konfirmasi_preview_penjemput" class="hidden p-2.5 rounded-xl border items-center gap-3" style="background-color: var(--bg-app); border-color: var(--border-color);"></div>

        {{-- Opsi Input Manual jika Penjemput Khusus --}}
        <div id="wrapper_konfirmasi_manual" class="space-y-1.5 hidden p-2.5 rounded-lg border border-amber-300 dark:border-amber-900/60 bg-amber-50/50 dark:bg-amber-950/20">
            <label class="block text-xs font-bold text-amber-900 dark:text-amber-300">
                Tulis Nama Penjemput Khusus:
            </label>
            <input
                type="text"
                id="konfirmasi_input_manual"
                placeholder="Contoh: Paman Danu (Izin Ortu)"
                class="w-full h-8.5 px-3 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Waktu Serah Terima (Jam Pulang) <span class="text-red-500">*</span>
            </label>
            <input
                type="time"
                name="jam_pulang"
                id="konfirmasi_jam_pulang"
                min="07:00"
                max="18:00"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
                class="w-full h-9 px-3 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            />
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="konfirmasi_catatan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Catatan Serah Terima Kepulangan <span class="text-[11px] font-normal" style="color: var(--text-muted);">(Opsional)</span>
                </label>
                <span class="text-[10px]" style="color: var(--text-muted);">Dapat diedit langsung</span>
            </div>
            <textarea
                id="konfirmasi_catatan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Tuliskan catatan kondisi atau barang bawaan (opsional)..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-konfirmasi-kepulangan')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-konfirmasi-kepulangan" class="!bg-emerald-600 hover:!bg-emerald-700">
            Konfirmasi Serah Terima
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 3: DETAIL PENJEMPUT SAH ANAK --}}
<x-ui.modal id="modal-detail-penjemput-sah" title="Daftar Penjemput Resmi Terotorisasi" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-2.5 rounded-xl border flex items-center gap-2.5" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="w-8 h-8 rounded-full bg-[var(--primary)]/10 text-[var(--primary)] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Anak Binaan:</span>
                <span id="detail_nama_anak_display" class="text-xs font-bold block truncate" style="color: var(--text-primary);">-</span>
            </div>
        </div>

        <div id="detail_penjemput_list_container" class="space-y-2 max-h-80 overflow-y-auto pr-1">
            {{-- Injected via JS --}}
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-penjemput-sah')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 4: BACA CATATAN SERAH TERIMA LENGKAP --}}
<x-ui.modal id="modal-baca-catatan" title="Catatan Serah Terima Kepulangan" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-2.5 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Anak Binaan:</span>
            <span id="catatan_nama_anak_display" class="text-xs font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
        </div>

        <div class="p-3.5 rounded-xl border leading-relaxed text-xs whitespace-pre-line"
             style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
             id="catatan_full_text_display">
            -
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-baca-catatan')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

<x-ui.photo-lightbox />
