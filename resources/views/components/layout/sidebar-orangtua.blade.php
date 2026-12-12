{{-- Sidebar Component (Perspektif Orang Tua/Wali - Desain_Layout_Orangtua.md) --}}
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

    {{-- Logo / Brand (Collapsed: Icon saja; Expanded: Icon + Nama Portal Orang Tua) --}}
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
                    Portal Orang Tua
                </span>
            </div>
        </div>
    </div>

    {{-- Navigation List (Bab 7 & 22 Desain_Layout_Orangtua.md) --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-3 px-3 space-y-1 sidebar-scrollbar">

        {{-- 1. Dashboard (Menu Utama, di luar group) --}}
        <a href="{{ route('orangtua.dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }} group" data-tooltip="Dashboard">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Dashboard</span>
        </a>

        {{-- GROUP: ANAK SAYA --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Anak Saya
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Anak Saya --}}
        <a href="{{ route('orangtua.anak.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.anak.*') ? 'active' : '' }} group" data-tooltip="Anak Saya">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Anak Saya</span>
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
        <a href="{{ route('orangtua.kehadiran.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.kehadiran.*') ? 'active' : '' }} group" data-tooltip="Kehadiran">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Kehadiran</span>
        </a>

        {{-- Aktivitas Anak --}}
        <a href="{{ route('orangtua.aktivitas.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.aktivitas.*') ? 'active' : '' }} group" data-tooltip="Aktivitas Anak">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Aktivitas Anak</span>
        </a>

        {{-- Makan --}}
        <a href="{{ route('orangtua.makan.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.makan.*') ? 'active' : '' }} group" data-tooltip="Makan">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Makan</span>
        </a>

        {{-- Tidur --}}
        <a href="{{ route('orangtua.tidur.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.tidur.*') ? 'active' : '' }} group" data-tooltip="Tidur">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Tidur</span>
        </a>

        {{-- Kondisi Anak --}}
        <a href="{{ route('orangtua.kondisi.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.kondisi.*') ? 'active' : '' }} group" data-tooltip="Kondisi Anak">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Kondisi Anak</span>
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
        <a href="{{ route('orangtua.pendaftaran.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.pendaftaran.*') ? 'active' : '' }} group" data-tooltip="Pendaftaran">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Pendaftaran</span>
        </a>

        {{-- GROUP: LAINNYA --}}
        <div class="sidebar-group-header pt-3 pb-1 px-3">
            <span class="sidebar-label text-[11px] font-semibold uppercase tracking-wider transition-opacity duration-150"
                  style="color: var(--text-muted);">
                Lainnya
            </span>
            <div class="sidebar-collapsed-divider hidden w-6 h-px mx-auto my-1" style="background-color: var(--border-color);"></div>
        </div>

        {{-- Notifikasi --}}
        <a href="{{ route('orangtua.notifikasi.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.notifikasi.*') ? 'active' : '' }} group" data-tooltip="Notifikasi">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Notifikasi</span>
        </a>

        {{-- Profil Saya --}}
        <a href="{{ route('orangtua.profil.index') }}" class="sidebar-menu-item {{ request()->routeIs('orangtua.profil.*') ? 'active' : '' }} group" data-tooltip="Profil Saya">
            <div class="sidebar-menu-icon">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <span class="sidebar-label whitespace-nowrap transition-opacity duration-150">Profil Saya</span>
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
