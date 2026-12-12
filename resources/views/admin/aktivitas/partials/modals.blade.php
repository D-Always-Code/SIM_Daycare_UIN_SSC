{{-- Modal Tambah Aktivitas Admin --}}
<x-ui.modal id="modal-create-aktivitas" title="Catat Aktivitas Harian Baru" maxWidth="md">
    <form id="form-create-aktivitas" method="POST" action="{{ route('admin.aktivitas.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" id="create_anak_id_hidden" name="anak_id" value="">

        {{-- Info Anak Terpilih (jika dari tombol card) --}}
        <div id="create_anak_info" class="hidden p-3 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span style="color: var(--text-secondary);">Mencatat untuk:</span>
            <span id="create_anak_nama_display" class="font-bold ml-1 text-[var(--primary)]"></span>
        </div>

        {{-- Pilih Anak (default, tampil bila tidak dari card) --}}
        <div id="create_anak_select_wrapper">
            <x-ui.select label="Pilih Anak" id="create_select_anak" name="anak_id_select">
                <option value="">-- Pilih Anak Terdaftar --</option>
                @foreach($anaks as $a)
                    <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->kelompok->nama_kelompok ?? 'Tanpa Kelompok' }})</option>
                @endforeach
            </x-ui.select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Kategori Kegiatan" name="kategori" required>
                <option value="makan">Makan / Minum Susu</option>
                <option value="tidur">Tidur Siang</option>
                <option value="aktivitas" selected>Edukasi & Bermain</option>
                <option value="kesehatan">Cek Kesehatan / Suhu</option>
                <option value="lainnya">Lainnya</option>
            </x-ui.select>

            <x-ui.input
                label="Waktu Kegiatan"
                name="waktu"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
            />
        </div>

        <x-ui.input
            label="Judul Kegiatan"
            name="judul"
            placeholder="Contoh: Menggambar Bersama, Makan Siang Menu Sayur"
            required
        />

        <div class="space-y-1.5">
            <label for="create_deskripsi_akt" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi & Catatan Perkembangan <span class="text-red-500">*</span>
            </label>
            <textarea
                id="create_deskripsi_akt"
                name="deskripsi"
                rows="3"
                required
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Contoh: Anak aktif berpartisipasi, menghabiskan seluruh porsi makanan, dan kooperatif saat istirahat..."
            ></textarea>
        </div>

        <x-ui.select label="Pengasuh Penanggung Jawab" name="pengasuh_id">
            @foreach($pengasuhList as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </x-ui.select>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-aktivitas')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-aktivitas">
            Simpan Aktivitas
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- Modal Detail Aktivitas (Read-only) --}}
<x-ui.modal id="modal-detail-aktivitas" title="Detail Aktivitas" maxWidth="sm">
    <div class="space-y-3 text-xs">
        <div class="p-3 rounded-lg border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span style="color: var(--text-secondary);">Anak:</span>
            <strong id="detail_akt_anak" class="ml-1 text-[var(--primary)]"></strong>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Waktu</span>
                <span id="detail_akt_waktu" class="font-bold" style="color: var(--text-primary);"></span>
            </div>
            <div>
                <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Kategori</span>
                <span id="detail_akt_kategori" class="font-bold" style="color: var(--text-primary);"></span>
            </div>
        </div>
        <div>
            <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Judul Kegiatan</span>
            <h4 id="detail_akt_judul" class="font-bold text-sm" style="color: var(--text-primary);"></h4>
        </div>
        <div>
            <span class="block font-semibold mb-0.5" style="color: var(--text-secondary);">Deskripsi</span>
            <p id="detail_akt_deskripsi" class="leading-relaxed" style="color: var(--text-secondary);"></p>
        </div>
        <div id="detail_akt_foto_wrapper" class="hidden">
            <span class="block font-semibold mb-1.5" style="color: var(--text-secondary);">Lampiran Foto</span>
            <img id="detail_akt_foto_img" src="" alt="Foto Aktivitas" class="w-full rounded-xl object-cover max-h-64 border" style="border-color: var(--border-color);">
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-aktivitas')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
