{{-- MODAL 1: MULAI TIDUR SIANG --}}
<x-ui.modal id="modal-mulai-tidur" title="Mulai Tidur Siang Anak" maxWidth="sm">
    <form id="form-mulai-tidur" method="POST" action="{{ route('pengasuh.tidur.mulai') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        <x-ui.select label="Pilih Anak Binaan" name="anak_id" id="modal_mulai_select_anak" placeholder="-- Pilih Anak Tanggung Jawab --" required>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->usia }})</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Jam Mulai Tidur (WIB)"
            name="jam_mulai"
            id="modal_mulai_jam"
            type="time"
            value="12:15"
            required
        />

        <x-ui.input
            label="Catatan Persiapan Istirahat"
            name="catatan"
            placeholder="Contoh: Mengantuk setelah makan siang, tidur nyenyak di matras"
            value="Mulai istirahat tidur siang di kamar tidur anak."
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-mulai-tidur')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-mulai-tidur" class="!bg-indigo-600 hover:!bg-indigo-700">
            Mulai Tidur Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 2: CATAT BANGUN & KALKULASI DURASI OTOMATIS (PRD BAB 8) --}}
<x-ui.modal id="modal-catat-bangun" title="Catat Anak Bangun (Durasi Otomatis)" maxWidth="md">
    <form id="form-catat-bangun" method="POST" action="{{ route('pengasuh.tidur.bangun') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="anak_id" id="bangun_input_anak_id">

        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak:</span>
                <span id="bangun_display_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <x-ui.badge variant="success">Selesai Istirahat</x-ui.badge>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Jam Mulai Tidur"
                name="jam_mulai"
                id="bangun_input_jam_mulai"
                type="time"
                onchange="recalculateDuration()"
                required
            />

            <x-ui.input
                label="Jam Bangun"
                name="jam_bangun"
                id="bangun_input_jam_bangun"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                onchange="recalculateDuration()"
                required
            />
        </div>

        {{-- BOX KALKULASI DURASI OTOMATIS REAL-TIME --}}
        <div class="p-3.5 rounded-xl border flex items-center gap-3 bg-emerald-50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/40">
            <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-600 shrink-0">
                ⏱️
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-emerald-800 dark:text-emerald-300 block">
                    Kalkulasi Durasi Otomatis (Sistem Daycare):
                </span>
                <span id="display_durasi_kalkulasi" class="text-sm font-bold font-mono text-emerald-700 dark:text-emerald-400">
                    Menghitung...
                </span>
            </div>
        </div>

        <x-ui.select label="Kondisi & Kualitas Tidur" name="kualitas" id="bangun_select_kualitas" required>
            <option value="Nyenyak" selected>🟢 Nyenyak (Tidur tenang tanpa terbangun)</option>
            <option value="Gelisah">🟡 Gelisah (Sering berganti posisi)</option>
            <option value="Mudah Terbangun">🟠 Mudah Terbangun (Sensitif terhadap suara)</option>
            <option value="Sulit Tidur">🔴 Sulit Tidur (Membutuhkan waktu lama untuk terlelap)</option>
        </x-ui.select>

        <div class="space-y-1.5">
            <label for="bangun_catatan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Kondisi Saat Bangun
            </label>
            <textarea
                id="bangun_catatan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Contoh: Bangun dengan ceria dan segar, tidak menangis, langsung minum air putih..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-catat-bangun')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-catat-bangun" class="!bg-emerald-600 hover:!bg-emerald-700">
            Simpan Catatan Bangun
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 3: MULAI TIDUR SERENTAK (BULK START SLEEP) --}}
@if($kelompok)
<x-ui.modal id="modal-bulk-tidur" title="Mulai Tidur Siang Serentak" maxWidth="sm">
    <form id="form-bulk-tidur" method="POST" action="{{ route('pengasuh.tidur.bulk-mulai') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
        <input type="hidden" name="kelompok_id" value="{{ $kelompok->id }}">

        <div class="p-3 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-xs font-bold block" style="color: var(--text-primary);">
                Mulai Tidur untuk {{ $anakBelumTidur }} Anak Binaan
            </span>
            <p class="text-[11px]" style="color: var(--text-secondary);">
                Tindakan ini akan mencatat jam mulai tidur siang serentak untuk seluruh anak di kelompok <strong>{{ $kelompok->nama_kelompok }}</strong> yang belum tidur.
            </p>
        </div>

        <x-ui.input
            label="Jam Mulai Tidur Serentak (WIB)"
            name="jam_mulai"
            type="time"
            value="12:15"
            required
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-bulk-tidur')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-bulk-tidur" class="!bg-indigo-600 hover:!bg-indigo-700">
            Mulai Tidur Serentak Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>
@endif

{{-- MODAL 4: BANGUN TIDUR SERENTAK (BULK WAKE UP) --}}
@if($anakSedangTidur > 0)
<x-ui.modal id="modal-bulk-bangun" title="Catat Bangun Tidur Serentak" maxWidth="lg">
    <form id="form-bulk-bangun" method="POST" action="{{ route('pengasuh.tidur.bulk-bangun') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Jam Bangun Serentak (WIB)"
                name="jam_bangun"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
            />

            <x-ui.select label="Kualitas Tidur Default" name="kualitas" required>
                <option value="Nyenyak" selected>🟢 Nyenyak</option>
                <option value="Gelisah">🟡 Gelisah</option>
                <option value="Mudah Terbangun">🟠 Mudah Terbangun</option>
                <option value="Sulit Tidur">🔴 Sulit Tidur</option>
            </x-ui.select>
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Pilih Anak yang Sedang Tidur ({{ $anakSedangTidur }} Anak)
                </label>
                <button type="button" onclick="toggleAllAnakBangunBatch()" class="text-[11px] font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                    Pilih Semua / Batal
                </button>
            </div>

            <div class="max-h-48 overflow-y-auto p-2.5 rounded-xl border space-y-1.5"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                @foreach($anakList->where('status_tidur', 'sedang_tidur') as $a)
                    <label class="flex items-center justify-between p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs"
                           style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" name="anak_ids[]" value="{{ $a->id }}" checked class="batch-bangun-checkbox rounded text-[var(--primary)]">
                            <span class="font-medium truncate" style="color: var(--text-primary);">{{ $a->nama_lengkap }}</span>
                        </div>
                        <span class="text-[10px] font-mono text-indigo-500 shrink-0">Mulai {{ $a->jam_mulai }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="bulk_bangun_catatan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Umum (Opsional)
            </label>
            <textarea
                id="bulk_bangun_catatan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Contoh: Bangun dengan segar dan siap mengikuti kegiatan sore..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-bulk-bangun')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-bulk-bangun" class="!bg-emerald-600 hover:!bg-emerald-700">
            ☀️ Bangun Serentak Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>
@endif
