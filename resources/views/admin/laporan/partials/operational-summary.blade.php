{{-- 2. Ringkasan Operasional: Okupansi & Pendaftaran, Aktivitas Pengasuhan, dan Penjemput Resmi --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 print:grid-cols-3 print:gap-3">

    {{-- Panel A: Pendaftaran & Okupansi Kelompok --}}
    <div class="rounded-xl border p-4 space-y-3.5 break-inside-avoid"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex items-center justify-between gap-2 pb-2 border-b" style="border-color: var(--border-color);">
            <h2 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                Pendaftaran &amp; Okupansi Kelas
            </h2>
            <x-ui.badge variant="info">{{ $pendaftaranTotal }} Daftar</x-ui.badge>
        </div>

        <div class="grid grid-cols-3 gap-2 text-center">
            <div class="rounded-lg p-2 border" style="border-color: var(--border-color);">
                <p class="text-[11px]" style="color: var(--text-muted);">Diterima</p>
                <p class="text-sm font-bold text-[#2E7D5B] mt-0.5">{{ $pendaftaranDiterima }}</p>
            </div>
            <div class="rounded-lg p-2 border" style="border-color: var(--border-color);">
                <p class="text-[11px]" style="color: var(--text-muted);">Menunggu</p>
                <p class="text-sm font-bold text-[#D99A2B] mt-0.5">{{ $pendaftaranMenunggu }}</p>
            </div>
            <div class="rounded-lg p-2 border" style="border-color: var(--border-color);">
                <p class="text-[11px]" style="color: var(--text-muted);">Ditolak</p>
                <p class="text-sm font-bold text-[#D64545] mt-0.5">{{ $pendaftaranDitolak }}</p>
            </div>
        </div>

        <div class="space-y-2 pt-1">
            <p class="text-[11px] font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">
                Okupansi Anak Aktif per Kelompok
            </p>
            @forelse($kelompoks as $kel)
                @php
                    $kapasitas = (int) ($kel->kapasitas ?? 0);
                    $terisi = (int) $kel->anak_aktif_count;
                    $rasio = $kapasitas > 0 ? min(100, round(($terisi / $kapasitas) * 100)) : 0;
                @endphp
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium truncate" style="color: var(--text-primary);">
                            {{ $kel->nama_kelompok }}
                            @if($kel->pengasuhUtama)
                                <span class="text-[10px] font-normal" style="color: var(--text-muted);">({{ $kel->pengasuhUtama->name }})</span>
                            @endif
                        </span>
                        <span class="font-semibold shrink-0 ml-2" style="color: var(--text-secondary);">
                            {{ $terisi }}{{ $kapasitas > 0 ? ' / ' . $kapasitas : ' anak' }}
                        </span>
                    </div>
                    @if($kapasitas > 0)
                        <div class="w-full h-1.5 rounded-full overflow-hidden" style="background-color: var(--border-color);">
                            <div class="h-full rounded-full {{ $rasio >= 90 ? 'bg-[#D64545]' : 'bg-[#2E7D5B]' }}"
                                 style="width: {{ $rasio }}%;"></div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs italic" style="color: var(--text-muted);">Belum ada data kelompok.</p>
            @endforelse
        </div>
    </div>

    {{-- Panel B: Rekap Aktivitas Pengasuhan --}}
    <div class="rounded-xl border p-4 space-y-3.5 break-inside-avoid"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex items-center justify-between gap-2 pb-2 border-b" style="border-color: var(--border-color);">
            <h2 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                Aktivitas Pengasuhan
            </h2>
            <x-ui.badge variant="primary">{{ $rekapAktivitas['total'] }} Catatan</x-ui.badge>
        </div>

        <div class="space-y-2 text-xs">
            <div class="flex items-center justify-between py-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Bermain &amp; Belajar</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapAktivitas['aktivitas'] }}</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Makan &amp; Snack</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapAktivitas['makan'] }}</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Tidur Siang</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapAktivitas['tidur'] }}</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Kondisi Kesehatan Anak</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapAktivitas['kesehatan'] }}</span>
            </div>
            <div class="flex items-center justify-between py-1.5">
                <span style="color: var(--text-secondary);">Dokumentasi Foto Terunggah</span>
                <span class="font-bold text-[#2E7D5B]">{{ $rekapAktivitas['foto'] }}</span>
            </div>
        </div>
    </div>

    {{-- Panel C: Ringkasan Penjemput Resmi & Penjemputan --}}
    <div class="rounded-xl border p-4 space-y-3.5 break-inside-avoid"
         style="background-color: var(--bg-surface); border-color: var(--border-color);">
        <div class="flex items-center justify-between gap-2 pb-2 border-b" style="border-color: var(--border-color);">
            <h2 class="text-xs font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                Penjemput Resmi &amp; Pulang
            </h2>
            <x-ui.badge variant="success">{{ $rekapPenjemputan['total_penjemput_aktif'] }} Aktif</x-ui.badge>
        </div>

        <div class="space-y-2 text-xs">
            <p class="text-[11px] font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">
                Kelengkapan Identitas Penjemput
            </p>
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded-lg p-2.5 border" style="border-color: var(--border-color);">
                    <p class="text-[11px]" style="color: var(--text-muted);">Sudah Ada Foto</p>
                    <p class="text-sm font-bold text-[#2E7D5B] mt-0.5">{{ $rekapPenjemputan['dengan_foto'] }}</p>
                </div>
                <div class="rounded-lg p-2.5 border" style="border-color: var(--border-color);">
                    <p class="text-[11px]" style="color: var(--text-muted);">Belum Ada Foto</p>
                    <p class="text-sm font-bold {{ $rekapPenjemputan['tanpa_foto'] > 0 ? 'text-[#D99A2B]' : 'text-[var(--text-muted)]' }} mt-0.5">
                        {{ $rekapPenjemputan['tanpa_foto'] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-2 text-xs pt-1">
            <p class="text-[11px] font-semibold uppercase tracking-wide" style="color: var(--text-secondary);">
                Realisasi Penjemputan ({{ $rekapPenjemputan['total_pulang'] }} Pulang)
            </p>
            <div class="flex items-center justify-between py-1 border-b" style="border-color: var(--border-color);">
                <span style="color: var(--text-secondary);">Oleh Orang Tua</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapPenjemputan['oleh_orangtua'] }}x</span>
            </div>
            <div class="flex items-center justify-between py-1">
                <span style="color: var(--text-secondary);">Oleh Penjemput Resmi</span>
                <span class="font-bold" style="color: var(--text-primary);">{{ $rekapPenjemputan['oleh_penjemput_resmi'] }}x</span>
            </div>
        </div>
    </div>

</div>
