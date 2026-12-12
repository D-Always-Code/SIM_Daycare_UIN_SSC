{{-- MODAL TAMBAH MENU MAKAN --}}
<x-ui.modal id="modal-create-menu" title="Tambah Menu Makan" maxWidth="md">
    <form id="form-create-menu" method="POST" action="{{ route('admin.menu-makan.store') }}" class="space-y-4">
        @csrf
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.select label="Pilihan Minggu" name="minggu_ke" id="create_menu_minggu" required>
                @foreach($daftarMinggu as $keyMinggu => $labelMinggu)
                    <option value="{{ $keyMinggu }}" {{ $activeMinggu == $keyMinggu ? 'selected' : '' }}>
                        {{ $labelMinggu }}
                    </option>
                @endforeach
            </x-ui.select>

            <x-ui.select label="Hari Sajian" name="hari" id="create_menu_hari" required>
                @foreach($daftarHari as $keyHari => $labelHari)
                    <option value="{{ $keyHari }}" {{ $activeHari === $keyHari ? 'selected' : '' }}>
                        {{ $labelHari }}
                    </option>
                @endforeach
            </x-ui.select>
        </div>

        <x-ui.select label="Sesi Waktu Makan" name="sesi" required>
            <option value="pagi">🌅 Snack Pagi (09:00 WIB)</option>
            <option value="siang" selected>☀️ Makan Siang Utama (11:30 WIB)</option>
            <option value="sore">🌆 Snack Sore (14:30 WIB)</option>
        </x-ui.select>

        <x-ui.select label="Kelompok Usia Sasaran" name="kelompok_id">
            <option value="">-- Berlaku untuk Semua Kelompok --</option>
            @foreach($kelompoks as $kel)
                <option value="{{ $kel->id }}">{{ $kel->nama_kelompok }} ({{ $kel->rentang_usia ?? 'Semua Usia' }})</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Nama Menu Makanan"
            name="nama_menu"
            id="create_menu_nama"
            placeholder="Contoh: Nasi Sop Ayam + Tempe Goreng"
            required
        />

        <div class="pt-3 border-t flex justify-end gap-2" style="border-color: var(--border-color);">
            <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-menu')">
                Batal
            </x-ui.button>
            <x-ui.button variant="primary" size="sm" type="submit">
                Simpan Menu
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>

{{-- MODAL EDIT MENU MAKAN --}}
<x-ui.modal id="modal-edit-menu" title="Edit Menu Makan" maxWidth="md">
    <form id="form-edit-menu" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.select label="Pilihan Minggu" name="minggu_ke" id="edit_menu_minggu" required>
                @foreach($daftarMinggu as $keyMinggu => $labelMinggu)
                    <option value="{{ $keyMinggu }}">{{ $labelMinggu }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select label="Hari Sajian" name="hari" id="edit_menu_hari" required>
                @foreach($daftarHari as $keyHari => $labelHari)
                    <option value="{{ $keyHari }}">{{ $labelHari }}</option>
                @endforeach
            </x-ui.select>
        </div>

        <x-ui.select label="Sesi Waktu Makan" name="sesi" id="edit_menu_sesi" required>
            <option value="pagi">🌅 Snack Pagi (09:00 WIB)</option>
            <option value="siang">☀️ Makan Siang Utama (11:30 WIB)</option>
            <option value="sore">🌆 Snack Sore (14:30 WIB)</option>
        </x-ui.select>

        <x-ui.select label="Kelompok Usia Sasaran" name="kelompok_id" id="edit_menu_kelompok_id">
            <option value="">-- Berlaku untuk Semua Kelompok --</option>
            @foreach($kelompoks as $kel)
                <option value="{{ $kel->id }}">{{ $kel->nama_kelompok }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Nama Menu Makanan"
            name="nama_menu"
            id="edit_menu_nama"
            required
        />

        <div class="pt-3 border-t flex justify-end gap-2" style="border-color: var(--border-color);">
            <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-menu')">
                Batal
            </x-ui.button>
            <x-ui.button variant="primary" size="sm" type="submit">
                Simpan Perubahan
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>

{{-- FORM DELETE HIDDEN --}}
<form id="form-delete-menu" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>
