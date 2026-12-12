{{-- Header Component (Role Orang Tua/Wali - Desain_Layout_Orangtua.md Bab 21) --}}
<header id="app-header"
        class="sticky top-0 z-30 h-16 backdrop-blur-xs flex items-center justify-between px-4 sm:px-6 transition-all duration-200"
        style="background-color: var(--bg-surface); border-bottom: 1px solid var(--border-color);">

    {{-- Left Side: Toggle & Title / Context --}}
    <div class="flex items-center gap-3">
        {{-- Unified Sidebar Toggle (Mobile: Drawer, Desktop: Expand/Collapse) --}}
        <button id="sidebar-toggle-btn"
                onclick="handleSidebarToggle()"
                title="Toggle Navigasi"
                class="btn-icon-ghost">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        {{-- Page Context / Greeting Orang Tua (Bab 21 & 25 Desain_Layout_Orangtua.md) --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:gap-3">
            <div class="flex items-center gap-2">
                <h1 class="text-base sm:text-lg font-semibold tracking-tight leading-tight" style="color: var(--text-primary);">
                    @yield('page-title', 'Dashboard')
                </h1>
            </div>
        </div>
    </div>

    {{-- Right Side: Quick Theme Toggle, Notification & Profile --}}
    <div class="flex items-center gap-2">

        {{-- Quick Theme Toggle (Light / Dark) (Bab 24 Desain_Layout_Orangtua.md) --}}
        <button id="quick-theme-toggle"
                onclick="toggleQuickTheme()"
                title="Ganti Tema (Light / Dark)"
                class="btn-icon-ghost relative">
            {{-- Sun Icon (Shown in Dark Mode) --}}
            <svg id="theme-sun-icon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            {{-- Moon Icon (Shown in Light Mode) --}}
            <svg id="theme-moon-icon" class="w-5 h-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

        {{-- Notifikasi Orang Tua --}}
        @php
            $unreadOrtuNotif = Auth::check() ? \App\Models\Notifikasi::where('user_id', Auth::id())->belumDibaca()->count() : 0;
        @endphp
        <a href="{{ route('orangtua.notifikasi.index') }}" class="btn-icon-ghost relative" title="Notifikasi Orang Tua">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            @if($unreadOrtuNotif > 0)
                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center text-[10px] font-bold bg-rose-500 text-white rounded-full ring-2 ring-[var(--bg-surface)]">
                    {{ $unreadOrtuNotif > 99 ? '99+' : $unreadOrtuNotif }}
                </span>
            @endif
        </a>

        @php
            $headerOrangtua = $currentOrangtua ?? Auth::user();
            $headerAnakList = $headerOrangtua?->anaks ? $headerOrangtua->anaks->where('status_aktif', true) : collect();
            $headerAnakNames = $headerAnakList->pluck('nama_panggilan')->filter()->join(' & ') ?: ($headerAnakList->pluck('nama_lengkap')->first() ?? 'Anak');
        @endphp

        {{-- User Profile Container --}}
        <div class="relative" id="profile-dropdown-container">
            <button onclick="toggleProfileDropdown()"
                    class="profile-user-btn">
                <x-ui.avatar :name="$headerOrangtua?->name ?? 'Orang Tua'" :avatar="$headerOrangtua?->foto_url" size="md" class="!rounded-lg" />
                <div class="hidden sm:flex flex-col items-start text-left">
                    <span class="text-sm font-medium leading-tight" style="color: var(--text-primary);">{{ $headerOrangtua?->name ?? 'Orang Tua' }}</span>
                    <span class="text-[11px] leading-tight" style="color: var(--text-muted);">Wali {{ $headerAnakNames }}</span>
                </div>
                <svg class="hidden sm:block w-4 h-4 transition-transform duration-150"
                     id="profile-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                     style="color: var(--text-muted);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {{-- Profile Dropdown (Light / Dark / System Selector inside) --}}
            <div id="profile-dropdown"
                 class="absolute right-0 top-full mt-2 w-64 rounded-xl shadow-xl py-2 opacity-0 invisible translate-y-1 transition-all duration-150 z-50"
                 style="background-color: var(--dropdown-bg); border: 1px solid var(--border-color);">
                
                {{-- User Info Header --}}
                <div class="px-4 py-2.5" style="border-bottom: 1px solid var(--border-color);">
                    <p class="text-sm font-semibold" style="color: var(--text-primary);">{{ $headerOrangtua?->name ?? 'Orang Tua' }}</p>
                    <p class="text-xs" style="color: var(--text-muted);">{{ $headerOrangtua?->email ?? 'orangtua@daycare.com' }}</p>
                    <div class="mt-1.5 inline-flex items-center gap-1.5 text-[10px] font-medium px-2 py-0.5 rounded"
                         style="background-color: var(--menu-active-bg); color: var(--primary);">
                        <span>{{ $headerAnakList->count() }} Anak Terdaftar</span>
                    </div>
                </div>

                {{-- Links --}}
                <div class="py-1">
                    <a href="{{ route('orangtua.profil.index') }}" class="dropdown-link-item">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                </div>

                {{-- Theme Selector: Light / Dark / System (Bab 24 Desain_Layout_Orangtua.md) --}}
                <div class="px-4 py-2 my-1" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
                    <p class="text-[11px] font-semibold uppercase tracking-wider mb-2" style="color: var(--text-muted);">
                        Pilihan Tema
                    </p>
                    <div class="grid grid-cols-3 gap-1 p-1 rounded-lg" style="background-color: var(--bg-app); border: 1px solid var(--border-color);">
                        <button onclick="setTheme('light')" id="theme-btn-light"
                                class="py-1 px-2 rounded text-xs font-medium text-center transition-all">
                            Light
                        </button>
                        <button onclick="setTheme('dark')" id="theme-btn-dark"
                                class="py-1 px-2 rounded text-xs font-medium text-center transition-all">
                            Dark
                        </button>
                        <button onclick="setTheme('system')" id="theme-btn-system"
                                class="py-1 px-2 rounded text-xs font-medium text-center transition-all">
                            System
                        </button>
                    </div>
                </div>

                {{-- Logout Action --}}
                <div class="pt-1">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-[#DC2626] hover:bg-[#DC2626]/10 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>
