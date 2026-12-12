{{-- MODAL TAMBAH JADWAL PEMBELAJARAN --}}
<x-ui.modal id="modal-create-jadwal" title="Tambah Kegiatan Pembelajaran" maxWidth="md">
    <form id="form-create-jadwal" method="POST" action="{{ route('admin.pembelajaran.jadwal.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Hari" name="hari" id="create_jadwal_hari" required>
                @foreach($daftarHari as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input label="Waktu" name="waktu" type="time" min="10:00" value="10:00" required />
        </div>

        <x-ui.select label="Topik Pembelajaran (Opsional)" name="topik_pembelajaran_id" id="create_jadwal_topik">
            <option value="">-- Ikuti Topik Aktif ({{ $topikAktif ? $topikAktif->nama_topik : 'Belum ada' }}) --</option>
            @foreach($allTopik as $t)
                <option value="{{ $t->id }}" {{ $topikAktif && $topikAktif->id === $t->id ? 'selected' : '' }}>
                    Smt {{ $t->semester }} (#{{ $t->urutan }}) — {{ $t->nama_topik }}
                </option>
            @endforeach
        </x-ui.select>

        <x-ui.select label="Kelompok Sasaran" name="kelompok_id">
            <option value="">✓ Semua Kelompok</option>
            @foreach($kelompoks as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelompok }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Nama Kegiatan Pembelajaran"
            name="nama_kegiatan"
            placeholder="Contoh: Melukis dengan Jari & Mengenal Warna"
            required
        />

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">Deskripsi Singkat (Opsional)</label>
            <textarea
                name="deskripsi"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Catatan singkat tujuan atau alat bermain..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-jadwal')">Batal</x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-jadwal">Simpan Kegiatan</x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT JADWAL PEMBELAJARAN --}}
<x-ui.modal id="modal-edit-jadwal" title="Edit Kegiatan Pembelajaran" maxWidth="md">
    <form id="form-edit-jadwal" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Hari" name="hari" id="edit_jadwal_hari" required>
                @foreach($daftarHari as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input label="Waktu" name="waktu" id="edit_jadwal_waktu" type="time" min="10:00" required />
        </div>

        <x-ui.select label="Topik Pembelajaran (Opsional)" name="topik_pembelajaran_id" id="edit_jadwal_topik">
            <option value="">-- Ikuti Topik Aktif --</option>
            @foreach($allTopik as $t)
                <option value="{{ $t->id }}">Smt {{ $t->semester }} (#{{ $t->urutan }}) — {{ $t->nama_topik }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.select label="Kelompok Sasaran" name="kelompok_id" id="edit_jadwal_kelompok">
            <option value="">✓ Semua Kelompok</option>
            @foreach($kelompoks as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelompok }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.input label="Nama Kegiatan Pembelajaran" name="nama_kegiatan" id="edit_jadwal_kegiatan" required />

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">Deskripsi Singkat (Opsional)</label>
            <textarea
                id="edit_jadwal_deskripsi"
                name="deskripsi"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-jadwal')">Batal</x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-jadwal">Simpan Perubahan</x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL TAMBAH TOPIK SEMESTER --}}
<x-ui.modal id="modal-create-topik" title="Tambah Topik Pembelajaran" maxWidth="md">
    <form id="form-create-topik" method="POST" action="{{ route('admin.pembelajaran.topik.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Semester" name="semester" id="create_topik_semester" required>
                <option value="1">Semester 1 (6 Topik)</option>
                <option value="2">Semester 2 (7 Topik)</option>
            </x-ui.select>

            <x-ui.input label="Urutan Topik" name="urutan" id="create_topik_urutan" type="number" min="1" max="10" value="1" required />
        </div>

        <x-ui.input label="Nama Topik / Tema" name="nama_topik" placeholder="Contoh: Diri Sendiri / Binatang / Tanaman" required />

        <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer" style="color: var(--text-primary);">
            <input type="checkbox" name="is_aktif" value="1" class="rounded text-[var(--primary)]">
            <span>Langsung jadikan Topik Aktif sekarang</span>
        </label>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-topik')">Batal</x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-topik">Simpan Topik</x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT TOPIK SEMESTER --}}
<x-ui.modal id="modal-edit-topik" title="Edit Topik Pembelajaran" maxWidth="md">
    <form id="form-edit-topik" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Semester" name="semester" id="edit_topik_semester" required>
                <option value="1">Semester 1 (6 Topik)</option>
                <option value="2">Semester 2 (7 Topik)</option>
            </x-ui.select>

            <x-ui.input label="Urutan Topik" name="urutan" id="edit_topik_urutan" type="number" min="1" max="10" required />
        </div>

        <x-ui.input label="Nama Topik / Tema" name="nama_topik" id="edit_topik_nama" required />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-topik')">Batal</x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-topik">Simpan Perubahan</x-ui.button>
    </x-slot>
</x-ui.modal>
