{{-- MODAL TERAPKAN PEMBELAJARAN SERENTAK (BATCH APPLY) --}}
<x-ui.modal id="modal-batch-aktivitas" title="Terapkan Pembelajaran Serentak" maxWidth="lg">
    <form id="form-batch-aktivitas" method="POST" action="{{ route('pengasuh.aktivitas.batch') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="topik_nama" id="batch_akt_topik" value="{{ ($jadwalHariIni?->topik ?? $topikAktif)?->nama_topik ?? '' }}">

        {{-- Info Topik & Kegiatan --}}
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center gap-2 min-w-0">
                <span class="text-base">🎨</span>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Topik Semester Aktif:</span>
                    <span class="font-bold text-xs truncate block" style="color: var(--text-primary);">
                        @if($jadwalHariIni?->topik ?? $topikAktif)
                            Smt {{ ($jadwalHariIni?->topik ?? $topikAktif)->semester }}: {{ ($jadwalHariIni?->topik ?? $topikAktif)->nama_topik }}
                        @else
                            Umum / Tanpa Topik
                        @endif
                    </span>
                </div>
            </div>
            <span class="text-[11px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 shrink-0">
                ⚡ 1-Klik Terapkan
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <x-ui.input
                label="Waktu Kegiatan"
                name="waktu"
                id="batch_akt_waktu"
                type="time"
                min="10:00"
                value="{{ ($jadwalHariIni?->waktu && $jadwalHariIni->waktu >= '10:00') ? $jadwalHariIni->waktu : '10:00' }}"
                required
            />
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Judul Kegiatan Pembelajaran"
                    name="judul"
                    id="batch_akt_judul"
                    value="{{ $jadwalHariIni?->nama_kegiatan ?? '' }}"
                    placeholder="Contoh: Melukis dengan Jari"
                    required
                />
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="batch_akt_deskripsi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi / Catatan Umum Kegiatan <span class="text-red-500">*</span>
            </label>
            <textarea
                id="batch_akt_deskripsi"
                name="deskripsi"
                rows="2"
                required
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Catatan kegiatan belajar anak hari ini..."
            >{{ $jadwalHariIni?->deskripsi ?? 'Anak mengikuti kegiatan pembelajaran sesuai jadwal dengan antusias.' }}</textarea>
        </div>

        {{-- Daftar Checkbox Anak Binaan --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Pilih Anak Binaan ({{ $anakList->count() }} Anak)
                </label>
                <button type="button" onclick="toggleAllAnakAktivitasBatch()" class="text-[11px] font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                    Pilih Semua / Batal
                </button>
            </div>

            <div class="max-h-48 overflow-y-auto p-2.5 rounded-xl border space-y-1.5"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                @foreach($anakList as $a)
                    <label class="flex items-center justify-between p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs"
                           style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" name="anak_ids[]" value="{{ $a->id }}" checked class="batch-akt-anak-checkbox rounded text-[var(--primary)]">
                            <span class="font-medium truncate" style="color: var(--text-primary);">{{ $a->nama_lengkap }}</span>
                        </div>
                        <span class="text-[10px] text-slate-400 shrink-0">{{ $a->usia }}</span>
                    </label>
                @endforeach
            </div>
            <p class="text-[10px]" style="color: var(--text-muted);">
                * Hapus centang untuk anak yang izin/tidak hadir hari ini. Setelah diterapkan, Anda tetap bisa mengedit catatan per anak lewat tombol ✏️ di masing-masing card.
            </p>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-batch-aktivitas')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-batch-aktivitas" class="!bg-emerald-600 hover:!bg-emerald-700">
            ⚡ Terapkan Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL TAMBAH AKTIVITAS TUNGGAL PER ANAK --}}
<x-ui.modal id="modal-create-aktivitas" title="Tambah Aktivitas Anak" maxWidth="md">
    <form id="form-create-aktivitas" method="POST" action="{{ route('pengasuh.aktivitas.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="anak_id" id="create_akt_anak_id">

        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
                <span id="create_akt_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                🎨 Edukasi
            </span>
        </div>

        <x-ui.input
            label="Waktu Kegiatan"
            name="waktu"
            id="create_akt_waktu"
            type="time"
            min="10:00"
            value="{{ \Carbon\Carbon::now()->format('H:i') >= '10:00' ? \Carbon\Carbon::now()->format('H:i') : '10:00' }}"
            required
        />

        <x-ui.input
            label="Judul Kegiatan"
            name="judul"
            id="create_akt_judul"
            placeholder="Contoh: Menggambar Bersama, Meronce Manik..."
            required
        />

        <div class="space-y-1.5">
            <label for="create_akt_deskripsi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi &amp; Catatan Perkembangan <span class="text-red-500">*</span>
            </label>
            <textarea
                id="create_akt_deskripsi"
                name="deskripsi"
                rows="3"
                required
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Catatan singkat perkembangan atau keaktifan anak..."
            ></textarea>
        </div>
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

{{-- MODAL EDIT AKTIVITAS EDUKASI --}}
<x-ui.modal id="modal-edit-aktivitas" title="Edit Catatan Aktivitas Edukasi" maxWidth="md">
    <form id="form-edit-aktivitas" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
                <span id="edit_display_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                🎨 Edukasi
            </span>
        </div>

        <x-ui.input
            label="Waktu Kegiatan"
            name="waktu"
            id="edit_input_waktu"
            type="time"
            min="10:00"
            required
        />

        <x-ui.input
            label="Judul Kegiatan"
            name="judul"
            id="edit_input_judul"
            placeholder="Contoh: Menggambar Bersama, Meronce Manik..."
            required
        />

        <div class="space-y-1.5">
            <label for="edit_input_deskripsi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Deskripsi & Catatan Perkembangan <span class="text-red-500">*</span>
            </label>
            <textarea
                id="edit_input_deskripsi"
                name="deskripsi"
                rows="3"
                required
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-aktivitas')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-aktivitas" class="!bg-amber-600 hover:!bg-amber-700">
            Simpan Perubahan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL LIHAT DETAIL AKTIVITAS LENGKAP --}}
<x-ui.modal id="modal-detail-aktivitas" title="Rincian Catatan Aktivitas" maxWidth="md">
    <div class="space-y-3">
        {{-- Header Detail --}}
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
                <span id="detail_akt_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <div class="text-right">
                <span id="detail_akt_kategori" class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                    -
                </span>
                <span id="detail_akt_waktu" class="text-[10px] block mt-0.5 font-mono" style="color: var(--text-muted);">
                    - WIB
                </span>
            </div>
        </div>

        {{-- Preview Foto Dokumentasi Jika Ada --}}
        <div id="detail_akt_foto_wrapper" class="hidden">
            <div class="rounded-xl overflow-hidden border max-h-64 bg-black/5" style="border-color: var(--border-color);">
                <img id="detail_akt_foto_img" src="" alt="Dokumentasi Kegiatan" class="w-full h-56 object-cover" />
            </div>
        </div>

        {{-- Judul Kegiatan --}}
        <div class="p-3 rounded-xl border space-y-1" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block text-[var(--primary)]">
                Judul Kegiatan:
            </span>
            <h4 id="detail_akt_judul" class="text-xs font-bold leading-snug" style="color: var(--text-primary);">
                -
            </h4>
        </div>

        {{-- Deskripsi Kegiatan --}}
        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                Deskripsi & Catatan Observasi:
            </span>
            <p id="detail_akt_deskripsi" class="text-xs leading-relaxed whitespace-pre-line" style="color: var(--text-secondary);">
                -
            </p>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-aktivitas')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
