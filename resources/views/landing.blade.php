<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daycare UIN Siber Syekh Nurjati Cirebon (UIN SSC) — Pengasuhan Hangat, Cerdas & Berakhlak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uin.png') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#059669 0.5px, transparent 0.5px), radial-gradient(#059669 0.5px, #ffffff 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 0.03;
        }
    </style>
</head>
<body class="bg-[#FBFDFB] text-slate-800 antialiased font-sans selection:bg-emerald-500 selection:text-white flex flex-col min-h-screen">

    {{-- Main Navbar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-emerald-100/80 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-18 flex items-center justify-between">
            
            {{-- Brand Logo with Campus Identity --}}
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white border border-emerald-100 p-1 flex items-center justify-center shadow-xs group-hover:scale-105 transition-all shrink-0">
                    <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN SSC" class="w-full h-full object-contain">
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight block leading-tight group-hover:text-emerald-700 transition-colors font-display">
                            Daycare <span class="text-emerald-700">UIN SSC</span>
                        </span>
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-slate-500 font-medium block">UIN Siber Syekh Nurjati Cirebon</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#keunggulan" class="hover:text-emerald-700 transition-colors py-1">Keunggulan</a>
                <a href="#program" class="hover:text-emerald-700 transition-colors py-1">Program Usia</a>
                <a href="#rutinitas" class="hover:text-emerald-700 transition-colors py-1">Rutinitas Harian</a>
                <a href="#fasilitas" class="hover:text-emerald-700 transition-colors py-1">Fasilitas</a>
                <a href="#paket" class="hover:text-emerald-700 transition-colors py-1">Paket Layanan</a>
                <a href="#faq" class="hover:text-emerald-700 transition-colors py-1">FAQ</a>
            </nav>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3">
                @auth
                    @php
                        $user = Auth::user();
                        $dashboardRoute = match($user->role) {
                            'admin' => route('admin.dashboard'),
                            'pengasuh' => route('pengasuh.dashboard'),
                            'orangtua' => route('orangtua.dashboard'),
                            default => route('landing'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:scale-95 rounded-xl transition-all shadow-md shadow-emerald-700/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard ({{ Str::limit($user->name, 12) }})</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 text-xs font-bold text-slate-700 hover:text-emerald-700 hover:bg-emerald-50 rounded-xl transition-all">
                        Masuk Portal
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:scale-95 rounded-xl transition-all shadow-md shadow-emerald-700/25">
                        <span>Daftar Akun</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endauth

                {{-- Mobile Menu Trigger --}}
                <button type="button" 
                        onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-600" 
                        aria-label="Toggle navigation">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer Menu --}}
        <div id="mobile-menu" class="hidden lg:hidden border-t border-emerald-100 bg-white px-5 pt-3 pb-6 space-y-2 shadow-xl">
            <a href="#keunggulan" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Keunggulan Layanan</a>
            <a href="#program" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Program Usia</a>
            <a href="#rutinitas" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Rutinitas Harian</a>
            <a href="#fasilitas" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Standar Fasilitas</a>
            <a href="#paket" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Paket Layanan</a>
            <a href="#faq" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Pertanyaan Umum (FAQ)</a>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative pt-6 pb-12 sm:pt-8 sm:pb-16 bg-gradient-to-b from-emerald-50/60 via-white to-slate-50 border-b border-emerald-100/60 overflow-hidden">
        {{-- Subtle decorative blurs --}}
        <div class="absolute top-4 left-1/3 -translate-x-1/2 w-96 h-96 bg-emerald-200/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-4 right-8 w-80 h-80 bg-amber-100/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                
                {{-- Left Text Column --}}
                <div class="lg:col-span-7 space-y-4 sm:space-y-5 text-center lg:text-left">

                    {{-- Institutional Badge --}}
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100/80 border border-emerald-200/90 text-emerald-900 text-[11px] sm:text-xs font-bold shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Layanan Pengasuhan Resmi Kampus UIN SSC</span>
                        </span>
                    </div>

                    {{-- Main Headline --}}
                    <h1 class="text-2xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-slate-900 tracking-tight leading-[1.2] font-display">
                        Rumah Kedua Buah Hati yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-600">Hangat, Cerdas, & Berakhlak.</span>
                    </h1>

                    {{-- Description --}}
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Hadir di lingkungan kampus UIN Siber Syekh Nurjati Cirebon untuk memberikan ketenangan bagi Ayah & Bunda saat beraktivitas. Didukung stimulasi terarah, gizi halal sehat, dan pantauan harian real-time via portal terpadu.
                    </p>

                    {{-- Call To Actions --}}
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-1">
                        @auth
                            <a href="{{ $dashboardRoute }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:scale-95 rounded-xl transition-all shadow-md shadow-emerald-700/20">
                                <span>Buka Dashboard Anda</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:scale-95 rounded-xl transition-all shadow-md shadow-emerald-700/20">
                                <span>Daftarkan Anak Sekarang</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Daycare%20UIN%20SSC,%20saya%20ingin%20konsultasi%20dan%20informasi%20pendaftaran"
                               target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2.5 sm:px-5 sm:py-3 text-xs sm:text-sm font-bold text-emerald-800 bg-white hover:bg-emerald-50 active:scale-95 border border-emerald-200/90 rounded-xl transition-all shadow-2xs">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.49 1.199.533 1.287.043.088.072.19.014.305-.058.115-.087.187-.173.289l-.26.309c-.087.096-.179.201-.077.375.101.174.449.741.964 1.201.662.591 1.221.774 1.394.861.174.086.275.072.376-.044.102-.115.434-.506.549-.68.116-.173.232-.144.39-.086.159.058 1.009.476 1.182.563.173.086.289.13.332.202.043.073.043.419-.101.824z"/></svg>
                                <span>Konsultasi WhatsApp</span>
                            </a>
                        @endauth
                    </div>

                    {{-- Trust Indicators & Stats --}}
                    <div class="pt-5 sm:pt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 border-t border-emerald-100/80">
                        <div class="p-1.5 text-center lg:text-left">
                            <p class="text-xl sm:text-2xl font-extrabold text-emerald-700 tracking-tight font-display">{{ $totalAnak > 0 ? $totalAnak : '25+' }}</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Anak Asuh Aktif</p>
                        </div>
                        <div class="p-1.5 text-center lg:text-left">
                            <p class="text-xl sm:text-2xl font-extrabold text-emerald-700 tracking-tight font-display">1 : 4</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Rasio Bayi / Guru</p>
                        </div>
                        <div class="p-1.5 text-center lg:text-left">
                            <p class="text-xl sm:text-2xl font-extrabold text-emerald-700 tracking-tight font-display">{{ $totalPengasuh > 0 ? $totalPengasuh : '8' }}</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Pengasuh Terlatih</p>
                        </div>
                        <div class="p-1.5 text-center lg:text-left">
                            <p class="text-xl sm:text-2xl font-extrabold text-emerald-700 tracking-tight font-display">100%</p>
                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Halal & Thayyib</p>
                        </div>
                    </div>
                </div>

                {{-- Right Institutional Showcase Card (Logo & Identitas UIN SSC) --}}
                <div class="lg:col-span-5">
                    <div class="relative bg-white rounded-2xl sm:rounded-3xl border border-emerald-100/90 p-6 sm:p-7 shadow-lg shadow-emerald-950/5 text-center flex flex-col items-center justify-center transition-all duration-300 hover:shadow-xl hover:border-emerald-200">
                        
                        {{-- Subtle background glow --}}
                        <div class="absolute -top-8 -right-8 w-32 h-32 bg-emerald-100/35 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-amber-100/25 rounded-full blur-2xl pointer-events-none"></div>

                        {{-- Logo Showcase (Image Fallback to Styled Vector Crest) --}}
                        <div class="relative mb-3">
                            @if(file_exists(public_path('images/logo-uin.png')))
                                <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN Siber Syekh Nurjati Cirebon" class="w-24 h-24 sm:w-28 sm:h-28 object-contain mx-auto drop-shadow-sm">
                            @elseif(file_exists(public_path('images/logo.png')))
                                <img src="{{ asset('images/logo.png') }}" alt="Logo Daycare UIN SSC" class="w-24 h-24 sm:w-28 sm:h-28 object-contain mx-auto drop-shadow-sm">
                            @else
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-br from-emerald-600 via-teal-700 to-emerald-800 text-white flex items-center justify-center shadow-md shadow-emerald-800/20 mx-auto border-2 border-emerald-50">
                                    <svg class="w-10 h-10 sm:w-12 sm:h-12 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Verified Badge --}}
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 mt-3 shadow-2xs">
                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span>Unit Resmi Kampus UIN SSC</span>
                            </span>
                        </div>

                        {{-- Campus Title --}}
                        <div class="space-y-1 max-w-xs">
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 font-display tracking-tight leading-snug">
                                UIN Siber Syekh Nurjati Cirebon
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-500 font-normal leading-normal">
                                Universitas Islam Negeri Berbasis Siber Pertama di Indonesia
                            </p>
                        </div>

                        {{-- Key Highlights Pills (Clean & Simple) --}}
                        <div class="w-full mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2.5 text-left">
                            <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-100 flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-[11px] font-bold text-slate-800">Berakhlak Islami</h4>
                                    <p class="text-[9.5px] text-slate-500">Adab & Doa Harian</p>
                                </div>
                            </div>

                            <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-100 flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-amber-100/80 text-amber-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-[11px] font-bold text-slate-800">Pengasuh Terlatih</h4>
                                    <p class="text-[9.5px] text-slate-500">Rasio Aman 1:4</p>
                                </div>
                            </div>
                        </div>

                        {{-- Simple Tagline Box --}}
                        <div class="mt-3 w-full py-2 px-3 bg-emerald-50/70 rounded-xl border border-emerald-100/80 text-[10.5px] font-medium text-emerald-800 text-center">
                            Terbuka untuk Sivitas Akademika Kampus & Masyarakat Umum
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Keunggulan Utama (4 Pilar Daycare UIN SSC) --}}
    <section id="keunggulan" class="py-18 sm:py-24 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Keunggulan Layanan</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Mengapa Mempercayakan Buah Hati di Daycare UIN SSC?</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Kombinasi nilai-nilai Islami yang ramah anak, keilmuan PAUD teruji, serta dukungan teknologi digital.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                {{-- Pilar 1 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 hover:border-emerald-400 hover:bg-white hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center mb-5 shadow-xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 font-display">Pembiasaan Adab & Nilai Islami</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                            Penanaman adab harian sejak dini: membaca doa sebelum beraktivitas, pengenalan huruf hijaiyah metode ceria, hafalan surat pendek ringan, dan saling berbagi.
                        </p>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-700 mt-4 block">Nilai Karakter Mulia</span>
                </div>

                {{-- Pilar 2 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 hover:border-emerald-400 hover:bg-white hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-100/80 text-amber-700 flex items-center justify-center mb-5 shadow-xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 font-display">Stimulasi Holistik & Sensori</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                            Kurikulum stimulasi motorik kasar, motorik halus, kognitif, bahasa, dan sosio-emosional yang disesuaikan dengan kurva tumbuh kembang emas (Golden Age).
                        </p>
                    </div>
                    <span class="text-[11px] font-bold text-amber-700 mt-4 block">Metode PAUD Teruji</span>
                </div>

                {{-- Pilar 3 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 hover:border-emerald-400 hover:bg-white hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-teal-100/80 text-teal-700 flex items-center justify-center mb-5 shadow-xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 font-display">Portal Terpadu & Transparan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                            Orang tua dapat memantau presensi, porsi makan, durasi tidur siang, perkembangan harian, serta foto kegiatan secara langsung melalui portal resmi Daycare UIN SSC.
                        </p>
                    </div>
                    <span class="text-[11px] font-bold text-teal-700 mt-4 block">Pantauan Real-time HP</span>
                </div>

                {{-- Pilar 4 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 hover:border-emerald-400 hover:bg-white hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-100/80 text-rose-700 flex items-center justify-center mb-5 shadow-xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 font-display">Keamanan & Higienitas Ketat</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                            Protokol sanitasi harian, filter udara, sterilisasi peralatan bayi, ruang ber-AC bersih, serta verifikasi penjemput resmi berlapis anti-salah serah anak.
                        </p>
                    </div>
                    <span class="text-[11px] font-bold text-rose-700 mt-4 block">Proteksi Penuh 24/7</span>
                </div>

            </div>
        </div>
    </section>

    {{-- Program Usia Section (Dynamic Kelompok) --}}
    <section id="program" class="py-18 sm:py-24 bg-[#FBFDFB] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Program Kelompok Usia</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Pengasuhan Sesuai Tahap Perkembangan</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Setiap kelompok usia memiliki ruang terpisah, kurikulum stimulasi spesifik, dan rasio pendamping yang aman.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($kelompoks as $kelompok)
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-7 flex flex-col justify-between hover:border-emerald-500 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                        <div>
                            {{-- Header Card --}}
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3.5 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ $kelompok->rentang_usia }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400">
                                    Kapasitas: {{ $kelompok->kapasitas_maksimal }} Anak
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 font-display">{{ $kelompok->nama_kelompok }}</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                {{ $kelompok->deskripsi ?? 'Pendampingan tumbuh kembang dengan stimulasi motorik, sensorik, serta pola tidur dan makan yang terjaga.' }}
                            </p>

                            {{-- Highlight List --}}
                            <div class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Pengasuh Utama:</span>
                                    <span class="font-bold text-slate-800">{{ $kelompok->pengasuhUtama->name ?? 'Tim Pengasuh UIN SSC' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Jumlah Tim Pendamping:</span>
                                    <span class="font-bold text-emerald-700">{{ $kelompok->pengasuhs->count() > 0 ? $kelompok->pengasuhs->count() . ' Pengasuh' : 'Tersertifikasi' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Status Anak Terdaftar:</span>
                                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        {{ $kelompok->anaks_count }} Anak Aktif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-5 border-t border-slate-100">
                            <a href="{{ route('register') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 active:scale-95 transition-all shadow-md shadow-emerald-700/20">
                                <span>Daftarkan ke Kelompok Ini</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Default Fallback Cards if DB is empty --}}
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-7 flex flex-col justify-between hover:border-emerald-500 hover:shadow-xl transition-all">
                        <div>
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200">3 – 12 Bulan</span>
                            <h3 class="text-xl font-bold text-slate-900 mt-4 font-display">Kelompok Bayi (Infant)</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">Fokus stimulasi sensori dasar, tummy time, jadwal tidur dan konsumsi ASI/MPASI higienis dengan rasio 1:3.</p>
                        </div>
                        <a href="{{ route('register') }}" class="mt-6 w-full text-center py-2.5 bg-emerald-700 text-white font-bold rounded-xl text-xs">Daftar Sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Rutinitas Harian Anak (A Day in Daycare UIN SSC) --}}
    <section id="rutinitas" class="py-18 sm:py-24 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Jadwal Terstruktur</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Sehari Penuh Makna di Daycare UIN SSC</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Jadwal harian tertata rapi menciptakan rasa aman, disiplin wajar, dan kebiasaan sehat bagi anak.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                {{-- Step 1 --}}
                <div class="relative p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80">
                    <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">07.00 - 08.00 WIB</span>
                    <h4 class="text-base font-bold text-slate-900 mt-3 font-display">Penyambutan & Morning Check</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Sapaan hangat pengasuh, pengecekan suhu tubuh, sterilisasi tangan, dan pencatatan presensi kedatangan di aplikasi.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="relative p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80">
                    <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">08.00 - 10.00 WIB</span>
                    <h4 class="text-base font-bold text-slate-900 mt-3 font-display">Berjemur, Senam & Doa Pagi</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Aktivitas fisik ringan di bawah matahari pagi, sarapan/snack buah sehat, dan pembiasaan membaca doa sehari-hari.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="relative p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80">
                    <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">10.00 - 11.30 WIB</span>
                    <h4 class="text-base font-bold text-slate-900 mt-3 font-display">Stimulasi Edukatif & Sensori</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Eksplorasi sensorik (cat jari non-toksik, pasir kinetik), stimulasi bahasa, bernyanyi bersama, dan pengenalan warna.
                    </p>
                </div>

                {{-- Step 4 --}}
                <div class="relative p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80">
                    <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">11.30 - 14.30 WIB</span>
                    <h4 class="text-base font-bold text-slate-900 mt-3 font-display">Makan Siang & Tidur Nyenyak</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Makan siang bergizi seimbang 4 bintang, membersihkan diri, lalu istirahat tidur siang di ruangan ber-AC hening dan nyaman.
                    </p>
                </div>

            </div>

            {{-- Jam Sore Banner --}}
            <div class="mt-8 p-6 rounded-3xl bg-emerald-50/70 border border-emerald-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Sore Hari (15.00 - 16.00 WIB): Mandi Segar & Penjemputan Aman</h4>
                        <p class="text-xs text-slate-600 mt-0.5">Anak mandi sore dengan air hangat, menikmati susu/snack, free play santai, hingga dijemput oleh orang tua resmi.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-emerald-800 bg-white px-4 py-2 rounded-xl shadow-xs border border-emerald-200 shrink-0">
                    Sistem Pick-up Validated
                </span>
            </div>
        </div>
    </section>

    {{-- Standar Fasilitas --}}
    <section id="fasilitas" class="py-18 sm:py-24 bg-[#FBFDFB] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Fasilitas Ramah Anak</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Lingkungan Nyaman, Sehat & Terjaga</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Setiap sudut dirancang dengan standar keamanan anak usia dini untuk meminimalkan risiko cedera.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- Fasilitas 1 --}}
                <div class="p-7 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:border-emerald-400 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Ruang Istirahat Ber-AC & Hening</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Kamar tidur terpisah untuk bayi dan batita, dilengkapi kasur higienis bertaraf medis, sprei lembut bebas alergen, dan sirkulasi udara bersih (air purifier).
                    </p>
                </div>

                {{-- Fasilitas 2 --}}
                <div class="p-7 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:border-emerald-400 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Indoor Soft-Play & Pojok Sensori</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Lantai dilapisi matras EVA ramah benturan, dilengkapi perosotan mini, kolam bola bersih, serta mainan edukatif bersertifikat SNI non-toxic.
                    </p>
                </div>

                {{-- Fasilitas 3 --}}
                <div class="p-7 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:border-emerald-400 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center text-xl mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 font-display">Dapur Gizi & Sterilisasi Higienis</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Penyajian makanan bersertifikat halal, peralatan pemanas ASI, sterilisasi UV botol dan alat makan bayi untuk memastikan standar higienitas optimal.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Paket Layanan (Fokus Paket Reguler Bulanan) --}}
    <section id="paket" class="py-18 sm:py-24 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Program Layanan</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Program Pengasuhan Daycare UIN SSC</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Fokus pada layanan penitipan anak reguler bulanan berkualitas tinggi dengan pendaftaran resmi secara online.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch max-w-5xl mx-auto">
                
                {{-- Paket Utama: Paket Reguler Full-Day (7 Kolom) --}}
                <div class="lg:col-span-7 p-8 sm:p-10 rounded-3xl bg-emerald-900 text-white border-2 border-emerald-600 flex flex-col justify-between shadow-xl relative">
                    <div class="absolute -top-3.5 left-8 bg-amber-400 text-slate-900 text-[10px] font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full shadow-sm">
                        Program Utama Resmi
                    </div>
                    <div>
                        <span class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Layanan Terpadu Bulanan</span>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mt-1 font-display">Paket Reguler (Full-Day)</h3>
                        <p class="text-xs sm:text-sm text-emerald-100/90 mt-2 leading-relaxed">
                            Pengasuhan harian rutin yang aman, stimulatif, dan terstruktur untuk ananda usia 6 bulan hingga 4 tahun.
                        </p>
                        
                        <div class="mt-6 py-5 border-y border-emerald-800 space-y-3 text-xs sm:text-sm text-emerald-100">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Senin – Jumat penuh (07.00 – 16.00 WIB)</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Makan Siang Gizi 4 Bintang + 2x Snack Sehat</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Tidur Siang Ruang Ber-AC & Mandi Air Hangat</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Kurikulum Edukatif Tematik & Stimulasi Motorik</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Akses Portal Monitoring Real-time & Dokumentasi Foto</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="mt-8 block text-center py-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-xl text-xs sm:text-sm transition-colors shadow-md">
                        Daftar Paket Reguler Online →
                    </a>
                </div>

                {{-- Batasan Sistem: Layanan Insidental Harian (5 Kolom) --}}
                <div class="lg:col-span-5 p-8 rounded-3xl bg-slate-50/90 border border-slate-200 flex flex-col justify-between hover:border-slate-300 transition-all">
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kebutuhan Mendesak</span>
                        <h3 class="text-xl font-bold text-slate-900 mt-1 font-display">Penitipan Insidental</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Layanan penitipan harian untuk dosen, staf, atau umum saat ada ujian, sidang, dinas luar, atau keperluan mendesak.
                        </p>
                        
                        <div class="mt-6 py-4 border-y border-slate-200/80 space-y-2.5 text-xs text-slate-600">
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Fleksibel harian sesuai kebutuhan orang tua</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Fasilitas & pengawasan sama dengan Paket Reguler</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Wajib konfirmasi ketersediaan kuota slot ke Admin (minimal H-1)</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pendaftaran dan pembayaran dilayani langsung di kantor daycare</span>
                            </div>
                        </div>
                    </div>

                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Daycare,%20saya%20ingin%20tanya%20ketersediaan%20slot%20penitipan%20insidental" target="_blank" class="mt-6 block text-center py-3 bg-white border border-slate-300 font-bold text-slate-800 rounded-xl text-xs hover:bg-slate-50 transition-colors shadow-xs">
                        Hubungi Admin Insidental via WhatsApp
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- Alur Pendaftaran 4 Langkah --}}
    <section class="py-18 sm:py-24 bg-[#FBFDFB] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Cara Bergabung</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">4 Langkah Mudah Menjadi Keluarga Daycare UIN SSC</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Proses pendaftaran transparan, cepat, dan terdata langsung ke sistem.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
                
                {{-- Step 1 --}}
                <div class="p-6 rounded-3xl bg-white border border-slate-200/90 text-center relative shadow-xs">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-extrabold flex items-center justify-center mx-auto mb-4 font-display">1</div>
                    <h4 class="text-sm font-bold text-slate-900">Registrasi Akun Online</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Buat akun orang tua di portal Daycare UIN SSC dan isi biodata awal buah hati serta data kontak darurat.</p>
                </div>

                {{-- Step 2 --}}
                <div class="p-6 rounded-3xl bg-white border border-slate-200/90 text-center relative shadow-xs">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-extrabold flex items-center justify-center mx-auto mb-4 font-display">2</div>
                    <h4 class="text-sm font-bold text-slate-900">Trial Day & Konsultasi</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Kunjungi lokasi Daycare di kampus UIN SSC, perkenalkan anak pada pengasuh dan observasi lingkungan.</p>
                </div>

                {{-- Step 3 --}}
                <div class="p-6 rounded-3xl bg-white border border-slate-200/90 text-center relative shadow-xs">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-extrabold flex items-center justify-center mx-auto mb-4 font-display">3</div>
                    <h4 class="text-sm font-bold text-slate-900">Verifikasi & Administrasi</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Pengelola memverifikasi data medis/alergi anak dan menetapkan kelompok usia binaan.</p>
                </div>

                {{-- Step 4 --}}
                <div class="p-6 rounded-3xl bg-white border border-slate-200/90 text-center relative shadow-xs">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-700 text-white font-extrabold flex items-center justify-center mx-auto mb-4 font-display">4</div>
                    <h4 class="text-sm font-bold text-slate-900">Mulai Masuk & Pantau Perkembangan</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Anak resmi mulai diasuh dan orang tua dapat memantau jurnal harian langsung dari gawai.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- Testimoni Orang Tua --}}
    <section class="py-18 sm:py-24 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Kata Orang Tua</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Ketenangan & Kepuasan Ayah Bunda</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Cerita nyata dari dosen, staf kampus, dan masyarakat yang mempercayakan buah hatinya di Daycare UIN SSC.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                {{-- Testimoni 1 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            ★★★★★
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                            "Sebagai dosen dengan jadwal mengajar dan riset padat, keberadaan Daycare di kampus UIN SSC sangat membantu. Saya bisa mengajar dengan tenang karena setiap jam bisa lihat foto anak makan dan main lewat portal Daycare."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs">
                            DR
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-slate-900">Dr. Rahmawati, M.Pd.</h5>
                            <span class="text-[11px] text-slate-500">Dosen FITK UIN SSC & Ibu Balita (3 th)</span>
                        </div>
                    </div>
                </div>

                {{-- Testimoni 2 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            ★★★★★
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                            "Pengasuhnya sangat telaten dan sabar. Anak saya yang tadinya susah makan sayur sekarang nafsu makannya meningkat. Nilai-nilai doa sebelum makan dan hafalan surat pendeknya juga terlatih dengan baik."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-xs">
                            AF
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-slate-900">Ahmad Fadillah, S.Kom.</h5>
                            <span class="text-[11px] text-slate-500">Tenaga Kependidikan UIN SSC</span>
                        </div>
                    </div>
                </div>

                {{-- Testimoni 3 --}}
                <div class="p-7 rounded-3xl bg-slate-50/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            ★★★★★
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                            "Saya warga sekitar Kesambi Cirebon. Awalnya ragu apakah warga non-kampus boleh mendaftar, ternyata sangat terbuka dan ramah. Sistem verifikasi penjemputnya sangat aman, tidak sembarang orang bisa ambil anak."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-sky-100 text-sky-800 font-bold flex items-center justify-center text-xs">
                            NV
                        </div>
                        <div>
                            <h5 class="text-xs font-bold text-slate-900">Novita Sari</h5>
                            <span class="text-[11px] text-slate-500">Wirausaha / Warga Kesambi Cirebon</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- FAQ Accordion --}}
    <section id="faq" class="py-18 sm:py-24 bg-[#FBFDFB] border-b border-slate-200/80">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Informasi Tambahan</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight font-display">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5">Temukan jawaban atas pertanyaan paling umum seputar pendaftaran dan pengasuhan.</p>
            </div>

            <div class="space-y-4">
                {{-- FAQ 1 --}}
                <details class="group bg-white rounded-2xl border border-slate-200/90 p-5 open:border-emerald-500 transition-all">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-900 cursor-pointer list-none">
                        <span>Berapa batas usia anak yang dapat diasuh di Daycare UIN SSC?</span>
                        <span class="ml-4 text-emerald-700 transition-transform group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">
                        Daycare UIN SSC menerima anak mulai usia 3 bulan (pasca cuti melahirkan) hingga 6 tahun (usia prasekolah). Anak akan ditempatkan di kelompok sesuai rentang usia: Bayi (Infant), Batita (Toddler), dan Balita (Preschool).
                    </p>
                </details>

                {{-- FAQ 2 --}}
                <details class="group bg-white rounded-2xl border border-slate-200/90 p-5 open:border-emerald-500 transition-all">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-900 cursor-pointer list-none">
                        <span>Apakah masyarakat umum di luar sivitas UIN SSC boleh mendaftar?</span>
                        <span class="ml-4 text-emerald-700 transition-transform group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">
                        Ya, sangat boleh! Daycare UIN SSC terbuka untuk dosen, pegawai kampus, mahasiswa, dan masyarakat umum di Kota/Kabupaten Cirebon dan sekitarnya.
                    </p>
                </details>

                {{-- FAQ 3 --}}
                <details class="group bg-white rounded-2xl border border-slate-200/90 p-5 open:border-emerald-500 transition-all">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-900 cursor-pointer list-none">
                        <span>Bagaimana jika anak memiliki pantangan alergi atau kondisi khusus?</span>
                        <span class="ml-4 text-emerald-700 transition-transform group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">
                        Semua pantangan makanan, alergi, dan riwayat kesehatan dicatat secara resmi di formulir pendaftaran dan sistem pengasuhan. Tim dapur dan pengasuh memiliki daftar pantangan khusus untuk setiap anak agar makanan yang dikonsumsi 100% aman.
                    </p>
                </details>

                {{-- FAQ 4 --}}
                <details class="group bg-white rounded-2xl border border-slate-200/90 p-5 open:border-emerald-500 transition-all">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-900 cursor-pointer list-none">
                        <span>Bagaimana mekanisme keamanan penjemputan anak?</span>
                        <span class="ml-4 text-emerald-700 transition-transform group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed border-t border-slate-100 pt-3">
                        Kami menerapkan protokol verifikasi resmi. Orang tua dapat mendaftarkan nama penjemput resmi (misalnya kakek/nenek/sopir) di portal Daycare lengkap dengan foto identitas. Pengasuh tidak akan menyerahkan anak kepada pihak yang belum terverifikasi tanpa konfirmasi langsung via telepon orang tua.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- CTA Final Pendaftaran --}}
    <section class="py-18 sm:py-24 bg-gradient-to-br from-emerald-900 via-teal-900 to-emerald-950 text-white relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative">
            
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-400 text-slate-900 shadow-sm">
                Tahun Ajaran Aktif Telah Dibuka
            </span>

            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight font-display">
                Berikan Pengasuhan Paling Nyaman & Aman Bagi Buah Hati Tercinta
            </h2>
            
            <p class="text-emerald-100/90 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Bergabunglah bersama puluhan keluarga yang telah merasakan ketenangan beraktivitas bersama Daycare UIN Siber Syekh Nurjati Cirebon.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 text-sm font-extrabold text-slate-900 bg-amber-400 hover:bg-amber-300 active:scale-95 rounded-2xl transition-all shadow-xl shadow-amber-400/20">
                    <span>Daftar Online Akun Orang Tua</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Daycare%20UIN%20SSC,%20saya%20ingin%20jadwalkan%20kunjungan"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-6 py-4 text-sm font-bold text-white bg-white/10 hover:bg-white/20 border border-white/20 rounded-2xl transition-all">
                    <span>Jadwalkan Kunjungan Lokasi</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="bg-slate-900 text-slate-400 py-16 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                
                {{-- Col 1: Campus Identity --}}
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-white p-1 flex items-center justify-center shrink-0 shadow-sm">
                            <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN SSC" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="text-base font-extrabold text-white tracking-tight font-display">Daycare UIN SSC</span>
                            <span class="block text-[11px] text-emerald-400 font-semibold">UIN Siber Syekh Nurjati Cirebon</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                        Layanan Pengasuhan dan Stimulasi Tumbuh Kembang Terpadu di bawah naungan UIN Siber Syekh Nurjati Cirebon. Menyediakan lingkungan asuh yang hangat, aman, berakhlak mulia, dan transparan bagi ayah dan bunda.
                    </p>
                    <div class="pt-2 flex items-center gap-3 text-xs text-slate-400">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-emerald-300">
                            ✓ Berakhlak Islami
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-emerald-300">
                            ✓ Terintegrasi Portal Real-time
                        </span>
                    </div>
                </div>

                {{-- Col 2: Quick Links --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-4">Navigasi Halaman</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#keunggulan" class="hover:text-white transition-colors">Keunggulan 4 Pilar</a></li>
                        <li><a href="#program" class="hover:text-white transition-colors">Program Kelompok Usia</a></li>
                        <li><a href="#rutinitas" class="hover:text-white transition-colors">Rutinitas Harian</a></li>
                        <li><a href="#fasilitas" class="hover:text-white transition-colors">Standar Fasilitas</a></li>
                        <li><a href="#paket" class="hover:text-white transition-colors">Paket & Skema Layanan</a></li>
                        <li><a href="#faq" class="hover:text-white transition-colors">Tanya Jawab (FAQ)</a></li>
                    </ul>
                </div>

                {{-- Col 3: Contact & Address --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-4">Kontak & Lokasi</h4>
                    <p class="text-xs text-slate-400 leading-relaxed space-y-2">
                        <span class="block font-medium text-slate-300">Gedung Daycare Terpadu UIN SSC</span>
                        <span class="block">Jl. Perjuangan, Sunyaragi, Kec. Kesambi, Kota Cirebon, Jawa Barat 45132</span>
                        <span class="block text-slate-400">Senin – Jumat: 07.00 - 16.00 WIB</span>
                        <span class="block text-emerald-400 font-semibold pt-1">WhatsApp: +62 812-3456-7890</span>
                        <span class="block text-slate-400">Email: daycare@syekhnurjati.ac.id</span>
                    </p>
                </div>

            </div>

            <div class="mt-12 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} Daycare UIN Siber Syekh Nurjati Cirebon. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="hover:text-slate-300">Portal Pengasuh</a>
                    <a href="{{ route('login') }}" class="hover:text-slate-300">Portal Orang Tua</a>
                    <a href="{{ route('login') }}" class="hover:text-slate-300">Admin Daycare</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
