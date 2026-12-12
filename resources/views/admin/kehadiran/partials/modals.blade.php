{{-- Modal Catat / Koreksi Presensi Anak --}}
<x-ui.modal id="modal-presensi" title="Catat / Koreksi Presensi Anak" maxWidth="md">
    <form id="form-presensi" method="POST" action="{{ route('admin.kehadiran.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="anak_id" id="presensi_anak_id">
        <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">

        <div class="p-3 rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center justify-between">
                <div>
                    <span style="color: var(--text-secondary);">Nama Anak:</span>
                    <h4 id="presensi_anak_nama" class="font-bold text-sm text-[var(--primary)] mt-0.5"></h4>
                </div>
                <div class="text-right">
                    <span style="color: var(--text-secondary);">Tanggal:</span>
                    <p class="font-semibold mt-0.5" style="color: var(--text-primary);">{{ $selectedDate->translatedFormat('d M Y') }}</p>
                </div>
            </div>
        </div>

        <x-ui.select
            label="Status Kehadiran"
            id="presensi_status"
            name="status"
            required
        >
            <option value="hadir">Hadir (Datang ke Daycare)</option>
            <option value="sakit">Sakit</option>
            <option value="izin">Izin</option>
            <option value="alpa">Alpa (Tanpa Keterangan)</option>
        </x-ui.select>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Jam Masuk"
                id="presensi_jam_masuk"
                name="jam_masuk"
                type="time"
                placeholder="07:00"
            />
            <x-ui.input
                label="Jam Pulang (Opsional)"
                id="presensi_jam_pulang"
                name="jam_pulang"
                type="time"
                placeholder="16:00"
            />
        </div>

        <x-ui.input
            label="Dijemput Oleh (Saat Pulang)"
            id="presensi_dijemput_oleh"
            name="dijemput_oleh"
            placeholder="Contoh: Ibu Kandung, Ayah, Nenek..."
        />

        <div class="space-y-1.5">
            <label for="presensi_catatan" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Catatan Kondisi Kedatangan / Keterangan
            </label>
            <textarea
                id="presensi_catatan"
                name="catatan"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Contoh: Datang ceria, suhu 36.5C normal, bekal tambahan susu..."
            ></textarea>
        </div>

        <x-ui.select
            label="Pengasuh Penanggung Jawab / Pencatat"
            id="presensi_pengasuh_id"
            name="pengasuh_id"
        >
            @foreach($pengasuhList as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </x-ui.select>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-presensi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-presensi">
            Simpan Presensi
        </x-ui.button>
    </x-slot>
</x-ui.modal>
