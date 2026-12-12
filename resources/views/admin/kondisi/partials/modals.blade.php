{{-- MODAL 1: CATAT KONDISI ANAK --}}
<x-ui.modal id="modal-catat-kondisi" title="Catat Kondisi & Pemeriksaan Kesehatan" maxWidth="md">
    <form id="form-catat-kondisi" method="POST" action="{{ route('admin.kondisi.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        {{-- Pilih Anak (Bisa auto-select dari card) --}}
        <div class="w-full space-y-1.5">
            <label for="modal_kondisi_select_anak" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Pilih Anak <span class="text-rose-500 font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="anak_id" id="modal_kondisi_select_anak" required
                    class="w-full h-10 pl-3.5 pr-10 text-xs rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="">-- Pilih Anak Terdaftar --</option>
                    @foreach($anakList as $a)
                        <option value="{{ $a->id }}">{{ $a->nama_lengkap }} ({{ $a->usia }} • {{ $a->kelompok->nama_kelompok ?? 'Tanpa Kelompok' }})</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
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

        {{-- Pilihan Status Kondisi Fisik --}}
        <div class="w-full space-y-1.5">
            <label for="modal_kondisi_select_kondisi" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Kondisi Fisik Anak <span class="text-rose-500 font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="kondisi" id="modal_kondisi_select_kondisi" required onchange="handleKondisiChange(this.value)"
                    class="w-full h-10 pl-3.5 pr-10 text-xs rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="Sehat" selected>🟢 Sehat — Aktif & Ceria</option>
                    <option value="Kurang Sehat">🟡 Kurang Sehat — Lesu / Batuk / Rewel</option>
                    <option value="Demam">🌡️ Demam — Suhu ≥ 37.5°C</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Status Penanganan Operasional --}}
        <div class="w-full space-y-1.5">
            <label for="modal_select_penanganan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Tindak Lanjut Penanganan <span class="text-rose-500 font-semibold">*</span>
            </label>
            <div class="relative">
                <select name="status_penanganan" id="modal_select_penanganan" required
                    class="w-full h-10 pl-3.5 pr-10 text-xs rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="normal" selected>Aktivitas Normal (Bisa mengikuti kegiatan)</option>
                    <option value="dalam_observasi">Dalam Observasi UKS (Istirahat & dipantau berkala)</option>
                    <option value="perlu_dijemput">🚨 Perlu Dijemput Segera (Sakit / Demam Tinggi)</option>
                    <option value="sudah_dijemput">Sudah Dijemput Orang Tua</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Tindakan & Catatan Tambahan --}}
        <div class="space-y-1.5">
            <label for="modal_kondisi_tindakan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Observasi & Tindakan Penanganan
            </label>
            <textarea
                name="tindakan"
                id="modal_kondisi_tindakan"
                rows="3"
                placeholder="Deskripsikan kondisi anak, penanganan di UKS, atau pesan untuk orang tua..."
                class="w-full px-3 py-2 text-xs rounded-lg border transition-all duration-150 outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>

        {{-- Pengasuh Penanggung Jawab --}}
        <x-ui.select label="Pengasuh Penanggung Jawab" name="pengasuh_id">
            @foreach($pengasuhList as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </x-ui.select>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-catat-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-catat-kondisi">
            Simpan Catatan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 2: EDIT KONDISI & CEK SUHU --}}
<x-ui.modal id="modal-edit-kondisi" title="Edit Catatan Kondisi & Cek Suhu" maxWidth="md">
    <form id="form-edit-kondisi" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="p-3 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span style="color: var(--text-secondary);">Anak:</span>
            <span id="edit_display_nama_anak" class="font-bold ml-1 text-[var(--primary)]"></span>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Waktu Cek"
                name="waktu"
                id="edit_kondisi_waktu"
                type="time"
                required
            />

            <x-ui.input
                label="Suhu Tubuh (°C)"
                name="suhu"
                id="edit_kondisi_suhu"
                type="number"
                step="0.1"
                min="34"
                max="43"
                placeholder="36.5"
                oninput="handleEditSuhuCheck(this.value)"
                onchange="handleEditSuhuCheck(this.value)"
            />
        </div>

        <div class="w-full space-y-1.5">
            <label for="edit_kondisi_select" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Kondisi Fisik Anak
            </label>
            <div class="relative">
                <select name="kondisi" id="edit_kondisi_select" onchange="handleEditKondisiChange(this.value)"
                    class="w-full h-10 pl-3.5 pr-10 text-xs rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="Sehat">🟢 Sehat — Aktif & Ceria</option>
                    <option value="Kurang Sehat">🟡 Kurang Sehat — Lesu / Batuk / Rewel</option>
                    <option value="Demam">🌡️ Demam — Suhu ≥ 37.5°C</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="w-full space-y-1.5">
            <label for="edit_penanganan_select" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Status Tindak Lanjut Penanganan
            </label>
            <div class="relative">
                <select name="status_penanganan" id="edit_penanganan_select" required
                    class="w-full h-10 pl-3.5 pr-10 text-xs rounded-lg border transition-all duration-150 outline-none appearance-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);">
                    <option value="normal">Aktivitas Normal (Bisa mengikuti kegiatan)</option>
                    <option value="dalam_observasi">Dalam Observasi UKS (Istirahat & dipantau berkala)</option>
                    <option value="perlu_dijemput">🚨 Perlu Dijemput Segera (Sakit / Demam Tinggi)</option>
                    <option value="sudah_dijemput">Sudah Dijemput Orang Tua</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="edit_kondisi_tindakan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Observasi & Tindakan Penanganan
            </label>
            <textarea
                name="tindakan"
                id="edit_kondisi_tindakan"
                rows="3"
                class="w-full px-3 py-2 text-xs rounded-lg border transition-all duration-150 outline-none"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-kondisi">
            Perbarui Catatan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL 3: BACA CATATAN LENGKAP --}}
<x-ui.modal id="modal-catatan-lengkap" title="Catatan Observasi Kondisi Anak" maxWidth="sm">
    <div class="space-y-3 text-xs">
        <div class="p-3 rounded-lg border" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <span style="color: var(--text-secondary);">Anak:</span>
            <strong id="modal_catatan_anak_nama" class="ml-1 text-[var(--primary)]"></strong>
        </div>
        <div>
            <p id="modal_catatan_isi" class="leading-relaxed p-3 rounded-lg border" style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"></p>
        </div>
    </div>
    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-catatan-lengkap')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>
