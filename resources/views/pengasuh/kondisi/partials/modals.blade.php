{{-- MODAL 1: CATAT KONDISI ANAK (PRD BAB 8 & DESAIN HALAMAN PENGASUH BAB 7) --}}
<x-ui.modal id="modal-catat-kondisi" title="Catat Kondisi & Pemeriksaan Kesehatan" maxWidth="md">
    <form id="form-catat-kondisi" method="POST" action="{{ route('pengasuh.kondisi.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        {{-- Pilih Anak Binaan --}}
        <div class="w-full space-y-1.5">
            <label for="modal_kondisi_select_anak" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pilih Anak Binaan <span class="text-[#DC2626] font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="anak_id" id="modal_kondisi_select_anak" required
                    class="w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20"
                    style="background-color: var(--bg-surface); color: var(--text-primary);">
                    <option value="">-- Pilih Anak Tanggung Jawab --</option>
                    @foreach($anakList as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->usia }})</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Waktu Pemeriksaan"
                name="waktu"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
            />

            <x-ui.input
                label="Suhu Tubuh (°C)"
                name="suhu"
                id="modal_kondisi_input_suhu"
                type="number"
                step="0.1"
                min="34"
                max="43"
                placeholder="Contoh: 36.5"
                value="36.5"
                oninput="handleSuhuCheck(this.value)"
                onchange="handleSuhuCheck(this.value)"
            />
        </div>

        {{-- PILIHAN KONDISI SESUAI PRD: Sehat, Kurang Sehat, Demam, Batuk, Rewel, Lainnya --}}
        <div class="w-full space-y-1.5">
            <label for="modal_kondisi_select_kondisi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Kondisi Fisik Anak <span class="text-[#DC2626] font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="kondisi" id="modal_kondisi_select_kondisi" required onchange="handleKondisiChange(this.value)"
                    class="w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20"
                    style="background-color: var(--bg-surface); color: var(--text-primary);">
                    <option value="Sehat" selected>🟢 Sehat — Aktif & Ceria</option>
                    <option value="Kurang Sehat">🟡 Kurang Sehat — Lesu / Batuk / Rewel</option>
                    <option value="Demam">🌡️ Demam — Suhu ≥ 37.5°C</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- STATUS PENANGANAN OPERASIONAL (NORMAL / OBSERVASI / PERLU DIJEMPUT) --}}
        <div class="w-full space-y-1.5">
            <label for="modal_select_penanganan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Tindak Lanjut Penanganan <span class="text-[#DC2626] font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="status_penanganan" id="modal_select_penanganan" required
                    class="w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20"
                    style="background-color: var(--bg-surface); color: var(--text-primary);">
                    <option value="normal" selected>Aktivitas Normal (Bisa mengikuti kegiatan)</option>
                    <option value="dalam_observasi">Dalam Observasi UKS (Istirahat & dipantau berkala)</option>
                    <option value="perlu_dijemput">🚨 Perlu Dijemput Segera (Sakit / Demam Tinggi)</option>
                    <option value="sudah_dijemput">Sudah Dijemput Orang Tua</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- TINDAKAN & CATATAN TAMBAHAN (OPSIONAL / AUTO-FALLBACK JIKA DIKOSONGKAN) --}}
        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="kondisi_tindakan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Tindakan Pertolongan Pertama & Catatan Tambahan
                </label>
                <span class="text-[11px]" style="color: var(--text-muted);">(Otomatis/Opsional)</span>
            </div>
            <textarea
                id="kondisi_tindakan"
                name="tindakan"
                rows="3"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Kosongkan jika kondisi sehat normal, atau tulis tindakan perawatan (kompres, obat, dll)..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-catat-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-catat-kondisi" class="!bg-rose-500 hover:!bg-rose-600">
            Simpan Catatan Kondisi
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 2: EDIT KONDISI & PEMERIKSAAN KESEHATAN ANAK --}}
<x-ui.modal id="modal-edit-kondisi" title="Edit Catatan Kondisi & Pemeriksaan Anak" maxWidth="md">
    <form id="form-edit-kondisi" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Info Box Nama Anak --}}
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
                <span id="edit_display_nama_anak" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60">
                Mode Koreksi / Edit
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Waktu Pemeriksaan"
                name="waktu"
                id="edit_kondisi_waktu"
                type="time"
                required
            />

            <x-ui.input
                label="Suhu Tubuh (°C)"
                name="suhu"
                id="edit_kondisi_input_suhu"
                type="number"
                step="0.1"
                min="34"
                max="43"
                placeholder="Contoh: 36.5"
                oninput="handleEditSuhuCheck(this.value)"
                onchange="handleEditSuhuCheck(this.value)"
            />
        </div>

        {{-- Status Kondisi Fisik --}}
        <div class="w-full space-y-1.5">
            <label for="edit_kondisi_select_kondisi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Kondisi Fisik Anak <span class="text-[#DC2626] font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="kondisi" id="edit_kondisi_select_kondisi" required onchange="handleEditKondisiChange(this.value)"
                    class="w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20"
                    style="background-color: var(--bg-surface); color: var(--text-primary);">
                    <option value="Sehat">🟢 Sehat — Aktif & Ceria</option>
                    <option value="Kurang Sehat">🟡 Kurang Sehat — Lesu / Batuk / Rewel</option>
                    <option value="Demam">🌡️ Demam — Suhu ≥ 37.5°C</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Status Penanganan --}}
        <div class="w-full space-y-1.5">
            <label for="edit_kondisi_select_penanganan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Tindak Lanjut Penanganan <span class="text-[#DC2626] font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="status_penanganan" id="edit_kondisi_select_penanganan" required
                    class="w-full h-10 pl-3.5 pr-10 text-sm rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer border-[var(--border-color)] hover:border-[var(--text-muted)] focus:border-[var(--primary)] focus:ring-2 focus:ring-[var(--primary)]/20"
                    style="background-color: var(--bg-surface); color: var(--text-primary);">
                    <option value="normal">Aktivitas Normal (Bisa mengikuti kegiatan)</option>
                    <option value="dalam_observasi">Dalam Observasi UKS (Istirahat & dipantau berkala)</option>
                    <option value="perlu_dijemput">🚨 Perlu Dijemput Segera (Sakit / Demam Tinggi)</option>
                    <option value="sudah_dijemput">Sudah Dijemput Orang Tua</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-[#667085]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Tindakan & Catatan Tambahan --}}
        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="edit_kondisi_tindakan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Tindakan Pertolongan Pertama & Catatan Tambahan
                </label>
                <span class="text-[11px]" style="color: var(--text-muted);">(Opsional)</span>
            </div>
            <textarea
                id="edit_kondisi_tindakan"
                name="tindakan"
                rows="3"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Tulis tindakan atau catatan perubahan..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-kondisi" class="!bg-amber-600 hover:!bg-amber-700">
            Simpan Perubahan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 3: BACA CATATAN LENGKAP --}}
<x-ui.modal id="modal-baca-catatan-kondisi" title="Catatan Lengkap Tindakan & Kondisi" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span class="text-[11px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Nama Anak Binaan:</span>
            <span id="display_catatan_kondisi_nama" class="text-sm font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
        </div>
        <div class="p-3.5 rounded-xl border leading-relaxed text-xs" style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
            <span class="text-[11px] font-semibold block mb-1 text-[var(--primary)]">Rincian Tindakan & Catatan:</span>
            <p id="display_catatan_kondisi_teks" class="whitespace-pre-line leading-relaxed" style="color: var(--text-secondary);"></p>
        </div>
    </div>
    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-baca-catatan-kondisi')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 4: CATAT KONDISI SERENTAK (BATCH SKRINING HARIAN) --}}
<x-ui.modal id="modal-batch-kondisi" title="Catat Kondisi Kesehatan Serentak" maxWidth="lg">
    <form id="form-batch-kondisi" method="POST" action="{{ route('pengasuh.kondisi.batch') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Waktu Pemeriksaan"
                name="waktu"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
            />

            <x-ui.input
                label="Suhu Tubuh Default (°C)"
                name="suhu"
                type="number"
                step="0.1"
                min="34"
                max="43"
                value="36.5"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.select label="Status Kondisi Default" name="kondisi" required>
                <option value="Sehat" selected>🟢 Sehat — Aktif &amp; Ceria</option>
                <option value="Kurang Sehat">🟡 Kurang Sehat — Lesu / Batuk / Rewel</option>
                <option value="Demam">🌡️ Demam — Suhu ≥ 37.5°C</option>
            </x-ui.select>

            <x-ui.select label="Status Penanganan Default" name="status_penanganan" required>
                <option value="normal" selected>Aktivitas Normal</option>
                <option value="dalam_observasi">Dalam Observasi UKS</option>
                <option value="perlu_dijemput">🚨 Perlu Dijemput Segera</option>
                <option value="sudah_dijemput">Sudah Dijemput Orang Tua</option>
            </x-ui.select>
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label class="block text-xs font-semibold" style="color: var(--text-primary);">
                    Pilih Anak Binaan ({{ $anakList->count() }} Anak)
                </label>
                <button type="button" onclick="toggleAllAnakKondisiBatch()" class="text-[11px] font-semibold text-[var(--primary)] hover:underline cursor-pointer">
                    Pilih Semua / Batal
                </button>
            </div>

            <div class="max-h-48 overflow-y-auto p-2.5 rounded-xl border space-y-1.5"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                @foreach($anakList as $a)
                    <label class="flex items-center justify-between p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors cursor-pointer text-xs"
                           style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" name="anak_ids[]" value="{{ $a->id }}" checked class="batch-kondisi-checkbox rounded text-[var(--primary)]">
                            <span class="font-medium truncate" style="color: var(--text-primary);">{{ $a->nama_lengkap }}</span>
                        </div>
                        <span class="text-[10px] text-slate-400 shrink-0">{{ $a->usia }}</span>
                    </label>
                @endforeach
            </div>
            <p class="text-[10px]" style="color: var(--text-muted);">
                * Setelah disimpan, Anda dapat mengedit suhu atau kondisi anak tertentu melalui tombol edit di masing-masing card.
            </p>
        </div>

        <div class="space-y-1.5">
            <label for="batch_kondisi_tindakan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Umum (Opsional)
            </label>
            <textarea
                id="batch_kondisi_tindakan"
                name="tindakan"
                rows="1"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Kosongkan untuk catatan sehat otomatis..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-batch-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-batch-kondisi" class="!bg-emerald-600 hover:!bg-emerald-700">
            ⚡ Simpan Kondisi Serentak
        </x-ui.button>
    </x-slot>
</x-ui.modal>
