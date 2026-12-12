{{-- Sidebar Component (Perspektif Admin - Design_layout_v3_admin.md) --}}
{{-- Mobile Overlay --}}
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-200"
     onclick="closeMobileSidebar()">
</div>

<aside id="sidebar"
       class="fixed top-0 left-0 h-full z-50 flex flex-col
              transition-all duration-200 ease-in-out
              -translate-x-full lg:translate-x-0"
       style="background-color: var(--bg-sidebar); border-right: 1px solid var(--border-color);"
       data-expanded="true">

    {{-- Logo / Brand (Collapsed: Icon saja; Expanded: Icon + Nama) --}}
    <div class="flex items-center h-16 px-4 shrink-0 overflow-hidden"
         style="border-bottom: 1px solid var(--border-color);">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-lg bg-white border border-slate-200/80 p-1 flex items-center justify-center shrink-0 shadow-xs">
                <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN SSC" class="w-full h-full object-contain">
            </div>
            <div class="sidebar-label flex flex-col transition-opacity duration-150 whitespace-nowrap overflow-hidden">
                <span class="font-bold text-base tracking-tight leading-tight" style="color: var(--text-primary);">
                    Daycare UIN SSC
                </span>
                <span class="text-[10px] font-medium" style="color: var(--text-muted);">
                    UIN Syekh Nurjati
                </span>
            </div>
        </div>
    </div>

    {{-- Navigation List --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-3 px-3 space-y-1 sidebar-scrollbar">

        {{-- 1. Dashboard (Menu Utama, di luar group) --}}
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} group"
           data-tooltip="Dashboard">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Dashboard</span>
        </a>

        {{-- GROUP: MANAJEMEN DATA --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Manajemen Data
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Data Anak --}}
        <a href="{{ route('admin.anak.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.anak.*') ? 'active' : '' }} group"
           data-tooltip="Data Anak">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Data Anak</span>
        </a>

        {{-- Orang Tua/Wali --}}
        <a href="{{ route('admin.orangtua.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.orangtua.*') ? 'active' : '' }} group"
           data-tooltip="Orang Tua/Wali">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Orang Tua/Wali</span>
        </a>

        {{-- Pengasuh --}}
        <a href="{{ route('admin.pengasuh.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.pengasuh.*') ? 'active' : '' }} group"
           data-tooltip="Pengasuh">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Pengasuh</span>
        </a>

        {{-- Kelompok & Rasio --}}
        <a href="{{ route('admin.kelompok.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.kelompok.*') ? 'active' : '' }} group"
           data-tooltip="Kelompok & Rasio">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Kelompok & Rasio</span>
        </a>

        {{-- Penjemput Resmi --}}
        <a href="{{ route('admin.penjemputan.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.penjemputan.*') ? 'active' : '' }} group"
           data-tooltip="Penjemput Resmi">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Penjemput Resmi</span>
        </a>

        {{-- GROUP: OPERASIONAL --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Operasional
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Kehadiran --}}
        <a href="{{ route('admin.kehadiran.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.kehadiran.*') ? 'active' : '' }} group"
           data-tooltip="Kehadiran">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Kehadiran</span>
        </a>

        {{-- Aktivitas Anak --}}
        <a href="{{ route('admin.aktivitas.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.aktivitas.*') && request('kategori') !== 'kesehatan' ? 'active' : '' }} group"
           data-tooltip="Aktivitas Anak">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Aktivitas Anak</span>
        </a>

        {{-- Kondisi Anak --}}
        <a href="{{ route('admin.kondisi.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.kondisi.*') ? 'active' : '' }} group"
           data-tooltip="Kondisi Anak">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Kondisi Anak</span>
        </a>

        {{-- Menu Makan Terencana --}}
        <a href="{{ route('admin.menu-makan.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.menu-makan.*') ? 'active' : '' }} group"
           data-tooltip="Menu Makan">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Menu Makan</span>
        </a>

        {{-- Jadwal & Topik Pembelajaran --}}
        <a href="{{ route('admin.pembelajaran.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.pembelajaran.*') ? 'active' : '' }} group"
           data-tooltip="Jadwal Belajar">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Jadwal Belajar</span>
        </a>

        {{-- GROUP: PENDAFTARAN --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Pendaftaran
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Pendaftaran --}}
        <a href="{{ route('admin.pendaftaran.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }} group"
           data-tooltip="Pendaftaran">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Pendaftaran</span>
        </a>

        {{-- GROUP: MONITORING --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Monitoring
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Laporan --}}
        <a href="{{ route('admin.laporan.index') }}"
           class="sidebar-menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }} group"
           data-tooltip="Laporan">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Laporan</span>
        </a>

        {{-- GROUP: SISTEM --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Sistem
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Notifikasi --}}
        <a href="{{ route('admin.notifikasi.index') }}" class="sidebar-menu-item {{ request()->routeIs('admin.notifikasi.*') ? 'active' : '' }} group" data-tooltip="Notifikasi">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Notifikasi</span>
        </a>

    </nav>

    {{-- Collapse Toggle (Desktop Only) --}}
    <div class="hidden lg:flex items-center justify-center py-2.5 px-3"
         style="border-top: 1px solid var(--border-color);">
        <button id="sidebar-collapse-btn"
                onclick="toggleSidebar()"
                class="sidebar-collapse-btn">
            <svg id="collapse-icon" class="w-5 h-5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150 text-xs font-medium">Collapse</span>
        </button>
    </div>
</aside>
