@extends('layouts.app')

@section('title', 'Dashboard Admin — Daycare UIN SSC')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Page Header Sapaan & Quick Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
         style="border-color: var(--border-color);">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                    Dashboard Operasional Admin
                </h1>
                <x-ui.badge variant="success" dot>Sistem Aktif</x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                {{ $today->translatedFormat('l, d F Y') }} • Monitoring komprehensif seluruh operasional Daycare UIN SSC
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.anak.index') }}" class="inline-flex">
                <x-ui.button variant="secondary" size="sm">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Kelola Semua Anak
                </x-ui.button>
            </a>
            <x-ui.button variant="primary" size="sm" onclick="openModal('modal-add-anak')">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Data Anak
            </x-ui.button>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <x-ui.alert type="success" dismissible="true">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    @if($errors->any())
        <x-ui.alert type="danger" dismissible="true" title="Terjadi Kesalahan Input">
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    {{-- Banner Notifikasi Darurat Jika Ada Anak Perlu Dijemput Segera --}}
    @if($anakPerluDijemputCount > 0)
        <div class="p-4 rounded-xl border flex items-center justify-between gap-3 bg-rose-50 dark:bg-rose-950/30 border-rose-200 dark:border-rose-900/50">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-600 animate-ping"></span>
                <div>
                    <h4 class="text-xs font-bold text-rose-900 dark:text-rose-200">
                        Perhatian Medis: {{ $anakPerluDijemputCount }} Anak Memerlukan Penjemputan Segera
                    </h4>
                    <p class="text-xs text-rose-700 dark:text-rose-300 mt-0.5">
                        Terdapat laporan kondisi kesehatan (demam/sakit) yang meminta orang tua untuk segera menjemput ananda.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.kondisi.index') }}" class="shrink-0">
                <x-ui.button variant="danger" size="sm" class="!text-xs !py-1 !px-3">
                    Lihat Pemantauan Medis
                </x-ui.button>
            </a>
        </div>
    @endif

    {{-- 2. 4 Stat Metric Cards Utama --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.anak.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Data Anak">
            <x-ui.stat-card
                title="Total Anak Aktif"
                :value="$totalAnakAktif . ' Anak'"
            />
        </a>

        <a href="{{ route('admin.kehadiran.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Presensi Hari Ini">
            <x-ui.stat-card
                title="Kehadiran Hari Ini"
                :value="$kehadiranHariIni . ' / ' . $totalAnakAktif"
            />
        </a>

        <a href="{{ route('admin.kelompok.index') }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Kapasitas Kelompok">
            <x-ui.stat-card
                title="Kapasitas Kelompok"
                :value="$totalAnakAktif . ' / ' . ($totalKapasitas > 0 ? $totalKapasitas : '—') . ' Kuota'"
            />
        </a>

        <a href="{{ route('admin.pendaftaran.index', ['status' => 'menunggu']) }}" class="block transition-transform hover:-translate-y-0.5" title="Buka Pendaftaran Masuk">
            <x-ui.stat-card
                title="Pendaftaran Baru"
                :value="$pendaftaranMenunggu . ' Menunggu'"
            />
        </a>
    </div>

    {{-- 3. Ringkasan Operasional Daycare Hari Ini (2x2 Grid Lapang) --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold" style="color: var(--text-primary);">
                Ringkasan Operasional Hari Ini
            </h2>
            <span class="text-xs" style="color: var(--text-muted);">
                Sintesis seluruh modul operasional daycare
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- 1. Presensi & Kepulangan --}}
            <a href="{{ route('admin.kehadiran.index') }}" class="block group">
                <x-ui.card class="h-full transition-shadow hover:shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold group-hover:text-[var(--primary)] transition-colors" style="color: var(--text-primary);">
                                Presensi & Kepulangan
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Status kedatangan & kepulangan hari ini</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $kehadiranHariIni }} / {{ $totalAnakAktif }} Hadir</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Hadir di Daycare</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $kehadiranHariIni }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Sudah Dijemput / Pulang</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $pulangHariIni }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Belum Check-in</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $belumHadirHariIni }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Izin / Sakit</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $sakitIzinHariIni }} Anak</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs font-semibold text-[var(--primary)]" style="border-color: var(--border-color);">
                        <span>Buka Presensi Kehadiran</span>
                        <span>→</span>
                    </div>
                </x-ui.card>
            </a>

            {{-- 2. Kondisi Kesehatan & Medis --}}
            <a href="{{ route('admin.kondisi.index') }}" class="block group">
                <x-ui.card class="h-full transition-shadow hover:shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold group-hover:text-[var(--primary)] transition-colors" style="color: var(--text-primary);">
                                Kondisi Kesehatan Anak
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Pemantauan suhu & keluhan fisik anak</p>
                        </div>
                        @if($anakPerluDijemputCount > 0)
                            <x-ui.badge variant="danger" size="sm">{{ $anakPerluDijemputCount }} Perlu Dijemput</x-ui.badge>
                        @elseif($anakKurangSehatCount > 0)
                            <x-ui.badge variant="warning" size="sm">{{ $anakKurangSehatCount }} Observasi</x-ui.badge>
                        @else
                            <x-ui.badge variant="success" size="sm">Kondisi Prima</x-ui.badge>
                        @endif
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Kondisi Sehat Ceria</span>
                            <span class="font-semibold" style="color: var(--text-primary);">{{ $anakSehatCount }} Anak</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Perlu Perhatian / Demam</span>
                            <span class="font-semibold {{ $anakKurangSehatCount > 0 ? 'text-amber-600' : '' }}" @if($anakKurangSehatCount === 0) style="color: var(--text-primary);" @endif>
                                {{ $anakKurangSehatCount }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Perlu Penjemputan Segera</span>
                            <span class="font-semibold {{ $anakPerluDijemputCount > 0 ? 'text-rose-600 font-bold' : '' }}" @if($anakPerluDijemputCount === 0) style="color: var(--text-primary);" @endif>
                                {{ $anakPerluDijemputCount }} Anak
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span style="color: var(--text-secondary);">Batas Suhu Waspada</span>
                            <span class="font-semibold" style="color: var(--text-primary);">&ge; 37.5°C</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs font-semibold text-[var(--primary)]" style="border-color: var(--border-color);">
                        <span>Buka Pemantauan Kesehatan</span>
                        <span>→</span>
                    </div>
                </x-ui.card>
            </a>

            {{-- 3. Menu Makan Hari Ini --}}
            <a href="{{ route('admin.menu-makan.index') }}" class="block group">
                <x-ui.card class="h-full transition-shadow hover:shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold group-hover:text-[var(--primary)] transition-colors" style="color: var(--text-primary);">
                                Menu Makan Hari Ini ({{ ucfirst($hariIni) }})
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Asupan gizi terencana 3 sesi harian</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $menuHariIni->count() }} Sesi Terjadwal</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Pagi (Snack/Susu)</span>
                            <span class="font-semibold truncate text-right" style="color: var(--text-primary);">
                                {{ $menuPagi ? $menuPagi->nama_menu : 'Belum diatur' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Makan Siang</span>
                            <span class="font-semibold truncate text-right" style="color: var(--text-primary);">
                                {{ $menuSiang ? $menuSiang->nama_menu : 'Belum diatur' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Snack Sore</span>
                            <span class="font-semibold truncate text-right" style="color: var(--text-primary);">
                                {{ $menuSore ? $menuSore->nama_menu : 'Belum diatur' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs font-semibold text-[var(--primary)]" style="border-color: var(--border-color);">
                        <span>Kelola Menu Makan Mingguan</span>
                        <span>→</span>
                    </div>
                </x-ui.card>
            </a>

            {{-- 4. Kurikulum & Jadwal Pembelajaran --}}
            <a href="{{ route('admin.pembelajaran.index') }}" class="block group">
                <x-ui.card class="h-full transition-shadow hover:shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div>
                            <h3 class="text-sm font-bold group-hover:text-[var(--primary)] transition-colors" style="color: var(--text-primary);">
                                Kurikulum & Belajar ({{ ucfirst($hariIni) }})
                            </h3>
                            <p class="text-xs mt-0.5" style="color: var(--text-muted);">Tema pembelajaran & agenda harian</p>
                        </div>
                        <x-ui.badge variant="neutral" size="sm">{{ $jadwalHariIni->count() }} Sesi Belajar</x-ui.badge>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Topik Tema Aktif</span>
                            <span class="font-semibold truncate text-right" style="color: var(--text-primary);">
                                {{ $topikAktif ? $topikAktif->judul . ' (Smt ' . $topikAktif->semester . ')' : 'Belum ada topik aktif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Jadwal Hari Ini</span>
                            <span class="font-semibold truncate text-right" style="color: var(--text-primary);">
                                @if($jadwalHariIni->isNotEmpty())
                                    {{ $jadwalHariIni->first()->waktu }} • {{ $jadwalHariIni->first()->aktivitas }}
                                @else
                                    Belum ada jadwal hari ini
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span style="color: var(--text-secondary);">Sasaran Kelompok</span>
                            <span class="font-semibold" style="color: var(--text-primary);">Semua Kelompok Usia</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs font-semibold text-[var(--primary)]" style="border-color: var(--border-color);">
                        <span>Kelola Jadwal & Topik Belajar</span>
                        <span>→</span>
                    </div>
                </x-ui.card>
            </a>
        </div>
    </div>

    {{-- 4. Dua Kolom: Status Kelompok & Pendaftaran Menunggu Verifikasi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Kolom Kiri (7 Kolom): Status Kelompok & Rasio Kuota Kelas --}}
        <div class="lg:col-span-7">
            <x-ui.card>
                <div class="flex items-center justify-between pb-3 border-b mb-4" style="border-color: var(--border-color);">
                    <div>
                        <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                            Kelompok & Kuota Kelas
                        </h3>
                        <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                            Daya tampung kelas dan plotting pengasuh utama
                        </p>
                    </div>
                    <a href="{{ route('admin.kelompok.index') }}" class="text-xs font-semibold text-[var(--primary)] hover:underline">
                        Kelola Kelompok →
                    </a>
                </div>

                @if($kelompoks->isEmpty())
                    <div class="p-6 text-center rounded-xl border border-dashed" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Data Kelompok</p>
                        <p class="text-xs mt-1" style="color: var(--text-muted);">Silakan tambahkan kelompok usia terlebih dahulu.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($kelompoks as $k)
                            @php
                                $percent = $k->kapasitas > 0 ? min(100, round(($k->anaks_count / $k->kapasitas) * 100)) : 0;
                            @endphp
                            <div class="p-3.5 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-xs font-bold" style="color: var(--text-primary);">
                                                {{ $k->nama_kelompok }}
                                            </h4>
                                            <span class="text-[11px] px-2 py-0.5 rounded border" style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-secondary);">
                                                {{ $k->rentang_usia }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] mt-1" style="color: var(--text-muted);">
                                            Pengasuh Utama: <strong style="color: var(--text-secondary);">{{ $k->pengasuhUtama->name ?? 'Belum Ditentukan' }}</strong>
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-xs font-bold font-mono" style="color: var(--text-primary);">
                                            {{ $k->anaks_count }} / {{ $k->kapasitas }} Anak
                                        </span>
                                        <span class="text-[11px] block mt-0.5" style="color: var(--text-muted);">
                                            {{ $percent }}% Terisi
                                        </span>
                                    </div>
                                </div>

                                {{-- Progress Bar Keterisian Kuota --}}
                                <div class="w-full bg-slate-200 dark:bg-slate-700 h-2 rounded-full overflow-hidden mt-2.5">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $percent >= 100 ? 'bg-rose-500' : ($percent >= 80 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                         style="width: {{ $percent }}%;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Kolom Kanan (5 Kolom): Berkas Pendaftaran Terbaru --}}
        <div class="lg:col-span-5">
            <x-ui.card>
                <div class="flex items-center justify-between pb-3 border-b mb-4" style="border-color: var(--border-color);">
                    <div>
                        <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                            Pendaftaran Masuk Terbaru
                        </h3>
                        <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                            Pengajuan pendaftaran calon anak asuh
                        </p>
                    </div>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="text-xs font-semibold text-[var(--primary)] hover:underline">
                        Semua Berkas →
                    </a>
                </div>

                @if($pendaftaranTerbaru->isEmpty())
                    <div class="p-6 text-center rounded-xl border border-dashed" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Berkas Pendaftaran</p>
                        <p class="text-xs mt-1" style="color: var(--text-muted);">Pendaftaran dari orang tua akan tampil di sini.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($pendaftaranTerbaru as $p)
                            @php
                                $statusVariant = match($p->status) {
                                    'diterima' => 'success',
                                    'ditolak'  => 'danger',
                                    default    => 'warning',
                                };
                            @endphp
                            <div class="p-3 rounded-xl border flex items-center justify-between gap-3"
                                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold truncate" style="color: var(--text-primary);">
                                        {{ $p->anak->nama_lengkap ?? 'Calon Anak' }}
                                    </h4>
                                    <p class="text-[11px] mt-0.5 truncate" style="color: var(--text-muted);">
                                        Orang Tua: <span style="color: var(--text-secondary);">{{ $p->orangtua->name ?? 'Orang Tua' }}</span>
                                    </p>
                                    <span class="text-[10px] block mt-0.5 font-mono" style="color: var(--text-muted);">
                                        {{ $p->tanggal_daftar ? $p->tanggal_daftar->translatedFormat('d M Y') : $p->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <div class="shrink-0 text-right">
                                    <x-ui.badge :variant="$statusVariant" size="sm">
                                        {{ ucfirst($p->status) }}
                                    </x-ui.badge>
                                    <a href="{{ route('admin.pendaftaran.index', ['status' => $p->status]) }}" class="block mt-1 text-[11px] text-[var(--primary)] hover:underline font-semibold">
                                        Verifikasi →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>

    {{-- 5. Log Aktivitas & Dokumentasi Terbaru Hari Ini --}}
    @if($aktivitasTerbaru->isNotEmpty())
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold" style="color: var(--text-primary);">
                        Log Aktivitas & Dokumentasi Terbaru Hari Ini
                    </h2>
                    <p class="text-xs mt-0.5" style="color: var(--text-muted);">
                        Catatan harian dan dokumentasi foto realtime dari pengasuh
                    </p>
                </div>
                <a href="{{ route('admin.aktivitas.index') }}" class="text-xs font-semibold text-[var(--primary)] hover:underline">
                    Semua Aktivitas →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($aktivitasTerbaru as $log)
                    <div class="p-3.5 rounded-xl border flex items-start gap-3 transition-shadow hover:shadow-xs"
                         style="background-color: var(--bg-surface); border-color: var(--border-color);">
                        @if(!empty($log->foto_url) || !empty($log->foto))
                            <img src="{{ asset('storage/' . ($log->foto_url ?? $log->foto)) }}"
                                 alt="Foto Kegiatan"
                                 class="w-12 h-12 rounded-lg object-cover border shrink-0"
                                 style="border-color: var(--border-color);" />
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1.5">
                                <span class="text-xs font-bold truncate" style="color: var(--text-primary);">
                                    {{ $log->judul }}
                                </span>
                                <x-ui.badge variant="neutral" size="sm">{{ ucfirst($log->kategori) }}</x-ui.badge>
                            </div>

                            <p class="text-xs mt-1 line-clamp-1" style="color: var(--text-secondary);">
                                {{ $log->deskripsi ?? 'Tidak ada catatan detail.' }}
                            </p>

                            <div class="flex items-center justify-between text-[11px] mt-2 pt-2 border-t" style="border-color: var(--border-color); color: var(--text-muted);">
                                <span class="truncate">Anak: <strong style="color: var(--text-secondary);">{{ $log->anak?->nama_lengkap ?? '-' }}</strong></span>
                                <span class="font-mono shrink-0 ml-1">
                                    {{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->format('H:i') : '' }} WIB
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- 6. Tabel Data Seluruh Anak Terdaftar --}}
    <x-ui.card :padding="false">
        {{-- Toolbar --}}
        <div class="p-4 sm:p-5 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-3"
             style="border-color: var(--border-color);">
            <div class="flex items-center gap-2.5">
                <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                    Daftar Anak Terdaftar
                </h3>
                <x-ui.badge variant="primary">{{ $totalAnakAktif }} Anak Aktif</x-ui.badge>
            </div>

            {{-- Filter & Search Form --}}
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama anak / orang tua..."
                        class="h-8.5 px-3 pr-8 text-xs rounded-lg border outline-none"
                        style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                    >
                    @if(request('q'))
                        <a href="{{ route('admin.dashboard', request()->except('q')) }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">✕</a>
                    @endif
                </div>

                <select
                    name="kelompok_id"
                    onchange="this.form.submit()"
                    class="h-8.5 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
                    style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                >
                    <option value="">Semua Kelompok</option>
                    @foreach($kelompoks as $kel)
                        <option value="{{ $kel->id }}" {{ request('kelompok_id') == $kel->id ? 'selected' : '' }}>
                            {{ $kel->nama_kelompok }}
                        </option>
                    @endforeach
                </select>

                <x-ui.button variant="secondary" size="sm" type="submit" class="!h-8.5 !px-3 text-xs">
                    Cari
                </x-ui.button>
            </form>
        </div>

        {{-- Tabel --}}
        <x-ui.table variant="clean">
            <x-slot:header>
                <x-ui.table.th width="w-12" align="center">#</x-ui.table.th>
                <x-ui.table.th>NAMA ANAK</x-ui.table.th>
                <x-ui.table.th>ORANG TUA / WALI</x-ui.table.th>
                <x-ui.table.th>KELOMPOK USIA</x-ui.table.th>
                <x-ui.table.th>PENGASUH PLOTING</x-ui.table.th>
                <x-ui.table.th>STATUS HARI INI</x-ui.table.th>
                <x-ui.table.th align="right">AKSI</x-ui.table.th>
            </x-slot:header>

            @forelse($anaks as $index => $anak)
                <x-ui.table.tr>
                    {{-- Nomor --}}
                    <x-ui.table.td align="center" class="text-slate-700 dark:text-slate-300 font-semibold">
                        {{ $anaks->firstItem() + $index }}
                    </x-ui.table.td>

                    {{-- Nama Anak --}}
                    <x-ui.table.td>
                        <div class="flex items-center gap-2.5">
                            <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="md" class="!rounded-lg" />
                            <div>
                                <div class="font-semibold text-xs" style="color: var(--text-primary);">
                                    {{ $anak->nama_lengkap }}
                                </div>
                                <span class="text-[10px]" style="color: var(--text-muted);">
                                    {{ $anak->usia }} • {{ $anak->jenis_kelamin === 'P' ? '♀ Perempuan' : '♂ Laki-laki' }}
                                </span>
                            </div>
                        </div>
                    </x-ui.table.td>

                    {{-- Orang Tua --}}
                    <x-ui.table.td style="color: var(--text-secondary);">
                        <div class="font-medium">{{ $anak->orangtua->name ?? '-' }}</div>
                        <span class="text-[10px]" style="color: var(--text-muted);">
                            {{ $anak->orangtua->no_hp ?? '-' }}
                        </span>
                    </x-ui.table.td>

                    {{-- Kelompok --}}
                    <x-ui.table.td style="color: var(--text-secondary);">
                        <div class="font-medium">{{ $anak->kelompok->nama_kelompok ?? '-' }}</div>
                        @if($anak->kelompok)
                            <div class="text-[10px]" style="color: var(--text-muted);">
                                {{ $anak->kelompok->rentang_usia }}
                            </div>
                        @endif
                    </x-ui.table.td>

                    {{-- Pengasuh --}}
                    <x-ui.table.td style="color: var(--text-secondary);">
                        @if($anak->pengasuh)
                            <span class="font-medium" style="color: var(--text-primary);">{{ $anak->pengasuh->name }}</span>
                        @else
                            <span class="text-xs text-amber-600 dark:text-amber-400 font-medium">Belum Diploting</span>
                        @endif
                    </x-ui.table.td>

                    {{-- Status Kehadiran --}}
                    <x-ui.table.td>
                        @if($anak->kehadiranHariIni)
                            @php $status = $anak->kehadiranHariIni->status; @endphp
                            @if($status === 'hadir')
                                @if($anak->kehadiranHariIni->jam_pulang)
                                    <x-ui.badge variant="neutral" dot>
                                        Pulang ({{ \Carbon\Carbon::parse($anak->kehadiranHariIni->jam_pulang)->format('H.i') }})
                                    </x-ui.badge>
                                @else
                                    <x-ui.badge variant="success" dot>
                                        Hadir ({{ \Carbon\Carbon::parse($anak->kehadiranHariIni->jam_masuk)->format('H.i') }})
                                    </x-ui.badge>
                                @endif
                            @elseif($status === 'sakit')
                                <x-ui.badge variant="warning" dot>Sakit</x-ui.badge>
                            @elseif($status === 'izin')
                                <x-ui.badge variant="neutral" dot>Izin</x-ui.badge>
                            @else
                                <x-ui.badge variant="danger" dot>Alpa</x-ui.badge>
                            @endif
                        @else
                            <x-ui.badge variant="neutral">Belum Dicatat</x-ui.badge>
                        @endif
                    </x-ui.table.td>

                    {{-- Aksi --}}
                    <x-ui.table.td align="right">
                        <a href="{{ route('admin.anak.index', ['q' => $anak->nama_lengkap]) }}" class="inline-flex">
                            <x-ui.button variant="ghost" size="sm" class="!h-7 !px-2.5 text-xs">
                                Detail
                            </x-ui.button>
                        </a>
                    </x-ui.table.td>
                </x-ui.table.tr>
            @empty
                <x-ui.table.tr>
                    <x-ui.table.td colspan="7" align="center">
                        <div class="py-8 text-sm" style="color: var(--text-muted);">
                            Belum ada data anak terdaftar sesuai kriteria pencarian.
                        </div>
                    </x-ui.table.td>
                </x-ui.table.tr>
            @endforelse
        </x-ui.table>

        {{-- Footer Pagination --}}
        <x-slot name="footer">
            <span class="text-xs font-medium" style="color: var(--text-secondary);">
                Menampilkan
                <span class="font-semibold" style="color: var(--text-primary);">{{ $anaks->firstItem() ?? 0 }} - {{ $anaks->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold" style="color: var(--text-primary);">{{ $anaks->total() }}</span>
                total anak terdaftar
            </span>

            {{ $anaks->links('components.ui.pagination') }}
        </x-slot>
    </x-ui.card>

</div>

{{-- MODAL TAMBAH ANAK --}}
<x-ui.modal id="modal-add-anak" title="Tambah Data Anak (Admin)" maxWidth="lg">
    <form id="form-add-anak" class="space-y-4" method="POST" action="{{ route('admin.anak.store') }}">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Nama Lengkap Anak"
                name="nama_lengkap"
                placeholder="Contoh: Muhammad Rayyan"
                required
            />
            <x-ui.input
                label="Nama Panggilan"
                name="nama_panggilan"
                placeholder="Contoh: Rayyan"
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="NIK Anak (Opsional)"
                name="nik"
                placeholder="16 digit NIK..."
                maxlength="20"
            />
            <x-ui.select
                label="Jenis Kelamin"
                name="jenis_kelamin"
                :options="['L' => 'Laki-laki (L)', 'P' => 'Perempuan (P)']"
                required
            />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Tanggal Lahir"
                name="tanggal_lahir"
                type="date"
                required
            />
            <x-ui.select
                label="Kelompok Usia"
                name="kelompok_id"
                required
            >
                @foreach($kelompoks as $kelompok)
                    <option value="{{ $kelompok->id }}">
                        {{ $kelompok->nama_kelompok }} ({{ $kelompok->rentang_usia }})
                    </option>
                @endforeach
            </x-ui.select>
        </div>

        {{-- Hubungan Orang Tua --}}
        <div class="p-3.5 rounded-lg border space-y-3" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold" style="color: var(--text-primary);">Data Orang Tua / Wali</span>
                <span class="text-[11px]" style="color: var(--text-secondary);">Pilih yang ada atau ketik baru</span>
            </div>

            <x-ui.select
                label="Pilih Orang Tua Terdaftar"
                name="user_id"
                placeholder="-- Pilih dari akun terdaftar --"
            >
                @foreach($orangtuas as $ortu)
                    <option value="{{ $ortu->id }}">{{ $ortu->name }} ({{ $ortu->no_hp ?? $ortu->email }})</option>
                @endforeach
            </x-ui.select>

            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t" style="border-color: var(--border-color);"></div>
                <span class="flex-shrink mx-3 text-[10px] uppercase font-bold" style="color: var(--text-muted);">Atau Masukkan Orang Tua Baru</span>
                <div class="flex-grow border-t" style="border-color: var(--border-color);"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <x-ui.input
                    label="Nama Lengkap Orang Tua"
                    name="nama_orangtua"
                    placeholder="Nama Ayah/Ibu..."
                />
                <x-ui.input
                    label="No. WhatsApp / HP"
                    name="no_hp_orangtua"
                    placeholder="08xxxxxxxxxx"
                />
            </div>
        </div>

        <x-ui.input
            label="Catatan Medis (Alergi / Riwayat Penyakit)"
            name="catatan_medis"
            placeholder="Contoh: Alergi udang, tidak tahan suhu terlalu dingin..."
        />
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-add-anak')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-add-anak">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Data Anak
        </x-ui.button>
    </x-slot>
</x-ui.modal>
@endsection
