{{-- MODAL TAMBAH KELOMPOK BARU (DENGAN MULTI-PENGASUH) --}}
<x-ui.modal id="modal-create-kelompok" title="Tambah Kelompok Usia Baru" maxWidth="lg">
    <form id="form-create-kelompok" method="POST" action="{{ route('admin.kelompok.store') }}" class="space-y-4">
        @csrf
        <x-ui.input
            label="Nama Kelompok"
            name="nama_kelompok"
            placeholder="Contoh: Kelompok A (Toddler Room)"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Rentang Usia"
                name="rentang_usia"
                placeholder="Contoh: 1 - 2 Tahun"
                required
            />
            <x-ui.input
                label="Kapasitas Maksimal (Anak)"
                name="kapasitas"
                type="number"
                value="15"
                min="1"
                max="50"
                required
            />
        </div>

        {{-- Multi-Pengasuh Checklist: HANYA TAMPILKAN PENGASUH YANG BELUM PUNYA KELOMPOK --}}
        @php
            $unassignedPengasuh = $pengasuhList->filter(fn($p) => $p->kelompoks->isEmpty());
        @endphp
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Tugaskan Tim Pengasuh
                </label>
            </div>

            @if($unassignedPengasuh->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2.5 rounded-lg border"
                     style="background-color: var(--bg-surface); border-color: var(--border-color);">
                    @foreach($unassignedPengasuh as $pengasuh)
                        <label class="flex items-center justify-between p-2 rounded-md border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs"
                               style="border-color: var(--border-color);">
                            <div class="flex items-center gap-2 min-w-0">
                                <input type="checkbox"
                                       name="pengasuh_ids[]"
                                       value="{{ $pengasuh->id }}"
                                       data-id="{{ $pengasuh->id }}"
                                       data-name="{{ $pengasuh->name }}"
                                       onchange="syncKoordinatorSelect('create')"
                                       class="create-pengasuh-check rounded text-[var(--primary)] focus:ring-[var(--primary)]">
                                <div class="min-w-0">
                                    <span class="font-semibold block truncate" style="color: var(--text-primary);">{{ $pengasuh->name }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $pengasuh->no_hp ?? $pengasuh->email }}</span>
                                </div>
                            </div>
                            <span class="text-[9px] px-1.5 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 shrink-0">
                                Tersedia
                            </span>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="p-3 text-center text-xs rounded-lg border border-dashed text-amber-600 bg-amber-50/50 dark:bg-amber-950/20 border-amber-300 dark:border-amber-900/40">
                    ⚠️ Semua pengasuh terdaftar saat ini sudah ditugaskan ke kelompok lain. Tambahkan pengasuh baru di menu Pengguna jika diperlukan.
                </div>
            @endif
        </div>

        {{-- Pengasuh Utama / Koordinator Manual --}}
        <div class="space-y-1.5">
            <label for="create_pengasuh_utama_id" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pilih Koordinator / Pengasuh Utama 
            </label>
            <select
                name="pengasuh_utama_id"
                id="create_pengasuh_utama_id"
                class="w-full h-10 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="">-- Tanpa Koordinator / Belum Ditentukan --</option>
            </select>
        </div>

        <div class="space-y-1.5">
            <label for="create_deskripsi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi Program / Fokus Kelompok
            </label>
            <textarea
                id="create_deskripsi"
                name="deskripsi"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Fokus stimulasi sensori, motorik dasar, jadwal istirahat..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-kelompok')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-kelompok">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Kelompok
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT KELOMPOK (DENGAN MULTI-PENGASUH) --}}
<x-ui.modal id="modal-edit-kelompok" title="Edit Kelompok & Multi-Pengasuh" maxWidth="lg">
    <form id="form-edit-kelompok" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <x-ui.input
            label="Nama Kelompok"
            id="edit_nama_kelompok"
            name="nama_kelompok"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Rentang Usia"
                id="edit_rentang_usia"
                name="rentang_usia"
                required
            />
            <x-ui.input
                label="Kapasitas Maksimal (Anak)"
                id="edit_kapasitas"
                name="kapasitas"
                type="number"
                min="1"
                max="50"
                required
            />
        </div>

        {{-- Multi-Pengasuh Checklist Edit --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Tim Pengasuh Bertugas di Kelompok Ini <span class="text-[11px] font-normal text-slate-400">(Centang/hapus centang pengasuh)</span>
                </label>
                <span class="text-[10px] text-slate-400">Pengasuh kelompok lain tidak ditampilkan</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2.5 rounded-lg border"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                @foreach($pengasuhList as $pengasuh)
                    <div id="edit_pengasuh_wrapper_{{ $pengasuh->id }}"
                         class="edit-pengasuh-wrapper"
                         data-assigned-kelompok-id="{{ $pengasuh->kelompoks->first()?->id ?? '' }}"
                         data-assigned-kelompok-name="{{ $pengasuh->kelompoks->first()?->nama_kelompok ?? '' }}">
                        <label class="flex items-center justify-between p-2 rounded-md border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs w-full"
                               style="border-color: var(--border-color);">
                            <div class="flex items-center gap-2 min-w-0">
                                <input type="checkbox"
                                       name="pengasuh_ids[]"
                                       value="{{ $pengasuh->id }}"
                                       id="edit_pengasuh_check_{{ $pengasuh->id }}"
                                       data-id="{{ $pengasuh->id }}"
                                       data-name="{{ $pengasuh->name }}"
                                       onchange="syncKoordinatorSelect('edit')"
                                       class="edit-pengasuh-check rounded text-[var(--primary)] focus:ring-[var(--primary)]">
                                <div class="min-w-0">
                                    <span class="font-semibold block truncate" style="color: var(--text-primary);">{{ $pengasuh->name }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $pengasuh->no_hp ?? $pengasuh->email }}</span>
                                </div>
                            </div>
                            <span class="edit-pengasuh-badge text-[9px] px-1.5 py-0.5 rounded font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 shrink-0">
                                Tersedia
                            </span>
                        </label>
                    </div>
                @endforeach
            </div>
            <p class="text-[11px] text-slate-500">
                💡 <em>Untuk mencopot pengasuh atau koordinator, cukup hilangkan centangnya di atas.</em>
            </p>
        </div>

        {{-- Koordinator Edit Manual --}}
        <div class="space-y-1.5">
            <label for="edit_pengasuh_utama_id" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pengasuh Utama / Koordinator Kelompok <span class="text-[11px] font-normal text-slate-400">(Pilih manual dari pengasuh yang dicentang)</span>
            </label>
            <select
                name="pengasuh_utama_id"
                id="edit_pengasuh_utama_id"
                class="w-full h-10 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="">-- Tanpa Koordinator / Belum Ditentukan --</option>
            </select>
            <p class="text-[10px] text-slate-400">
                Jika koordinator saat ini dicopot dari daftar pengasuh di atas, jabatan koordinator akan otomatis dikosongkan.
            </p>
        </div>

        <div class="space-y-1.5">
            <label for="edit_deskripsi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi Program / Fokus Kelompok
            </label>
            <textarea
                id="edit_deskripsi"
                name="deskripsi"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-kelompok')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-kelompok">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Perbarui Kelompok
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL PINDAH / PLOTING ANAK (KELOMPOK & PENGASUH) --}}
<x-ui.modal id="modal-pindah-anak" title="Ploting Kelompok & Pengasuh Anak" maxWidth="md">
    <form id="form-pindah-anak" method="POST" action="{{ route('admin.kelompok.pindah-anak') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="anak_id" id="pindah_anak_id">

        <div class="p-3 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span style="color: var(--text-secondary);">Anak yang akan diplot:</span>
            <p id="pindah_anak_nama" class="font-bold text-sm mt-0.5" style="color: var(--text-primary);"></p>
        </div>

        {{-- Pilih Kelompok Tujuan --}}
        <div>
            <label class="block text-xs font-semibold mb-1" style="color: var(--text-primary);">
                Kelompok Usia Tujuan <span class="text-rose-500">*</span>
            </label>
            <select
                id="pindah_kelompok_id"
                name="kelompok_id"
                required
                onchange="updatePengasuhOptionsForKelompok(this.value)"
                class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="">-- Pilih Kelompok Usia --</option>
                @foreach($kelompoks as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_kelompok }} ({{ $k->rentang_usia }}) - {{ $k->total_anak_aktif }}/{{ $k->kapasitas }} Anak
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Pilih Pengasuh Penanggung Jawab di Kelompok Tersebut --}}
        <div>
            <label class="block text-xs font-semibold mb-1" style="color: var(--text-primary);">
                Pengasuh Penanggung Jawab <span class="text-slate-400 font-normal">(Pengasuh di kelompok ini)</span>
            </label>
            <select
                id="pindah_pengasuh_id"
                name="pengasuh_id"
                class="w-full px-3 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="">-- Pilih Pengasuh Penanggung Jawab --</option>
                @foreach($pengasuhList as $pengasuh)
                    <option value="{{ $pengasuh->id }}">
                        👩‍🏫 {{ $pengasuh->name }}
                    </option>
                @endforeach
            </select>
            <p class="text-[10px] text-slate-400 mt-1">
                Pilih pengasuh yang secara spesifik akan membina dan memantau tumbuh kembang anak ini.
            </p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-pindah-anak')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-pindah-anak">
            Simpan Ploting Anak
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL HAPUS KELOMPOK --}}
<x-ui.modal id="modal-delete-kelompok" title="Hapus Kelompok Usia" maxWidth="sm">
    <form id="form-delete-kelompok" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="space-y-2 text-xs">
            <p style="color: var(--text-secondary);">
                Apakah Anda yakin ingin menghapus kelompok <strong id="delete_kelompok_nama" class="font-bold text-red-600"></strong>?
            </p>
            <p id="delete_kelompok_warning" class="p-2 rounded-lg bg-red-50 dark:bg-red-950/30 text-[#D64545] border border-red-200 dark:border-red-900/40 text-[11px]"></p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-delete-kelompok')">
            Batal
        </x-ui.button>
        <x-ui.button variant="danger" size="sm" type="submit" form="form-delete-kelompok">
            Hapus Kelompok
        </x-ui.button>
    </x-slot>
</x-ui.modal>
