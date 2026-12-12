{{-- MODAL TAMBAH PENJEMPUT --}}
<x-ui.modal id="modal-create-penjemput" title="Tambah Penjemput Resmi Baru" maxWidth="md">
    <form id="form-create-penjemput" method="POST" action="{{ route('admin.penjemputan.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <x-ui.select
            label="Anak Yang Berhak Dijemput"
            id="create_anak_id"
            name="anak_id"
            required
        >
            <option value="">-- Pilih Anak --</option>
            @foreach($allAnaksForSelect as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->kelompok->nama_kelompok ?? '-' }})</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Nama Lengkap (Sesuai KTP)"
            name="nama_penjemput"
            placeholder="Contoh: Hendra Gunawan / Nenek Maryam"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.select
                label="Hubungan Keluarga"
                name="hubungan"
                required
            >
                <option value="Ayah Kandung">Ayah Kandung</option>
                <option value="Ibu Kandung">Ibu Kandung</option>
                <option value="Orang Tua / Wali">Orang Tua / Wali</option>
                <option value="Kakek / Nenek">Kakek / Nenek</option>
                <option value="Paman / Tante">Paman / Tante</option>
                <option value="Supir Keluarga">Supir Keluarga</option>
                <option value="Wali Resmi Lainnya">Wali Resmi Lainnya</option>
            </x-ui.select>

            <x-ui.input
                label="No. Telepon / WhatsApp"
                name="no_telepon"
                placeholder="08xxxxxxxxxx"
                required
            />
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Foto Wajah Penjemput (Untuk Pencocokan Pengasuh)
            </label>
            <input
                type="file"
                name="foto"
                accept="image/*"
                class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[var(--primary)] file:text-white hover:file:opacity-90 cursor-pointer"
            />
            <p class="text-[11px]" style="color: var(--text-muted);">
                Unggah foto wajah jelas penjemput untuk dicocokkan dengan KTP fisik oleh pengasuh.
            </p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-penjemput')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-penjemput">
            Simpan Penjemput
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT PENJEMPUT --}}
<x-ui.modal id="modal-edit-penjemput" title="Edit Data Penjemput Resmi" maxWidth="md">
    <form id="form-edit-penjemput" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <x-ui.input
            label="Nama Lengkap (Sesuai KTP)"
            id="edit_nama_penjemput"
            name="nama_penjemput"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Hubungan Keluarga"
                id="edit_hubungan"
                name="hubungan"
                required
            />
            <x-ui.input
                label="No. Telepon / WhatsApp"
                id="edit_no_telepon"
                name="no_telepon"
                required
            />
        </div>

        <x-ui.select
            label="Status Otorisasi Penjemputan"
            id="edit_status_aktif_penjemput"
            name="status_aktif"
            required
        >
            <option value="1">Aktif / Berhak Menjemput</option>
            <option value="0">Non-Aktif / Dicabut Izinnya</option>
        </x-ui.select>

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Ganti Foto Wajah Penjemput (Opsional)
            </label>
            <input
                type="file"
                name="foto"
                accept="image/*"
                class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[var(--primary)] file:text-white hover:file:opacity-90 cursor-pointer"
            />
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-penjemput')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-penjemput">
            Perbarui Data
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL HAPUS PENJEMPUT --}}
<x-ui.modal id="modal-delete-penjemput" title="Hapus Penjemput Resmi" maxWidth="sm">
    <form id="form-delete-penjemput" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="space-y-2 text-xs">
            <p style="color: var(--text-secondary);">
                Apakah Anda yakin ingin menghapus data penjemput <strong id="delete_penjemput_nama" class="font-bold text-red-600"></strong>?
            </p>
        </div>
    </form>
    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-delete-penjemput')">
            Batal
        </x-ui.button>
        <x-ui.button variant="danger" size="sm" type="submit" form="form-delete-penjemput">
            Hapus Penjemput
        </x-ui.button>
    </x-slot>
</x-ui.modal>

<x-ui.photo-lightbox />
