{{-- MODAL EDIT PENCATATAN MAKAN --}}
<x-ui.modal id="modal-edit-makan" title="Edit Catatan Makan Anak" maxWidth="md">
    <form id="form-edit-makan" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Info Anak --}}
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak:</span>
                <span id="edit_display_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <x-ui.badge variant="warning">Edit Catatan</x-ui.badge>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Sesi Makan" name="sesi" id="edit_select_sesi" required>
                <option value="pagi">Snack Pagi (09.00)</option>
                <option value="siang">Makan Siang (11.30)</option>
                <option value="sore">Snack Sore (14.30)</option>
            </x-ui.select>

            <x-ui.input
                label="Waktu Makan"
                name="waktu"
                id="edit_input_waktu"
                type="time"
                required
            />
        </div>

        {{-- STATUS KONSUMSI --}}
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Konsumsi Porsi <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-3 gap-2">
                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-emerald-500 transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50 dark:has-checked:bg-emerald-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" id="edit_porsi_habis" value="Habis" class="sr-only">
                    <span class="text-base">🟢</span>
                    <span class="text-xs font-bold mt-1 text-emerald-700 dark:text-emerald-400">Habis</span>
                    <span class="text-[10px] text-slate-400">1 porsi penuh</span>
                </label>

                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-amber-500 transition-all has-checked:border-amber-500 has-checked:bg-amber-50 dark:has-checked:bg-amber-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" id="edit_porsi_setengah" value="Setengah" class="sr-only">
                    <span class="text-base">🟡</span>
                    <span class="text-xs font-bold mt-1 text-amber-700 dark:text-amber-400">Setengah</span>
                    <span class="text-[10px] text-slate-400">Tersisa separuh</span>
                </label>

                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-rose-500 transition-all has-checked:border-rose-500 has-checked:bg-rose-50 dark:has-checked:bg-rose-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" id="edit_porsi_tidak" value="Tidak Makan" class="sr-only">
                    <span class="text-base">🔴</span>
                    <span class="text-xs font-bold mt-1 text-rose-700 dark:text-rose-400">Tidak Makan</span>
                    <span class="text-[10px] text-slate-400">Menolak makan</span>
                </label>
            </div>
        </div>

        <x-ui.input
            label="Menu Makanan"
            name="menu"
            id="edit_input_menu"
            placeholder="Contoh: Nasi, Sup Sayur Wortel, Ayam Suwir & Tahu"
            required
        />

        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Cara Makan
            </label>
            <div class="flex items-center gap-4 text-xs font-medium" style="color: var(--text-primary);">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mandiri" id="edit_mandiri_1" value="1" class="text-[var(--primary)]">
                    <span>Makan Mandiri</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mandiri" id="edit_mandiri_0" value="0" class="text-[var(--primary)]">
                    <span>Disuapi Pengasuh</span>
                </label>
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="edit_catatan_makan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Tambahan Pengasuh
            </label>
            <textarea
                id="edit_catatan_makan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Contoh: Anak lahap menghabiskan sayur, minum air putih 1 gelas..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-makan')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-makan" class="!bg-amber-600 hover:!bg-amber-700">
            Simpan Perubahan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL TERAPKAN MENU SERENTAK (BATCH APPLY) --}}

{{-- HIDDEN FORM UNTUK HAPUS CATATAN MAKAN --}}
<form id="form-delete-makan-global" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>

<x-ui.modal id="modal-batch-makan" title="Terapkan Menu Makan Serentak" maxWidth="lg">
    <form id="form-batch-makan" method="POST" action="{{ route('pengasuh.makan.batch') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        {{-- Info Banner Cepat --}}
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center gap-2">
                <span class="text-base" id="batch_sesi_icon">☀️</span>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Sesi Terpilih:</span>
                    <span class="font-bold text-xs" style="color: var(--text-primary);" id="batch_sesi_display">Makan Siang (11:30)</span>
                </div>
            </div>
            <span class="text-[11px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                ⚡ 1-Klik Terapkan
            </span>
        </div>

        <input type="hidden" name="sesi" id="batch_input_sesi" value="siang">

        <x-ui.input
            label="Menu Makanan Yang Diterapkan"
            name="menu"
            id="batch_input_menu"
            placeholder="Contoh: Nasi Tim Salmon Brokoli + Sup Tahu"
            required
        />

        {{-- STATUS KONSUMSI DEFAULT --}}
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Konsumsi Porsi Default <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-3 gap-2">
                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-emerald-500 transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50 dark:has-checked:bg-emerald-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" value="Habis" class="sr-only" checked>
                    <span class="text-base">🟢</span>
                    <span class="text-xs font-bold mt-1 text-emerald-700 dark:text-emerald-400">Habis</span>
                    <span class="text-[10px] text-slate-400">Mayoritas habis</span>
                </label>

                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-amber-500 transition-all has-checked:border-amber-500 has-checked:bg-amber-50 dark:has-checked:bg-amber-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" value="Setengah" class="sr-only">
                    <span class="text-base">🟡</span>
                    <span class="text-xs font-bold mt-1 text-amber-700 dark:text-amber-400">Setengah</span>
                    <span class="text-[10px] text-slate-400">Tersisa separuh</span>
                </label>

                <label class="flex flex-col items-center justify-center p-2.5 rounded-xl border cursor-pointer hover:border-rose-500 transition-all has-checked:border-rose-500 has-checked:bg-rose-50 dark:has-checked:bg-rose-950/30"
                       style="border-color: var(--border-color);">
                    <input type="radio" name="porsi" value="Tidak Makan" class="sr-only">
                    <span class="text-base">🔴</span>
                    <span class="text-xs font-bold mt-1 text-rose-700 dark:text-rose-400">Tidak Makan</span>
                    <span class="text-[10px] text-slate-400">Menolak makan</span>
                </label>
            </div>
        </div>

        {{-- DAFTAR CHECKBOX ANAK BINAAN --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Pilih Anak Binaan Sasaran ({{ $anakList->count() }} Anak)
                </label>
                <button type="button" onclick="toggleAllAnakBatch(this)" class="text-[11px] font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                    Pilih Semua / Batal
                </button>
            </div>

            <div class="max-h-48 overflow-y-auto p-2.5 rounded-xl border space-y-1.5"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                @foreach($anakList as $anak)
                    <label class="flex items-center justify-between p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs"
                           style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" name="anak_ids[]" value="{{ $anak->id }}" checked class="batch-anak-checkbox rounded text-[var(--primary)]">
                            <span class="font-medium truncate" style="color: var(--text-primary);">{{ $anak->nama_lengkap }}</span>
                        </div>
                        @if(!empty($anak->riwayat_alergi) || !empty($anak->catatan_medis))
                            <span class="text-[10px] px-1.5 py-0.5 rounded font-semibold text-rose-700 bg-rose-50 dark:bg-rose-950/40 dark:text-rose-300 shrink-0">
                                ⚠️ {{ $anak->riwayat_alergi ?: $anak->catatan_medis }}
                            </span>
                        @else
                            <span class="text-[10px] text-slate-400 shrink-0">{{ $anak->usia }}</span>
                        @endif
                    </label>
                @endforeach
            </div>
            <p class="text-[10px]" style="color: var(--text-muted);">
                * Jika ada anak dengan riwayat alergi makanan tertentu atau tidak hadir, Anda dapat menghapus centang pada anak tersebut.
            </p>
        </div>

        {{-- Cara Makan & Catatan Opsional --}}
        <div class="space-y-1.5">
            <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                Cara Makan Default
            </label>
            <div class="flex items-center gap-4 text-xs font-medium" style="color: var(--text-primary);">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mandiri" value="1" checked class="text-[var(--primary)]">
                    <span>Makan Mandiri</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mandiri" value="0" class="text-[var(--primary)]">
                    <span>Disuapi Pengasuh</span>
                </label>
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="batch_catatan_makan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Tambahan (Opsional)
            </label>
            <textarea
                id="batch_catatan_makan"
                name="catatan"
                rows="1"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Catatan umum untuk seluruh anak binaan..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-batch-makan')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-batch-makan" class="!bg-emerald-600 hover:!bg-emerald-700">
            ⚡ Terapkan Sekarang
        </x-ui.button>
    </x-slot>
</x-ui.modal>
