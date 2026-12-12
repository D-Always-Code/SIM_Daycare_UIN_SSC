{{-- MODAL TAMBAH PENJEMPUT RESMI --}}
<x-ui.modal id="modal-tambah-penjemput" title="Tambah Penjemput Resmi Ananda" maxWidth="md">
    <form id="form-tambah-penjemput" method="POST" action="{{ route('orangtua.penjemput.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Pilih Anak --}}
        <div class="space-y-1.5">
            <label for="input_tambah_anak_id" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pilih Ananda <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select name="anak_id" id="input_tambah_anak_id" required
                    class="w-full h-10 px-3 pr-8 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    @foreach($anaks as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->kelompok?->nama_kelompok ?? 'Kelompok' }})</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <x-ui.input
            label="Nama Lengkap (Sesuai KTP)"
            name="nama_penjemput"
            placeholder="Contoh: Budi Susanto, Siti Rahayu"
            required
        />

        {{-- Hubungan Keluarga --}}
        <div class="space-y-1.5">
            <label for="input_tambah_hubungan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Hubungan dengan Anak <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select name="hubungan" id="input_tambah_hubungan" required
                    class="w-full h-10 px-3 pr-8 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="">-- Pilih Hubungan Keluarga / Kerabat --</option>
                    <option value="Ayah Kandung">Ayah Kandung</option>
                    <option value="Ibu Kandung">Ibu Kandung</option>
                    <option value="Kakek">Kakek</option>
                    <option value="Nenek">Nenek</option>
                    <option value="Paman / Om">Paman / Om</option>
                    <option value="Bibi / Tante">Bibi / Tante</option>
                    <option value="Supir Keluarga">Supir Keluarga</option>
                    <option value="Pengasuh Pribadi">Pengasuh Pribadi</option>
                    <option value="Kerabat Resmi">Kerabat Resmi</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <x-ui.input
            label="Nomor WhatsApp / HP Aktif"
            name="no_telepon"
            type="tel"
            placeholder="Contoh: 081234567890"
            required
        />

        {{-- Foto Wajah Penjemput Wajib --}}
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Foto Wajah Penjemput <span class="text-red-500">*</span>
            </label>
            <input
                type="file"
                name="foto"
                accept="image/*"
                required
                class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:opacity-90 cursor-pointer"
            />
            <p class="text-[11px]" style="color: var(--text-muted);">
                Wajib unggah foto wajah jelas agar pengasuh dapat mencocokkan wajah &amp; nama KTP fisik saat penjemputan.
            </p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-tambah-penjemput')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-tambah-penjemput" class="!bg-emerald-600 hover:!bg-emerald-700">
            Simpan Penjemput
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT PENJEMPUT RESMI --}}
<x-ui.modal id="modal-edit-penjemput" title="Edit Data Penjemput Resmi" maxWidth="md">
    <form id="form-edit-penjemput" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <x-ui.input
            label="Nama Lengkap (Sesuai KTP)"
            name="nama_penjemput"
            id="edit_nama_penjemput"
            required
        />

        <div class="space-y-1.5">
            <label for="edit_hubungan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Hubungan dengan Anak <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <select name="hubungan" id="edit_hubungan" required
                    class="w-full h-10 px-3 pr-8 text-xs font-semibold rounded-lg border outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="Ayah Kandung">Ayah Kandung</option>
                    <option value="Ibu Kandung">Ibu Kandung</option>
                    <option value="Kakek">Kakek</option>
                    <option value="Nenek">Nenek</option>
                    <option value="Paman / Om">Paman / Om</option>
                    <option value="Bibi / Tante">Bibi / Tante</option>
                    <option value="Supir Keluarga">Supir Keluarga</option>
                    <option value="Pengasuh Pribadi">Pengasuh Pribadi</option>
                    <option value="Kerabat Resmi">Kerabat Resmi</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <x-ui.input
            label="Nomor WhatsApp / HP Aktif"
            name="no_telepon"
            id="edit_no_telepon"
            type="tel"
            required
        />

        <div class="space-y-1.5">
            <label for="edit_status_aktif" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Otoritas Penjemputan <span class="text-red-500">*</span>
            </label>
            <select name="status_aktif" id="edit_status_aktif" required
                class="w-full h-10 px-3 text-xs font-semibold rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                <option value="1">🟢 Aktif (Diizinkan Menjemput)</option>
                <option value="0">⚪ Nonaktif (Tidak Diizinkan Sementara)</option>
            </select>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Ganti Foto Penjemput (Opsional)
            </label>
            <input
                type="file"
                name="foto"
                accept="image/*"
                class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:opacity-90 cursor-pointer"
            />
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-penjemput')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-penjemput" class="!bg-amber-600 hover:!bg-amber-700">
            Simpan Perubahan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL BIODATA LENGKAP ANAK --}}
<x-ui.modal id="modal-biodata-anak" title="Biodata Lengkap Ananda" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-3.5 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Ananda:</span>
                <span id="bio_modal_nama" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <x-ui.badge variant="primary" id="bio_modal_kelompok">-</x-ui.badge>
        </div>

        <div class="p-3.5 rounded-xl border space-y-2 text-xs" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <div class="flex justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-muted);">Nama Panggilan:</span>
                <span id="bio_modal_panggilan" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-muted);">Nomor Induk Kependudukan (NIK):</span>
                <span id="bio_modal_nik" class="font-mono font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-muted);">Usia Saat Ini:</span>
                <span id="bio_modal_usia" class="font-bold text-[var(--primary)]">-</span>
            </div>
            <div class="flex justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-muted);">Jenis Kelamin:</span>
                <span id="bio_modal_gender" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex justify-between pb-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-muted);">Tempat Lahir:</span>
                <span id="bio_modal_tempat_lahir" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
            <div class="flex justify-between">
                <span style="color: var(--text-muted);">Tanggal Lahir:</span>
                <span id="bio_modal_tanggal_lahir" class="font-semibold" style="color: var(--text-primary);">-</span>
            </div>
        </div>

        <div class="p-3 rounded-xl border space-y-1 text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block text-amber-600 dark:text-amber-400">⚠️ Riwayat Alergi:</span>
            <p id="bio_modal_alergi" class="leading-relaxed whitespace-pre-line" style="color: var(--text-secondary);">-</p>
        </div>

        <div class="p-3 rounded-xl border space-y-1 text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block text-rose-600 dark:text-rose-400">🏥 Catatan Medis & Penyakit:</span>
            <p id="bio_modal_medis" class="leading-relaxed whitespace-pre-line" style="color: var(--text-secondary);">-</p>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-biodata-anak')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
