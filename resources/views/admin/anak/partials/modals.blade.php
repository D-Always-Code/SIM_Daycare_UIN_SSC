{{-- MODAL TAMBAH ANAK --}}
<x-ui.modal id="modal-create-anak" title="Tambah Data Anak Baru" maxWidth="lg">
    <form id="form-create-anak" class="space-y-4" method="POST" action="{{ route('admin.anak.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Nama Lengkap Anak"
                name="nama_lengkap"
                placeholder="Contoh: Muhammad Rayyan"
                required
            />
            <x-ui.input
                label="Nama Panggilan"
                name="nama_panggilan"
                placeholder="Contoh: Rayyan"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="NIK Anak (Opsional)"
                name="nik"
                placeholder="16 digit NIK..."
                maxlength="20"
            />
            <x-ui.select
                label="Jenis Kelamin"
                name="jenis_kelamin"
                :options="['L' => 'Laki-laki (L)', 'P' => 'Perempuan (P)']"
                required
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Tanggal Lahir"
                name="tanggal_lahir"
                type="date"
                required
            />
            <x-ui.select
                label="Kelompok Usia"
                name="kelompok_id"
                required
            >
                @foreach($kelompoks as $kelompok)
                    <option value="{{ $kelompok->id }}">
                        {{ $kelompok->nama_kelompok }} ({{ $kelompok->rentang_usia }})
                    </option>
                @endforeach
            </x-ui.select>
        </div>

        {{-- Hubungan Orang Tua --}}
        <div class="p-3.5 rounded-lg border space-y-3" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold" style="color: var(--text-primary);">Data Orang Tua / Wali</span>
                <span class="text-[11px]" style="color: var(--text-secondary);">Pilih yang ada atau daftarkan baru</span>
            </div>

            <x-ui.select
                label="Pilih Orang Tua Terdaftar"
                name="user_id"
                placeholder="-- Pilih akun orang tua --"
            >
                @foreach($orangtuas as $ortu)
                    <option value="{{ $ortu->id }}">{{ $ortu->name }} ({{ $ortu->no_hp ?? $ortu->email }})</option>
                @endforeach
            </x-ui.select>

            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t" style="border-color: var(--border-color);"></div>
                <span class="flex-shrink mx-3 text-[10px] uppercase font-bold" style="color: var(--text-muted);">Atau Masukkan Orang Tua Baru</span>
                <div class="flex-grow border-t" style="border-color: var(--border-color);"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <x-ui.input
                    label="Nama Lengkap Orang Tua"
                    name="nama_orangtua"
                    placeholder="Nama Ayah/Ibu..."
                />
                <x-ui.input
                    label="No. WhatsApp / HP"
                    name="no_hp_orangtua"
                    placeholder="08xxxxxxxxxx"
                />
            </div>
        </div>

        <x-ui.input
            label="Riwayat Alergi (Makanan, Minuman, Obat, dll.)"
            name="riwayat_alergi"
            placeholder="Contoh: Alergi udang, telur, antibiotik tertentu..."
        />

        <x-ui.input
            label="Catatan Medis / Penyakit (Asma, Riwayat Kejang, dll.)"
            name="catatan_medis"
            placeholder="Contoh: Asma jika cuaca dingin, riwayat demam tinggi..."
        />

        <div>
            <label class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                Foto Anak <span class="font-normal text-[11px]" style="color: var(--text-muted);">(Opsional, JPG/PNG/WEBP maks 2 MB)</span>
            </label>
            <input type="file"
                   name="foto"
                   accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:cursor-pointer"
                   style="color: var(--text-secondary);">
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-anak')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-anak">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Data Anak
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT ANAK --}}
<x-ui.modal id="modal-edit-anak" title="Edit Data Anak" maxWidth="lg">
    <form id="form-edit-anak" class="space-y-4" method="POST" action="" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Nama Lengkap Anak"
                id="edit_nama_lengkap"
                name="nama_lengkap"
                required
            />
            <x-ui.input
                label="Nama Panggilan"
                id="edit_nama_panggilan"
                name="nama_panggilan"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="NIK Anak"
                id="edit_nik"
                name="nik"
                maxlength="20"
            />
            <x-ui.select
                label="Jenis Kelamin"
                id="edit_jenis_kelamin"
                name="jenis_kelamin"
                :options="['L' => 'Laki-laki (L)', 'P' => 'Perempuan (P)']"
                required
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Tanggal Lahir"
                id="edit_tanggal_lahir"
                name="tanggal_lahir"
                type="date"
                required
            />
            <x-ui.select
                label="Kelompok Usia"
                id="edit_kelompok_id"
                name="kelompok_id"
                required
            >
                @foreach($kelompoks as $kelompok)
                    <option value="{{ $kelompok->id }}">
                        {{ $kelompok->nama_kelompok }} ({{ $kelompok->rentang_usia }})
                    </option>
                @endforeach
            </x-ui.select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.select
                label="Orang Tua / Wali"
                id="edit_user_id"
                name="user_id"
                required
            >
                @foreach($orangtuas as $ortu)
                    <option value="{{ $ortu->id }}">{{ $ortu->name }} ({{ $ortu->no_hp ?? $ortu->email }})</option>
                @endforeach
            </x-ui.select>

            <x-ui.select
                label="Status Keaktifan"
                id="edit_status_aktif"
                name="status_aktif"
                :options="['1' => 'Aktif', '0' => 'Non-Aktif / Lulus']"
                required
            />
        </div>

        <x-ui.input
            label="Riwayat Alergi (Makanan, Obat, dll.)"
            id="edit_riwayat_alergi"
            name="riwayat_alergi"
        />

        <x-ui.input
            label="Catatan Medis (Asma, Riwayat Penyakit, dll.)"
            id="edit_catatan_medis"
            name="catatan_medis"
        />

        <div>
            <label class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                Ganti Foto Anak <span class="font-normal text-[11px]" style="color: var(--text-muted);">(Opsional, biarkan kosong jika tidak diganti)</span>
            </label>
            <input type="file"
                   name="foto"
                   accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:cursor-pointer"
                   style="color: var(--text-secondary);">
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-anak')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-anak">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Perbarui Data
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL DETAIL ANAK --}}
<x-ui.modal id="modal-detail-anak" title="Profil Lengkap Anak" maxWidth="md">
    <div id="detail-anak-content" class="space-y-4">
        <div class="text-center py-4 text-xs" style="color: var(--text-muted);">
            Memuat data anak...
        </div>
    </div>
    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-anak')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL KONFIRMASI HAPUS --}}
<x-ui.modal id="modal-delete-anak" title="Konfirmasi Hapus Data Anak" maxWidth="sm">
    <form id="form-delete-anak" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="space-y-2">
            <p class="text-xs leading-relaxed" style="color: var(--text-secondary);">
                Apakah Anda yakin ingin menghapus data anak <strong id="delete-anak-nama" class="font-bold text-red-600"></strong> dari sistem?
            </p>
            <p class="text-[11px] p-2.5 rounded-lg bg-red-50 dark:bg-red-950/30 text-[#D64545] border border-red-200 dark:border-red-900/40">
                Tindakan ini akan menghapus seluruh data kehadiran dan log aktivitas anak ini.
            </p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-delete-anak')">
            Batal
        </x-ui.button>
        <x-ui.button variant="danger" size="sm" type="submit" form="form-delete-anak">
            Hapus Data
        </x-ui.button>
    </x-slot>
</x-ui.modal>
