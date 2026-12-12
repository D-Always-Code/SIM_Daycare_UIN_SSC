@extends('layouts.orangtua')

@section('title', 'Dashboard Monitoring Anak — Daycare UIN SSC')
@section('page-title', 'Monitoring Harian Anak')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- 1. Sapaan Orang Tua & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
         style="border-color: var(--border-color);">
        <div>
            @php
                $hour = \Carbon\Carbon::now()->format('H');
                $salam = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
            @endphp
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                    {{ $salam }}, {{ $currentOrangtua ? $currentOrangtua->name : 'Bunda/Ayah' }} 👋
                </h1>
                <x-ui.badge variant="primary">Portal Orang Tua</x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Pantau perkembangan, catatan aktivitas, asupan makan, dan kondisi kesehatan ananda di daycare secara real-time.
            </p>
        </div>

        @if($selectedAnak)
            <div class="flex items-center gap-2">
                <a href="{{ route('orangtua.anak.index') }}" class="inline-flex">
                    <x-ui.button variant="secondary" size="sm">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Lengkap Ananda
                    </x-ui.button>
                </a>
            </div>
        @endif
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <x-ui.alert type="success" dismissible="true">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    @if(!$selectedAnak)
        {{-- Kondisi Jika Orang Tua Belum Memiliki Anak Terdaftar / Belum Ada yang Aktif --}}
        <x-ui.card>
            @if(isset($pendingPendaftaranCount) && $pendingPendaftaranCount > 0)
                <x-ui.empty-state
                    title="Pendaftaran Anak Sedang Diproses"
                    description="Anda memiliki {{ $pendingPendaftaranCount }} berkas pendaftaran anak yang sedang dalam tahap verifikasi oleh pihak daycare. Silakan pantau status berkas ananda."
                    actionText="Lihat Status Pendaftaran"
                    actionHref="{{ route('orangtua.pendaftaran.index') }}"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            @else
                <x-ui.empty-state
                    title="Belum Ada Anak Terdaftar"
                    description="Akun Anda belum memiliki data anak aktif di Daycare UIN SSC. Silakan daftarkan ananda untuk mulai memantau aktivitas harian, presensi, dan tumbuh kembangnya."
                    actionText="Daftarkan Anak Sekarang"
                    actionHref="{{ route('orangtua.pendaftaran.index') }}"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            @endif
        </x-ui.card>
    @else

        {{-- Switcher Tab Anak Jika Orang Tua Memiliki Lebih Dari 1 Anak --}}
        @if($anakList->count() > 1)
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <span class="text-xs font-semibold shrink-0" style="color: var(--text-muted);">Pilih Ananda:</span>
                @foreach($anakList as $a)
                    <a href="{{ route('orangtua.dashboard', ['anak_id' => $a->id, 'tanggal' => $selectedDate->format('Y-m-d')]) }}"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-all inline-flex items-center gap-2 {{ $selectedAnak->id === $a->id ? 'bg-[var(--primary)] text-white border-[var(--primary)] shadow-xs' : 'hover:bg-black/5 dark:hover:bg-white/5' }}"
                       style="{{ $selectedAnak->id !== $a->id ? 'background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);' : '' }}">
                        <span>{{ $a->jenis_kelamin === 'L' ? '👦' : '👧' }}</span>
                        <span>{{ $a->nama_panggilan ?: $a->nama_lengkap }}</span>
                        @if($selectedAnak->id === $a->id)
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif

        {{-- 2. KARTU IDENTITAS ANANDA (Lengkap, Elegan & Informatif) --}}
        <x-ui.card>
            {{-- Bagian Atas Kartu Profil --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b"
                 style="border-color: var(--border-color);">
                <div class="flex items-center gap-4">
                    <x-ui.avatar
                        :name="$selectedAnak->nama_lengkap"
                        :avatar="$selectedAnak->foto_url"
                        size="lg"
                        class="!rounded-2xl shadow-xs shrink-0 !w-16 !h-16 text-lg"
                    />
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg sm:text-xl font-bold tracking-tight" style="color: var(--text-primary);">
                                {{ $selectedAnak->nama_lengkap }}
                            </h2>
                            @if($selectedAnak->nama_panggilan)
                                <span class="text-xs px-2.5 py-0.5 rounded-md font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                    ({{ $selectedAnak->nama_panggilan }})
                                </span>
                            @endif

                            {{-- Status Presensi Saat Ini --}}
                            @if($kehadiranHariIni)
                                @if($kehadiranHariIni->status === 'hadir')
                                    @if($kehadiranHariIni->jam_pulang)
                                        <x-ui.badge variant="neutral" dot>
                                            Sudah Dijemput (Pulang {{ \Carbon\Carbon::parse($kehadiranHariIni->jam_pulang)->format('H:i') }} WIB)
                                        </x-ui.badge>
                                    @else
                                        <x-ui.badge variant="success" dot>
                                            Sedang di Daycare (Masuk {{ \Carbon\Carbon::parse($kehadiranHariIni->jam_masuk)->format('H:i') }} WIB)
                                        </x-ui.badge>
                                    @endif
                                @elseif($kehadiranHariIni->status === 'sakit')
                                    <x-ui.badge variant="warning" dot>Sakit (Istirahat di Rumah)</x-ui.badge>
                                @elseif($kehadiranHariIni->status === 'izin')
                                    <x-ui.badge variant="neutral" dot>Izin</x-ui.badge>
                                @else
                                    <x-ui.badge variant="danger" dot>Tidak Hadir</x-ui.badge>
                                @endif
                            @else
                                <x-ui.badge variant="neutral">Belum Check-in</x-ui.badge>
                            @endif
                        </div>

                        <p class="text-xs mt-1" style="color: var(--text-secondary);">
                            ID Anak: <strong style="color: var(--text-primary);">#{{ str_pad($selectedAnak->id, 4, '0', STR_PAD_LEFT) }}</strong> •
                            Terdaftar sejak: <strong>{{ $selectedAnak->created_at->translatedFormat('d F Y') }}</strong>
                        </p>
                    </div>
                </div>

                {{-- Action Cepat: Kontak Pengasuh --}}
                <div class="flex flex-wrap items-center gap-2">
                    @if($selectedAnak->pengasuh && $selectedAnak->pengasuh->no_hp)
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $selectedAnak->pengasuh->no_hp);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
                        @endphp
                        <a
                            href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($selectedAnak->pengasuh->name) }},%20saya%20orang%20tua%20dari%20{{ urlencode($selectedAnak->nama_lengkap) }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40 transition-colors shadow-xs"
                            title="Hubungi Pengasuh Pendamping via WhatsApp"
                        >
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.073.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.043.072.043.419-.101.824z"/>
                            </svg>
                            <span>Chat Pengasuh ({{ $selectedAnak->pengasuh->name }})</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50/70 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40">
                            Pengasuh Belum Diploting
                        </span>
                    @endif
                </div>
            </div>

            {{-- Grid Rincian Identitas Anak (Spacious & Clean 6 Kartu Parameter) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 pt-4">
                {{-- 1. Kelompok Usia --}}
                <div class="p-3.5 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Kelompok Usia
                    </span>
                    <p class="text-xs font-bold" style="color: var(--text-primary);">
                        {{ $selectedAnak->kelompok ? $selectedAnak->kelompok->nama_kelompok : 'Belum Ditentukan' }}
                    </p>
                    <p class="text-[11px]" style="color: var(--text-secondary);">
                        Rentang: <strong>{{ $selectedAnak->kelompok ? $selectedAnak->kelompok->rentang_usia : '-' }}</strong>
                    </p>
                </div>

                {{-- 2. Usia & Tanggal Lahir --}}
                <div class="p-3.5 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Usia & Tanggal Lahir
                    </span>
                    <p class="text-xs font-bold text-[var(--primary)]">
                        {{ $selectedAnak->usia }}
                    </p>
                    <p class="text-[11px]" style="color: var(--text-secondary);">
                        {{ $selectedAnak->tanggal_lahir ? $selectedAnak->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                        @if($selectedAnak->tempat_lahir)
                            • {{ $selectedAnak->tempat_lahir }}
                        @endif
                    </p>
                </div>

                {{-- 3. Jenis Kelamin & NIK --}}
                <div class="p-3.5 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Jenis Kelamin & NIK
                    </span>
                    <p class="text-xs font-bold" style="color: var(--text-primary);">
                        {{ $selectedAnak->jenis_kelamin === 'L' ? '👦 Laki-laki (L)' : '👧 Perempuan (P)' }}
                    </p>
                    <p class="text-[11px] font-mono" style="color: var(--text-secondary);">
                        NIK: {{ $selectedAnak->nik ? substr($selectedAnak->nik, 0, 6) . '******' . substr($selectedAnak->nik, -4) : 'Belum tercatat' }}
                    </p>
                </div>

                {{-- 4. Pengasuh Pendamping --}}
                <div class="p-3.5 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Pengasuh Pendamping
                    </span>
                    <p class="text-xs font-bold" style="color: var(--text-primary);">
                        {{ $selectedAnak->pengasuh ? $selectedAnak->pengasuh->name : 'Pengasuh Belum Diploting' }}
                    </p>
                    <p class="text-[11px] font-mono" style="color: var(--text-secondary);">
                        HP: {{ $selectedAnak->pengasuh && $selectedAnak->pengasuh->no_hp ? $selectedAnak->pengasuh->no_hp : '-' }}
                    </p>
                </div>

                {{-- 5. Paket Layanan Daycare --}}
                <div class="p-3.5 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Paket Pendaftaran
                    </span>
                    <p class="text-xs font-bold" style="color: var(--text-primary);">
                        {{ $latestPendaftaran ? ucfirst($latestPendaftaran->paket_layanan) : 'Reguler Daycare' }}
                    </p>
                    <p class="text-[11px]" style="color: var(--text-secondary);">
                        Status: <strong class="text-emerald-600">Aktif Terdaftar</strong>
                    </p>
                </div>

                {{-- 6. Catatan Medis & Alergi --}}
                <div class="p-3.5 rounded-xl border space-y-1 {{ !empty(trim($selectedAnak->catatan_medis ?? '')) || !empty(trim($selectedAnak->riwayat_alergi ?? '')) ? 'bg-amber-50/60 dark:bg-amber-950/20 border-amber-200 dark:border-amber-900/40' : '' }}"
                     style="{{ empty(trim($selectedAnak->catatan_medis ?? '')) && empty(trim($selectedAnak->riwayat_alergi ?? '')) ? 'background-color: var(--bg-app); border-color: var(--border-color);' : '' }}">
                    <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                        Catatan Medis & Alergi
                    </span>
                    @php
                        $medisText = trim(($selectedAnak->catatan_medis ?? '') . ' ' . ($selectedAnak->riwayat_alergi ?? ''));
                    @endphp
                    @if(!empty($medisText))
                        <p class="text-xs font-bold text-amber-800 dark:text-amber-300 line-clamp-1" title="{{ $medisText }}">
                            ⚠️ {{ $medisText }}
                        </p>
                        <p class="text-[11px] text-amber-700 dark:text-amber-400">
                            Perhatian khusus pengasuh
                        </p>
                    @else
                        <p class="text-xs font-medium text-emerald-600">
                            Tidak Ada Riwayat Alergi
                        </p>
                        <p class="text-[11px]" style="color: var(--text-secondary);">
                            Kondisi fisik aman
                        </p>
                    @endif
                </div>
            </div>
        </x-ui.card>

        {{-- 3. Navigasi Tanggal Monitoring --}}
        <x-ui.card :padding="true">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <a href="{{ route('orangtua.dashboard', ['anak_id' => $selectedAnak->id, 'tanggal' => $selectedDate->copy()->subDay()->format('Y-m-d')]) }}"
                       class="p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                       style="border-color: var(--border-color); color: var(--text-secondary);"
                       title="Hari Sebelumnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <form method="GET" action="{{ route('orangtua.dashboard') }}" class="flex items-center gap-2">
                        <input type="hidden" name="anak_id" value="{{ $selectedAnak->id }}">
                        <input
                            type="date"
                            name="tanggal"
                            value="{{ $selectedDate->format('Y-m-d') }}"
                            onchange="this.form.submit()"
                            class="h-8.5 px-3 text-xs font-semibold rounded-lg border outline-none cursor-pointer"
                            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                        >
                    </form>

                    <a href="{{ route('orangtua.dashboard', ['anak_id' => $selectedAnak->id, 'tanggal' => $selectedDate->copy()->addDay()->format('Y-m-d')]) }}"
                       class="p-2 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
                       style="border-color: var(--border-color); color: var(--text-secondary);"
                       title="Hari Berikutnya">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    @if(!$selectedDate->isToday())
                        <a href="{{ route('orangtua.dashboard', ['anak_id' => $selectedAnak->id]) }}">
                            <x-ui.button variant="secondary" size="sm" class="!h-8.5 !px-2.5 text-xs">
                                Hari Ini
                            </x-ui.button>
                        </a>
                    @endif

                    <span class="text-xs font-semibold ml-2 hidden sm:inline" style="color: var(--text-primary);">
                        {{ $selectedDate->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs" style="color: var(--text-muted);">
                        Status Pembaruan: <strong>Real-time</strong>
                    </span>
                </div>
            </div>
        </x-ui.card>

        {{-- 4. 4 Stat Metric Cards Ringkasan Hari Ini --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Stat 1: Kehadiran Hari Ini --}}
            @php
                $statusKehadiranLabel = 'Belum Datang';
                if ($kehadiranHariIni) {
                    if ($kehadiranHariIni->status === 'hadir') {
                        $statusKehadiranLabel = $kehadiranHariIni->jam_pulang ? 'Sudah Pulang' : 'Hadir';
                    } elseif ($kehadiranHariIni->status === 'sakit') {
                        $statusKehadiranLabel = 'Sakit';
                    } elseif ($kehadiranHariIni->status === 'izin') {
                        $statusKehadiranLabel = 'Izin';
                    }
                }
            @endphp
            <x-ui.stat-card
                title="Presensi Hari Ini"
                value="{{ $statusKehadiranLabel }}"
            />

            {{-- Stat 2: Catatan Makan --}}
            @php
                $totalMakanTercatat = $makanList->count();
            @endphp
            <x-ui.stat-card
                title="Konsumsi Makan"
                value="{{ $totalMakanTercatat }} / 3 Sesi"
            />

            {{-- Stat 3: Tidur Siang --}}
            @php
                $durasiTidur = $tidurItem && !empty($tidurItem->detail['durasi']) ? $tidurItem->detail['durasi'] : null;
                $statusTidurText = 'Belum Tidur';
                if ($tidurItem) {
                    if (!empty($tidurItem->detail['jam_bangun'])) {
                        $statusTidurText = $durasiTidur ?? 'Selesai Tidur';
                    } else {
                        $statusTidurText = 'Sedang Tidur';
                    }
                }
            @endphp
            <x-ui.stat-card
                title="Tidur Siang"
                value="{{ $statusTidurText }}"
            />

            {{-- Stat 4: Kondisi Kesehatan --}}
            @php
                $kondisiText = 'Sehat Normal';
                if ($kondisiItem) {
                    $kondisiDetail = $kondisiItem->detail['kondisi'] ?? $kondisiItem->judul;
                    $kondisiText = $kondisiDetail;
                }
            @endphp
            <x-ui.stat-card
                title="Kondisi Fisik"
                value="{{ $kondisiText }}"
            />
        </div>

        {{-- 5. Dua Kolom Utama: Jurnal Aktivitas & Galeri Dokumentasi --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Kolom Kiri: Feed Aktivitas & Rincian Makan (7 Kolom) --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- Card Jurnal Edukasi & Bermain Hari Ini --}}
                <x-ui.card>
                    <div class="flex items-center justify-between pb-3 border-b mb-4" style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Jurnal Aktivitas & Edukasi Hari Ini
                            </h3>
                        </div>
                        <x-ui.badge variant="success" size="sm">
                            {{ $aktivitasEdukasi->count() }} Kegiatan
                        </x-ui.badge>
                    </div>

                    @if($aktivitasEdukasi->isNotEmpty())
                        <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-800">
                            @foreach($aktivitasEdukasi as $akt)
                                <div class="relative">
                                    {{-- Bullet Dot --}}
                                    <div class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full border-2 border-[var(--bg-surface)] bg-emerald-500 shadow-xs"></div>

                                    <div class="p-3.5 rounded-xl border transition-all duration-150"
                                         style="background-color: var(--bg-surface); border-color: var(--border-color);">
                                        <div class="flex items-center justify-between gap-2 mb-1.5">
                                            <span class="text-xs font-bold" style="color: var(--text-primary);">
                                                {{ $akt->judul }}
                                            </span>
                                            <span class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                {{ \Carbon\Carbon::parse($akt->waktu)->format('H:i') }} WIB
                                            </span>
                                        </div>

                                        {{-- Deskripsi truncate & tombol lihat --}}
                                        <p class="text-xs leading-relaxed" style="color: var(--text-secondary);">
                                            {{ \Illuminate\Support\Str::limit($akt->deskripsi, 140) }}
                                        </p>

                                        @if(strlen($akt->deskripsi) > 140)
                                            <button
                                                type="button"
                                                onclick="openDetailEdukasiModal('{{ addslashes($akt->judul) }}', '{{ \Carbon\Carbon::parse($akt->waktu)->format('H:i') }}', @js($akt->deskripsi), '{{ addslashes($akt->pengasuh?->name ?? 'Pengasuh') }}')"
                                                class="mt-2 text-[11px] font-semibold text-[var(--primary)] hover:underline inline-flex items-center gap-1 cursor-pointer"
                                            >
                                                <span>Baca Catatan Lengkap</span>
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        @endif

                                        <div class="mt-2.5 pt-2 border-t flex items-center justify-between text-[10px]"
                                             style="border-color: var(--border-color); color: var(--text-muted);">
                                            <span>Dicatat oleh: <strong>{{ $akt->pengasuh?->name ?? 'Pengasuh' }}</strong></span>
                                            <span>Kategori: Edukasi & Bermain</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center rounded-xl border border-dashed" style="border-color: var(--border-color); background-color: var(--bg-app);">
                            <svg class="w-8 h-8 mx-auto text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Catatan Edukasi</p>
                            <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">
                                Pengasuh belum mengunggah catatan edukasi & bermain untuk tanggal ini.
                            </p>
                        </div>
                    @endif
                </x-ui.card>

                {{-- Card Rincian Jurnal Makan 3 Sesi --}}
                <x-ui.card>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Pemantauan Konsumsi Makan Ananda (3 Sesi)
                            </h3>
                        </div>
                        <span class="text-xs font-semibold" style="color: var(--text-muted);">
                            Pagi • Siang • Sore
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        {{-- 1. Sesi Pagi --}}
                        @php
                            $makanPagi = $makanList->first(fn($m) => ($m->detail['sesi'] ?? '') === 'pagi');
                            $makanSiang = $makanList->first(fn($m) => ($m->detail['sesi'] ?? '') === 'siang');
                            $makanSore = $makanList->first(fn($m) => ($m->detail['sesi'] ?? '') === 'sore');
                        @endphp
                        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold" style="color: var(--text-primary);">🥣 Pagi / Susu</span>
                                @if($makanPagi)
                                    @php
                                        $porsi = $makanPagi->detail['porsi'] ?? 'Habis';
                                        $porsiVariant = match(strtolower($porsi)) {
                                            'habis' => 'success',
                                            'setengah', 'sebagian' => 'warning',
                                            default => 'danger'
                                        };
                                    @endphp
                                    <x-ui.badge :variant="$porsiVariant" size="sm">{{ $porsi }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="neutral" size="sm">Belum</x-ui.badge>
                                @endif
                            </div>
                            @if($makanPagi)
                                <p class="text-xs font-medium" style="color: var(--text-primary);">
                                    {{ $makanPagi->detail['menu'] ?? 'Menu Pagi' }}
                                </p>
                                <p class="text-[11px]" style="color: var(--text-muted);">
                                    Pukul {{ \Carbon\Carbon::parse($makanPagi->waktu)->format('H:i') }} WIB • {{ !empty($makanPagi->detail['mandiri']) ? 'Mandiri' : 'Disuapi' }}
                                </p>
                                @if(!empty($makanPagi->detail['catatan']))
                                    <p class="text-[11px] italic pt-1 border-t" style="border-color: var(--border-color); color: var(--text-secondary);">
                                        "{{ $makanPagi->detail['catatan'] }}"
                                    </p>
                                @endif
                            @else
                                <p class="text-[11px] italic" style="color: var(--text-muted);">- Belum ada catatan -</p>
                            @endif
                        </div>

                        {{-- 2. Sesi Siang --}}
                        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold" style="color: var(--text-primary);">🍲 Makan Siang</span>
                                @if($makanSiang)
                                    @php
                                        $porsi = $makanSiang->detail['porsi'] ?? 'Habis';
                                        $porsiVariant = match(strtolower($porsi)) {
                                            'habis' => 'success',
                                            'setengah', 'sebagian' => 'warning',
                                            default => 'danger'
                                        };
                                    @endphp
                                    <x-ui.badge :variant="$porsiVariant" size="sm">{{ $porsi }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="neutral" size="sm">Belum</x-ui.badge>
                                @endif
                            </div>
                            @if($makanSiang)
                                <p class="text-xs font-medium" style="color: var(--text-primary);">
                                    {{ $makanSiang->detail['menu'] ?? 'Menu Siang' }}
                                </p>
                                <p class="text-[11px]" style="color: var(--text-muted);">
                                    Pukul {{ \Carbon\Carbon::parse($makanSiang->waktu)->format('H:i') }} WIB • {{ !empty($makanSiang->detail['mandiri']) ? 'Mandiri' : 'Disuapi' }}
                                </p>
                                @if(!empty($makanSiang->detail['catatan']))
                                    <p class="text-[11px] italic pt-1 border-t" style="border-color: var(--border-color); color: var(--text-secondary);">
                                        "{{ $makanSiang->detail['catatan'] }}"
                                    </p>
                                @endif
                            @else
                                <p class="text-[11px] italic" style="color: var(--text-muted);">- Belum ada catatan -</p>
                            @endif
                        </div>

                        {{-- 3. Sesi Sore --}}
                        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold" style="color: var(--text-primary);">🍪 Snack / Sore</span>
                                @if($makanSore)
                                    @php
                                        $porsi = $makanSore->detail['porsi'] ?? 'Habis';
                                        $porsiVariant = match(strtolower($porsi)) {
                                            'habis' => 'success',
                                            'setengah', 'sebagian' => 'warning',
                                            default => 'danger'
                                        };
                                    @endphp
                                    <x-ui.badge :variant="$porsiVariant" size="sm">{{ $porsi }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="neutral" size="sm">Belum</x-ui.badge>
                                @endif
                            </div>
                            @if($makanSore)
                                <p class="text-xs font-medium" style="color: var(--text-primary);">
                                    {{ $makanSore->detail['menu'] ?? 'Snack Sore' }}
                                </p>
                                <p class="text-[11px]" style="color: var(--text-muted);">
                                    Pukul {{ \Carbon\Carbon::parse($makanSore->waktu)->format('H:i') }} WIB • {{ !empty($makanSore->detail['mandiri']) ? 'Mandiri' : 'Disuapi' }}
                                </p>
                                @if(!empty($makanSore->detail['catatan']))
                                    <p class="text-[11px] italic pt-1 border-t" style="border-color: var(--border-color); color: var(--text-secondary);">
                                        "{{ $makanSore->detail['catatan'] }}"
                                    </p>
                                @endif
                            @else
                                <p class="text-[11px] italic" style="color: var(--text-muted);">- Belum ada catatan -</p>
                            @endif
                        </div>
                    </div>
                </x-ui.card>

            </div>

            {{-- Kolom Kanan: Menu Makanan Daycare, Galeri Foto & Penjemput (5 Kolom) --}}
            <div class="lg:col-span-5 space-y-6">

                {{-- Card Menu Makanan Terencana Daycare Hari Ini --}}
                @if($menuRencanaList->isNotEmpty())
                    <x-ui.card>
                        <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                                <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                    Menu Makanan Daycare Hari Ini
                                </h3>
                            </div>
                            <span class="text-[11px] font-semibold" style="color: var(--text-muted);">
                                Minggu {{ \App\Models\MenuMakan::getMingguFromCarbon($selectedDate) }} • {{ ucfirst(\App\Models\MenuMakan::getHariFromCarbon($selectedDate)) }}
                            </span>
                        </div>

                        <div class="space-y-2 text-xs">
                            @foreach($menuRencanaList as $m)
                                <div class="p-2.5 rounded-lg border flex items-center justify-between gap-2"
                                     style="background-color: var(--bg-app); border-color: var(--border-color);">
                                    <div class="min-w-0">
                                        <span class="text-[10px] uppercase font-bold tracking-wider block text-[var(--primary)]">
                                            {{ $m->sesi_label }}
                                        </span>
                                        <p class="font-bold mt-0.5" style="color: var(--text-primary);">
                                            {{ $m->nama_menu }}
                                        </p>
                                    </div>
                                    @if($m->kelompok)
                                        <span class="text-[10px] px-2 py-0.5 rounded border font-semibold shrink-0"
                                              style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-secondary);">
                                            {{ $m->kelompok->nama_kelompok }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </x-ui.card>
                @endif

                {{-- Card Dokumentasi Foto Kegiatan Anak --}}
                <x-ui.card>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Dokumentasi Foto Anak
                            </h3>
                        </div>
                        <x-ui.badge variant="info" size="sm">
                            {{ $dokumentasiFoto->count() }} Foto
                        </x-ui.badge>
                    </div>

                    @if($dokumentasiFoto->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($dokumentasiFoto as $foto)
                                <div class="group relative rounded-xl overflow-hidden border transition-all duration-150 hover:shadow-md cursor-pointer"
                                     style="background-color: var(--bg-surface); border-color: var(--border-color);"
                                     onclick="openFotoPreviewModal('{{ asset($foto->foto_url) }}', '{{ addslashes($foto->judul) }}', '{{ \Carbon\Carbon::parse($foto->waktu)->format('H:i') }}', '{{ addslashes($foto->deskripsi) }}')"
                                >
                                    <div class="aspect-4/3 w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        <img
                                            src="{{ asset($foto->foto_url) }}"
                                            alt="{{ $foto->judul }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                                            loading="lazy"
                                        />
                                    </div>
                                    <div class="p-2 space-y-0.5">
                                        <span class="text-[11px] font-bold block truncate" style="color: var(--text-primary);">
                                            {{ $foto->judul }}
                                        </span>
                                        <div class="flex items-center justify-between text-[10px]" style="color: var(--text-muted);">
                                            <span>{{ \Carbon\Carbon::parse($foto->waktu)->format('H:i') }} WIB</span>
                                            <span class="text-indigo-600 font-semibold group-hover:underline">Lihat 🔍</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 text-center rounded-xl border border-dashed" style="border-color: var(--border-color); background-color: var(--bg-app);">
                            <svg class="w-8 h-8 mx-auto text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Foto Dokumentasi</p>
                            <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">
                                Foto keceriaan ananda akan muncul di sini setelah diunggah pengasuh.
                            </p>
                        </div>
                    @endif
                </x-ui.card>

                {{-- Card Penjemput Resmi & Keamanan Sore --}}
                <x-ui.card>
                    <div class="flex items-center justify-between pb-3 border-b mb-3" style="border-color: var(--border-color);">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <h3 class="text-sm font-bold" style="color: var(--text-primary);">
                                Penjemput Resmi Terverifikasi
                            </h3>
                        </div>
                        <x-ui.badge variant="success" size="sm">
                            {{ $penjemputResmis->count() }} Orang
                        </x-ui.badge>
                    </div>

                    @if($penjemputResmis->isNotEmpty())
                        <div class="space-y-2">
                            @foreach($penjemputResmis as $p)
                                <div class="flex items-center justify-between p-2.5 rounded-xl border text-xs"
                                     style="background-color: var(--bg-surface); border-color: var(--border-color);">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 font-bold flex items-center justify-center text-[11px]">
                                            {{ strtoupper(substr($p->nama_penjemput, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold block" style="color: var(--text-primary);">{{ $p->nama_penjemput }}</span>
                                            <span class="text-[10px]" style="color: var(--text-muted);">Hubungan: <strong>{{ $p->hubungan }}</strong></span>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-mono font-semibold" style="color: var(--text-secondary);">
                                        {{ $p->no_telepon ?? '-' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 text-center rounded-lg border text-xs" style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-muted);">
                            Penjemput utama adalah orang tua kandung.
                        </div>
                    @endif
                </x-ui.card>

            </div>

        </div>

    @endif

</div>

{{-- MODAL PREVIEW FOTO DOKUMENTASI LENGKAP --}}
<x-ui.modal id="modal-preview-foto" title="Dokumentasi Kegiatan Anak" maxWidth="md">
    <div class="space-y-3">
        <div class="w-full rounded-xl overflow-hidden border bg-black/5 dark:bg-black/30" style="border-color: var(--border-color);">
            <img id="modal_foto_src" src="" alt="Foto Aktivitas" class="w-full max-h-[420px] object-contain mx-auto" />
        </div>
        <div class="p-3 rounded-xl border space-y-1" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div class="flex items-center justify-between">
                <h4 id="modal_foto_judul" class="text-xs font-bold" style="color: var(--text-primary);">-</h4>
                <span id="modal_foto_waktu" class="text-[10px] font-mono font-semibold text-slate-500">-</span>
            </div>
            <p id="modal_foto_deskripsi" class="text-xs leading-relaxed" style="color: var(--text-secondary);">-</p>
        </div>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-preview-foto')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL RINCIAN EDUKASI & BERMAIN LENGKAP --}}
<x-ui.modal id="modal-detail-edukasi" title="Catatan Perkembangan Edukasi" maxWidth="sm">
    <div class="space-y-3">
        <div class="p-3 rounded-xl border flex items-center justify-between" style="background-color: var(--bg-app); border-color: var(--border-color);">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">Judul Kegiatan:</span>
                <span id="edukasi_modal_judul" class="text-xs font-bold block mt-0.5" style="color: var(--text-primary);">-</span>
            </div>
            <span id="edukasi_modal_waktu" class="text-[10px] font-mono px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300">
                - WIB
            </span>
        </div>

        <div class="p-3.5 rounded-xl border space-y-1.5" style="background-color: var(--bg-surface); border-color: var(--border-color);">
            <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: var(--text-muted);">
                Observasi & Catatan Pengasuh:
            </span>
            <p id="edukasi_modal_deskripsi" class="text-xs leading-relaxed whitespace-pre-line" style="color: var(--text-secondary);">
                -
            </p>
        </div>

        <p class="text-[10px] italic text-right" style="color: var(--text-muted);">
            Pengasuh: <span id="edukasi_modal_pengasuh">-</span>
        </p>
    </div>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-detail-edukasi')">
            Tutup
        </x-ui.button>
    </x-slot>
</x-ui.modal>

<script>
    function openFotoPreviewModal(fotoUrl, judul, waktu, deskripsi) {
        document.getElementById('modal_foto_src').src = fotoUrl;
        document.getElementById('modal_foto_judul').innerText = judul;
        document.getElementById('modal_foto_waktu').innerText = waktu + ' WIB';
        document.getElementById('modal_foto_deskripsi').innerText = deskripsi || '-';
        openModal('modal-preview-foto');
    }

    function openDetailEdukasiModal(judul, waktu, deskripsi, pengasuh) {
        document.getElementById('edukasi_modal_judul').innerText = judul;
        document.getElementById('edukasi_modal_waktu').innerText = waktu + ' WIB';
        document.getElementById('edukasi_modal_deskripsi').innerText = deskripsi;
        document.getElementById('edukasi_modal_pengasuh').innerText = pengasuh;
        openModal('modal-detail-edukasi');
    }
</script>
@endsection
