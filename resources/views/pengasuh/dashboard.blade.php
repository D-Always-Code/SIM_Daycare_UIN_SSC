@extends('layouts.pengasuh')

@section('title', 'Dashboard Pengasuh — Daycare UIN SSC')
@section('page-title', 'Dashboard Pengasuh')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Header Sapaan Pengasuh --}}
    @php
        $hour = \Carbon\Carbon::now()->format('H');
        $salam = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
         style="border-color: var(--border-color);">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                    {{ $salam }}, {{ $currentPengasuh->name }}
                </h1>
                <x-ui.badge variant="primary">
                    {{ $kelompok ? $kelompok->nama_kelompok : 'Pengasuh Utama' }}
                </x-ui.badge>
                @if($kelompok)
                    <span class="text-xs px-2.5 py-0.5 rounded-md font-medium border"
                          style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-secondary);">
                        {{ $kelompok->rentang_usia }}
                    </span>
                @endif
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                {{ $today->translatedFormat('l, d F Y') }} • Mengampu <strong>{{ $totalAnakTanggungJawab }} anak asuh</strong> hari ini.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('pengasuh.kehadiran.index') }}">
                <x-ui.button variant="secondary" size="sm">
                    Presensi Kehadiran
                </x-ui.button>
            </a>
            <a href="{{ route('pengasuh.aktivitas.index') }}">
                <x-ui.button variant="primary" size="sm">
                    Aktivitas & Foto →
                </x-ui.button>
            </a>
        </div>
    </div>

    {{-- 2. 4 Stat Metric Cards Operasional Hari Ini --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('pengasuh.anak.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Daftar Anak">
            <x-ui.stat-card
                title="Anak Tanggung Jawab"
                value="{{ $totalAnakTanggungJawab }} Anak"
                :subtitle="$kelompok ? $kelompok->nama_kelompok : 'Semua Kelompok'"
            />
        </a>

        <a href="{{ route('pengasuh.kehadiran.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Presensi Kehadiran">
            <x-ui.stat-card
                title="Kehadiran Hari Ini"
                value="{{ $anakHadir }} / {{ $totalAnakTanggungJawab }}"
                :subtitle="'Belum hadir: ' . max(0, $anakBelumHadir) . ' anak'"
            />
        </a>

        <a href="{{ route('pengasuh.aktivitas.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Aktivitas & Foto">
            <x-ui.stat-card
                title="Dokumentasi Foto"
                value="{{ $totalFotoKegiatan }} Foto"
                :subtitle="'Target: ' . ($totalAnakTanggungJawab * 2) . ' foto/hari'"
            />
        </a>

        <a href="{{ route('pengasuh.penjemputan.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Halaman Penjemputan">
            <x-ui.stat-card
                title="Status Kepulangan"
                value="{{ $anakSudahPulang }} / {{ $anakHadir }}"
                :subtitle="'Masih di daycare: ' . $anakBelumPulang . ' anak'"
            />
        </a>
    </div>

    {{-- 3. Ringkasan Operasional Hari Ini (2 Kolom Lapang) --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold" style="color: var(--text-primary);">
                Ringkasan Operasional Hari Ini
            </h2>
            <span class="text-xs" style="color: var(--text-muted);">
                Klik tombol di bawah kartu untuk membuka halaman terkait
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- 1. Ringkasan Makan --}}
            <x-ui.card class="h-full flex flex-col justify-between transition-shadow hover:shadow-xs">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Konsumsi Makan
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Pemantauan 3 sesi harian</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $makanLogs->count() }} Log</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Snack Pagi (09:00 WIB)</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $makanPagiCount }} / {{ $anakHadir }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Makan Siang (11:30 WIB)</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $makanSiangCount }} / {{ $anakHadir }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Snack Sore (14:30 WIB)</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $makanSoreCount }} / {{ $anakHadir }} Anak
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t" style="border-color: var(--border-color);">
                    <a href="{{ route('pengasuh.makan.index') }}"
                       class="w-full inline-flex items-center justify-between px-3.5 py-2 rounded-lg text-xs font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity">
                        <span>Kelola Makan & Porsi</span>
                        <span>→</span>
                    </a>
                </div>
            </x-ui.card>

            {{-- 2. Ringkasan Tidur Siang --}}
            <x-ui.card class="h-full flex flex-col justify-between transition-shadow hover:shadow-xs">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Tidur Siang
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Jadwal 12:15 – 14:00 WIB</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $anakSudahTidurCount }} / {{ $anakHadir }}</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Sudah Istirahat</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $anakSudahTidurCount }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Belum / Terjadwal</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ max(0, $anakHadir - $anakSudahTidurCount) }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Target Durasi</span>
                            <span class="font-semibold" style="color: var(--text-primary);">60 – 90 Menit</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t" style="border-color: var(--border-color);">
                    <a href="{{ route('pengasuh.tidur.index') }}"
                       class="w-full inline-flex items-center justify-between px-3.5 py-2 rounded-lg text-xs font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity">
                        <span>Kelola Tidur Siang</span>
                        <span>→</span>
                    </a>
                </div>
            </x-ui.card>

            {{-- 3. Ringkasan Kondisi & Kesehatan --}}
            <x-ui.card class="h-full flex flex-col justify-between transition-shadow hover:shadow-xs">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Kondisi & Kesehatan Anak
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Pemantauan suhu & fisik</p>
                        </div>
                        @if($anakPerluPerhatian->isNotEmpty())
                            <x-ui.badge variant="danger" size="sm">{{ $anakPerluPerhatian->count() }} Perhatian</x-ui.badge>
                        @else
                            <x-ui.badge variant="success" size="sm">Semua Sehat</x-ui.badge>
                        @endif
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Anak Sehat Ceria</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ max(0, $anakHadir - $anakPerluPerhatian->count()) }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Observasi Khusus</span>
                            <span class="font-semibold {{ $anakPerluPerhatian->count() > 0 ? 'text-rose-600' : '' }}" @if($anakPerluPerhatian->count() === 0) style="color: var(--text-primary);" @endif>
                                {{ $anakPerluPerhatian->count() }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Standar Suhu Normal</span>
                            <span class="font-semibold" style="color: var(--text-primary);">&lt; 37.5°C</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t" style="border-color: var(--border-color);">
                    <a href="{{ route('pengasuh.kondisi.index') }}"
                       class="w-full inline-flex items-center justify-between px-3.5 py-2 rounded-lg text-xs font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity">
                        <span>Cek Suhu & Kondisi</span>
                        <span>→</span>
                    </a>
                </div>
            </x-ui.card>

            {{-- 4. Ringkasan Penjemputan --}}
            <x-ui.card class="h-full flex flex-col justify-between transition-shadow hover:shadow-xs">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Penjemputan Sore
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Mulai 16:00 (Maks. 18:00 WIB)</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $anakSudahPulang }} / {{ $anakHadir }}</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Masih di Daycare</span>
                            <span class="font-semibold" style="color: var(--text-primary);">
                                {{ $anakBelumPulang }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Sudah Dijemput</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $anakSudahPulang }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Verifikasi Penjemput</span>
                            <span class="font-semibold" style="color: var(--text-primary);">Wajib Resmi</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t" style="border-color: var(--border-color);">
                    <a href="{{ route('pengasuh.penjemputan.index') }}"
                       class="w-full inline-flex items-center justify-between px-3.5 py-2 rounded-lg text-xs font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity">
                        <span>Buka Penjemputan</span>
                        <span>→</span>
                    </a>
                </div>
            </x-ui.card>
        </div>
    </div>

    {{-- 4. Daftar Anak Tanggung Jawab --}}
    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold" style="color: var(--text-primary);">
                    Anak Tanggung Jawab
                    @if($kelompok)
                        — {{ $kelompok->nama_kelompok }}
                    @endif
                </h2>
                <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                    Pemantauan harian • {{ $anakHadir }} dari {{ $totalAnakTanggungJawab }} anak hadir hari ini
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.badge variant="neutral">{{ $totalAnakTanggungJawab }} Anak</x-ui.badge>
                <x-ui.badge variant="success">{{ $anakHadir }} Hadir</x-ui.badge>
            </div>
        </div>

        @if($anakList->isEmpty())
            <x-ui.empty-state
                title="Belum Ada Anak Asuh yang Diploting"
                description="Admin belum memploting anak asuh ke akun Anda. Silakan hubungi Admin Daycare untuk penugasan anak asuh."
            />
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($anakList as $anak)
                    @php
                        $foto = $anak->jumlah_foto;
                        $suhu = $anak->ringkasan_kondisi->detail['suhu'] ?? null;
                        $porsi = $anak->ringkasan_makan->detail['porsi'] ?? null;
                        $durasi = $anak->ringkasan_tidur->detail['durasi'] ?? null;
                    @endphp
                    <x-ui.profile-card
                        :title="$anak->nama_lengkap"
                        :avatarName="$anak->nama_lengkap"
                        :avatarUrl="$anak->foto_url"
                        avatarSize="md"
                    >
                        <x-slot name="subtitleSlot">
                            <span class="text-xs font-medium block mt-0.5 truncate" style="color: var(--text-secondary);">
                                {{ $anak->usia }} • {{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </x-slot>

                        <x-slot name="actions">
                            @if($anak->status_presensi === 'hadir')
                                @if($anak->jam_pulang)
                                    <x-ui.badge variant="neutral" size="sm">Pulang</x-ui.badge>
                                @else
                                    <x-ui.badge variant="success" size="sm">Hadir</x-ui.badge>
                                @endif
                            @elseif(in_array($anak->status_presensi, ['sakit', 'izin']))
                                <x-ui.badge variant="warning" size="sm">{{ ucfirst($anak->status_presensi) }}</x-ui.badge>
                            @elseif($anak->status_presensi === 'alpa')
                                <x-ui.badge variant="danger" size="sm">Alpa</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral" size="sm">Belum Datang</x-ui.badge>
                            @endif
                        </x-slot>

                        {{-- Info Panel: operasional harian ringkas --}}
                        <div class="p-3 rounded-lg border space-y-2 text-xs" style="background-color: var(--bg-app); border-color: var(--border-color);">
                            <div class="flex items-center justify-between gap-2">
                                <span style="color: var(--text-muted);">Presensi</span>
                                <span class="font-medium font-mono" style="color: var(--text-primary);">
                                    @if($anak->status_presensi === 'hadir')
                                        {{ $anak->jam_masuk ? \Carbon\Carbon::parse($anak->jam_masuk)->format('H:i') : '-' }} WIB
                                        @if($anak->jam_pulang)
                                            • Pulang {{ \Carbon\Carbon::parse($anak->jam_pulang)->format('H:i') }}
                                        @endif
                                    @else
                                        <span style="color: var(--text-muted);">—</span>
                                    @endif
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span style="color: var(--text-muted);">Makan</span>
                                @if($anak->ringkasan_makan)
                                    <span class="font-medium truncate max-w-[180px]" style="color: var(--text-primary);" title="{{ $anak->ringkasan_makan->judul }} • {{ $porsi }}">
                                        {{ $anak->ringkasan_makan->judul }} • {{ $porsi }}
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">Belum dicatat</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span style="color: var(--text-muted);">Tidur Siang</span>
                                @if($anak->ringkasan_tidur)
                                    <span class="font-medium" style="color: var(--text-primary);">
                                        {{ $durasi ?? 'Sedang tidur' }}
                                    </span>
                                @else
                                    <span style="color: var(--text-muted);">Belum tidur</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span style="color: var(--text-muted);">Kondisi</span>
                                @if($anak->ringkasan_kondisi)
                                    <span class="font-medium {{ $suhu && (float)$suhu >= 37.5 ? 'text-rose-600' : '' }}" @if(!$suhu || (float)$suhu < 37.5) style="color: var(--text-primary);" @endif>
                                        {{ $anak->ringkasan_kondisi->judul }}{{ $suhu ? ' • ' . $suhu . '°C' : '' }}
                                    </span>
                                @else
                                    <span class="font-medium" style="color: var(--text-primary);">Normal</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-1.5 border-t" style="border-color: var(--border-color);">
                                <span style="color: var(--text-muted);">Foto Dokumentasi</span>
                                <span class="font-mono font-semibold {{ $foto >= 2 ? 'text-emerald-600 dark:text-emerald-400' : '' }}" @if($foto < 2) style="color: var(--text-primary);" @endif>
                                    {{ $foto }} / 2 Foto
                                </span>
                            </div>
                        </div>

                        <x-slot name="footer">
                            <div class="flex items-center justify-between w-full gap-2">
                                <span class="text-xs truncate" style="color: var(--text-muted);">
                                    Ortu: <strong style="color: var(--text-secondary);">{{ $anak->orangtua->name ?? '—' }}</strong>
                                </span>
                                <div class="shrink-0">
                                    @if(in_array($anak->status_presensi, ['alpa', 'izin', 'sakit']))
                                        <span class="text-[11px] font-medium italic px-2.5 py-1 rounded-lg border"
                                              style="border-color: var(--border-color); color: var(--text-muted);">
                                            Tidak Hadir ({{ ucfirst($anak->status_presensi) }})
                                        </span>
                                    @elseif($anak->status_presensi !== 'hadir')
                                        <x-ui.button variant="secondary" size="sm" class="!px-3 !py-1 !text-xs !h-8 cursor-pointer"
                                            onclick="quickCheckin('{{ $anak->id }}', '{{ $anak->nama_lengkap }}')">
                                            Check-in
                                        </x-ui.button>
                                    @else
                                        <a href="{{ route('pengasuh.aktivitas.index', ['anak_id' => $anak->id]) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[var(--primary)] text-white hover:opacity-90 transition-opacity">
                                            <span>+ Aktivitas</span>
                                            <span>→</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </x-slot>
                    </x-ui.profile-card>
                @endforeach
            </div>
        @endif
    </div>

    {{-- 5. Dua Kolom Bawah: Log Aktivitas Terbaru & Jadwal Operasional --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Kolom Kiri (7 Kolom): Log Aktivitas & Dokumentasi Terbaru Hari Ini --}}
        <div class="lg:col-span-7">
            <x-ui.card>
                <div class="flex items-center justify-between pb-3 border-b mb-4" style="border-color: var(--border-color);">
                    <div>
                        <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                            Log Aktivitas & Dokumentasi Terbaru
                        </h3>
                        <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                            Aktivitas hari ini yang telah dicatat untuk anak asuh Anda
                        </p>
                    </div>
                    <a href="{{ route('pengasuh.aktivitas.index') }}" class="text-xs font-semibold text-[var(--primary)] hover:underline shrink-0">
                        Semua Aktivitas →
                    </a>
                </div>

                @if($aktivitasTerbaru->isEmpty())
                    <div class="p-6 rounded-xl border border-dashed text-center"
                         style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Aktivitas Tercatat Hari Ini</p>
                        <p class="text-xs mt-1" style="color: var(--text-muted);">
                            Gunakan tombol aksi pada kartu anak atau buka menu Aktivitas untuk mencatat perkembangan.
                        </p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($aktivitasTerbaru as $log)
                            <div class="p-3.5 rounded-xl border flex items-start gap-3"
                                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                                @if(!empty($log->foto_url) || !empty($log->foto))
                                    @php
                                        $rawFoto = $log->foto_url ?? $log->foto;
                                        $imgSrc = str_starts_with($rawFoto, 'uploads/') ? asset($rawFoto) : asset('storage/' . $rawFoto);
                                    @endphp
                                    <img src="{{ $imgSrc }}"
                                         alt="Foto Kegiatan"
                                         class="w-12 h-12 rounded-lg object-cover border shrink-0"
                                         style="border-color: var(--border-color);" />
                                @endif

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="text-xs font-bold truncate" style="color: var(--text-primary);">
                                                {{ $log->judul }}
                                            </span>
                                            <x-ui.badge variant="neutral" size="sm">{{ ucfirst($log->kategori) }}</x-ui.badge>
                                        </div>
                                        <span class="text-xs font-mono shrink-0" style="color: var(--text-muted);">
                                            {{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->format('H:i') : '' }} WIB
                                        </span>
                                    </div>

                                    <p class="text-xs mt-1 line-clamp-2" style="color: var(--text-secondary);">
                                        {{ $log->deskripsi ?? 'Tidak ada catatan detail.' }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-2 mt-2 text-xs" style="color: var(--text-muted);">
                                        <span>Anak: <strong style="color: var(--text-secondary);">{{ $log->anak?->nama_lengkap ?? 'Anak Binaan' }}</strong></span>
                                        @if(!empty($log->detail))
                                            @if(isset($log->detail['porsi']))
                                                <span>• Porsi: <strong style="color: var(--text-secondary);">{{ $log->detail['porsi'] }}</strong></span>
                                            @elseif(isset($log->detail['durasi']))
                                                <span>• Durasi: <strong style="color: var(--text-secondary);">{{ $log->detail['durasi'] }}</strong></span>
                                            @elseif(isset($log->detail['suhu']))
                                                <span>• Suhu: <strong style="color: var(--text-secondary);">{{ $log->detail['suhu'] }}°C</strong></span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Kolom Kanan (5 Kolom): Jadwal Rutinitas Daycare --}}
        <div class="lg:col-span-5">
            <x-ui.card>
                <div class="pb-3 border-b mb-4" style="border-color: var(--border-color);">
                    <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                        Jadwal Rutinitas Daycare
                    </h3>
                    <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                        Panduan waktu operasional harian anak
                    </p>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            07:00
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Kedatangan & Check-in</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Cek suhu awal & catat kondisi anak.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            09:00
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Snack Pagi</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Pantau porsi & nafsu makan ananda.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            10:00
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Aktivitas Stimulasi & Foto</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Dokumentasi minimal 2 foto/anak/hari.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            11:30
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Makan Siang & Kebersihan</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Cuci tangan, makan siang, ganti pakaian.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            12:15
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Tidur Siang (Rest Time)</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Catat jam mulai tidur & durasi istirahat.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border shrink-0"
                              style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            16:00
                        </span>
                        <div>
                            <p class="font-semibold" style="color: var(--text-primary);">Penjemputan Kepulangan</p>
                            <p class="mt-0.5" style="color: var(--text-muted);">Penjemputan mulai 16:00 (Maks. 18:00 WIB).</p>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

</div>

{{-- MODAL CHECK-IN CEPAT --}}
<x-ui.modal id="modal-quick-checkin" title="Check-in Kehadiran Anak" maxWidth="sm">
    <form id="form-quick-checkin" method="POST" action="{{ route('pengasuh.kehadiran.checkin') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $today->format('Y-m-d') }}">

        <x-ui.select label="Pilih Anak" name="anak_id" id="checkin_anak_id" required>
            <option value="">-- Pilih Anak --</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Waktu Datang"
            name="jam_masuk"
            type="time"
            min="07:00"
            max="18:00"
            value="{{ \Carbon\Carbon::now()->format('H:i') }}"
            required
        />

        <x-ui.input
            label="Catatan Pengantar / Orang Tua"
            name="catatan"
            placeholder="Contoh: Diantar oleh Ibu, bawa obat sirup"
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-quick-checkin')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-quick-checkin">
            Simpan Presensi
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL CATAT MAKAN --}}
<x-ui.modal id="modal-quick-makan" title="Catat Konsumsi Makan Anak" maxWidth="sm">
    <form id="form-quick-makan" method="POST" action="{{ route('pengasuh.makan.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $today->format('Y-m-d') }}">

        <x-ui.select label="Pilih Anak" name="anak_id" required>
            <option value="">-- Pilih Anak --</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }}</option>
            @endforeach
        </x-ui.select>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.select label="Sesi Makan" name="sesi" required>
                <option value="Pagi">Pagi (08:30)</option>
                <option value="Siang" selected>Siang (11:30)</option>
                <option value="Sore">Sore (15:00)</option>
            </x-ui.select>

            <x-ui.select label="Porsi Dimakan" name="porsi" required>
                <option value="Habis" selected>Habis (100%)</option>
                <option value="Setengah">Setengah (50%)</option>
                <option value="Tidak Makan">Tidak Makan</option>
            </x-ui.select>
        </div>

        <x-ui.input
            label="Menu Makanan"
            name="menu"
            value="Nasi, Sayur Sop, & Ayam Panggang"
            placeholder="Contoh: Nasi, Sop Sayur, Ayam"
            required
        />

        <x-ui.input
            label="Catatan Tambahan"
            name="catatan"
            placeholder="Contoh: Makan lahap dan habis tak bersisa"
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-quick-makan')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-quick-makan">
            Simpan Catatan Makan
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL CATAT TIDUR SIANG --}}
<x-ui.modal id="modal-quick-tidur" title="Catat Tidur Siang Anak" maxWidth="sm">
    <form id="form-quick-tidur" method="POST" action="{{ route('pengasuh.tidur.mulai') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $today->format('Y-m-d') }}">

        <x-ui.select label="Pilih Anak" name="anak_id" required>
            <option value="">-- Pilih Anak --</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.input
            label="Jam Mulai Tidur"
            name="jam_mulai"
            type="time"
            value="12:15"
            required
        />

        <x-ui.input
            label="Catatan Istirahat"
            name="catatan"
            value="Tidur tenang setelah minum susu"
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-quick-tidur')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-quick-tidur">
            Mulai Tidur Siang
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL CATAT KONDISI CEPAT --}}
<x-ui.modal id="modal-quick-kondisi" title="Catat Kondisi / Cek Suhu Anak" maxWidth="sm">
    <form id="form-quick-kondisi" method="POST" action="{{ route('pengasuh.kondisi.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $today->format('Y-m-d') }}">

        <x-ui.select label="Pilih Anak Binaan" name="anak_id" required>
            <option value="">-- Pilih Anak --</option>
            @foreach($anakList as $a)
                <option value="{{ $a->id }}">{{ $a->nama_lengkap }}</option>
            @endforeach
        </x-ui.select>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.input
                label="Waktu Cek"
                name="waktu"
                type="time"
                value="{{ \Carbon\Carbon::now()->format('H:i') }}"
                required
            />
            <x-ui.input
                label="Suhu (°C)"
                name="suhu"
                type="number"
                step="0.1"
                value="36.5"
                required
            />
        </div>

        <x-ui.select label="Kondisi Fisik" name="kondisi" required>
            <option value="Sehat" selected>🟢 Sehat Ceria</option>
            <option value="Kurang Sehat">🟡 Kurang Sehat</option>
            <option value="Demam">🌡️ Demam</option>
            <option value="Batuk">😷 Batuk / Pilek</option>
            <option value="Rewel">🥺 Rewel</option>
            <option value="Lainnya">📝 Lainnya</option>
        </x-ui.select>

        <x-ui.select label="Status Tindak Lanjut" name="status_penanganan" required>
            <option value="normal" selected>Aktivitas Normal</option>
            <option value="dalam_observasi">Dalam Observasi UKS</option>
            <option value="perlu_dijemput">🚨 Perlu Dijemput Segera</option>
        </x-ui.select>

        <x-ui.input
            label="Tindakan / Catatan"
            name="tindakan"
            value="Kondisi anak aktif dan bermain normal."
            required
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-quick-kondisi')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-quick-kondisi" class="!bg-rose-500 hover:!bg-rose-600">
            Simpan Kondisi
        </x-ui.button>
    </x-slot>
</x-ui.modal>

<script>
    function quickCheckin(anakId, namaAnak) {
        const select = document.getElementById('checkin_anak_id');
        if (select) {
            select.value = anakId;
        }
        openModal('modal-quick-checkin');
    }
</script>
@endsection
