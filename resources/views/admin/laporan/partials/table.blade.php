{{-- 3. Tabel Rekapitulasi Presensi per Anak (Menggunakan Komponen x-ui.table Terintegrasi) --}}
<x-ui.table title="Rekap Kehadiran &amp; Ketepatan Waktu Siswa">
    {{-- Slot Badge Info --}}
    <x-slot:badge>
        <x-ui.badge variant="primary">{{ $periodeLabel }}</x-ui.badge>
    </x-slot:badge>

    {{-- Slot Actions: Filter Kelompok (tetap membawa periode terpilih) --}}
    <x-slot:actions class="print:hidden">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="periode" value="{{ $periode }}">
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="semester" value="{{ $semester }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">

            <span class="text-xs font-semibold hidden sm:inline" style="color: var(--text-secondary);">Kelompok:</span>
            <select
                name="kelompok_id"
                onchange="this.form.submit()"
                class="h-8.5 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            >
                <option value="semua" {{ $kelompokId === 'semua' ? 'selected' : '' }}>Semua Kelompok</option>
                @foreach($kelompoks as $kel)
                    <option value="{{ $kel->id }}" {{ (string)$kelompokId === (string)$kel->id ? 'selected' : '' }}>
                        {{ $kel->nama_kelompok }}
                    </option>
                @endforeach
            </select>
        </form>
    </x-slot:actions>

    <x-slot:header>
        <x-ui.table.th width="w-12" align="center">#</x-ui.table.th>
        <x-ui.table.th>Nama Lengkap Anak</x-ui.table.th>
        <x-ui.table.th>Kelompok Usia</x-ui.table.th>
        <x-ui.table.th>Orang Tua / Wali</x-ui.table.th>
        <x-ui.table.th align="center">Hadir</x-ui.table.th>
        <x-ui.table.th align="center">Sakit</x-ui.table.th>
        <x-ui.table.th align="center">Izin</x-ui.table.th>
        <x-ui.table.th align="center">Alpa</x-ui.table.th>
        <x-ui.table.th align="center">Jemput &gt;18:00</x-ui.table.th>
        <x-ui.table.th align="center">Persentase</x-ui.table.th>
    </x-slot:header>

    @forelse($anaks as $index => $a)
        @php
            $totalPresensiAnak = $a->hadir_count + $a->sakit_count + $a->izin_count + $a->alpa_count;
            $persenHadir = $totalPresensiAnak > 0 ? round(($a->hadir_count / $totalPresensiAnak) * 100, 1) : 0;
        @endphp
        <x-ui.table.tr>
            <x-ui.table.td align="center">
                <span class="text-xs font-medium" style="color: var(--text-muted);">{{ $loop->iteration }}</span>
            </x-ui.table.td>

            <x-ui.table.td>
                <span class="font-semibold text-xs leading-tight block" style="color: var(--text-primary);">
                    {{ $a->nama_lengkap }}
                </span>
                <span class="text-[11px]" style="color: var(--text-muted);">
                    {{ $a->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} • {{ $a->usia }}
                </span>
            </x-ui.table.td>

            <x-ui.table.td>
                <span class="text-xs font-medium" style="color: var(--text-primary);">
                    {{ $a->kelompok->nama_kelompok ?? '-' }}
                </span>
            </x-ui.table.td>

            <x-ui.table.td>
                <span class="text-xs" style="color: var(--text-secondary);">
                    {{ $a->orangtua->name ?? '-' }}
                </span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-bold text-[#2E7D5B]">{{ $a->hadir_count }}</span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-medium text-[#D99A2B]">{{ $a->sakit_count }}</span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-medium text-[var(--text-secondary)]">{{ $a->izin_count }}</span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-medium {{ $a->alpa_count > 0 ? 'text-[#D64545] font-bold' : 'text-[var(--text-muted)]' }}">
                    {{ $a->alpa_count }}
                </span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-medium {{ $a->terlambat_count > 0 ? 'text-[#D64545] font-bold' : 'text-[var(--text-muted)]' }}">
                    {{ $a->terlambat_count > 0 ? $a->terlambat_count . 'x' : '-' }}
                </span>
            </x-ui.table.td>

            <x-ui.table.td align="center">
                <span class="text-xs font-bold px-2 py-0.5 rounded {{ $persenHadir >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $totalPresensiAnak > 0 ? $persenHadir . '%' : '-' }}
                </span>
            </x-ui.table.td>
        </x-ui.table.tr>
    @empty
        <x-ui.table.tr>
            <x-ui.table.td colspan="10" align="center">
                <div class="py-8 text-xs" style="color: var(--text-muted);">
                    Belum ada anak aktif terdaftar pada filter ini.
                </div>
            </x-ui.table.td>
        </x-ui.table.tr>
    @endforelse

    {{-- Footer Ringkasan Data --}}
    <x-slot:footer>
        <span class="text-xs font-medium" style="color: var(--text-secondary);">
            Menampilkan <span class="font-semibold" style="color: var(--text-primary);">{{ $anaks->count() }}</span> anak aktif terdaftar
        </span>
        <span class="text-xs" style="color: var(--text-muted);">
            Periode Rekap: <strong style="color: var(--text-primary);">{{ $periodeLabel }}</strong>
        </span>
    </x-slot:footer>
</x-ui.table>
