<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Portal — Daycare UIN SSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uin.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-md px-4">
        {{-- Brand / Logo --}}
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 group">
                <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0 shadow-xs">
                    <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN SSC" class="w-full h-full object-contain">
                </div>
                <div class="text-left">
                    <span class="text-lg font-extrabold text-slate-900 tracking-tight block leading-tight">Daycare UIN SSC</span>
                    <span class="text-[11px] text-emerald-700 font-semibold tracking-wide block">UIN Siber Syekh Nurjati Cirebon</span>
                </div>
            </a>
            <h2 class="mt-4 text-xl font-bold tracking-tight text-slate-900">
                Masuk ke Akun Anda
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Silakan masukkan email dan kata sandi yang telah terdaftar.
            </p>
        </div>

        {{-- Main Login Card --}}
        <div class="bg-white py-7 px-5 sm:px-8 rounded-2xl border border-slate-200 shadow-xs">
            
            {{-- Alert Flash Notif --}}
            @if(session('success'))
                <div class="mb-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('email') border-rose-400 bg-rose-50/30 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               placeholder="••••••••"
                               class="w-full px-3.5 pr-10 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('password') border-rose-400 bg-rose-50/30 @enderror">
                        <button type="button"
                                onclick="togglePasswordVisibility('password', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors cursor-pointer"
                                aria-label="Lihat kata sandi"
                                tabindex="-1">
                            {{-- Icon Mata Terbuka (Lihat Kata Sandi) --}}
                            <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            {{-- Icon Mata Dicoret (Sembunyikan Kata Sandi) --}}
                            <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <span class="text-slate-600">Ingat saya</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 px-4 text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 active:scale-95 rounded-xl transition-all shadow-xs">
                        Masuk ke Akun
                    </button>
                </div>
            </form>

            {{-- [DEMO MODE] Akses Login Cepat 1-Klik khusus Admin (dikontrol oleh DEMO_QUICK_LOGIN di .env) --}}
            @if(config('app.demo_quick_login') && isset($demoUsers) && $demoUsers->isNotEmpty())
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Akses Cepat Admin
                        </span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-teal-50 text-teal-700 border border-teal-200">
                            1-Klik Masuk
                        </span>
                    </div>
                    <div class="space-y-2">
                        @foreach($demoUsers as $demoUser)
                            <form action="{{ route('demo.login', $demoUser) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:border-teal-400 hover:bg-teal-50/40 transition-all text-left group cursor-pointer">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-slate-800 truncate group-hover:text-teal-700">
                                                {{ $demoUser->name }}
                                            </span>
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border shrink-0 bg-emerald-100 text-emerald-800 border-emerald-200">
                                                Admin
                                            </span>
                                        </div>
                                        <span class="text-[11px] text-slate-400 block truncate">
                                            {{ $demoUser->email }}
                                        </span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 group-hover:text-teal-600 shrink-0 transition-transform group-hover:translate-x-0.5">
                                        &rarr;
                                    </span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Link Register --}}
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-600">
                    Belum memiliki akun orang tua?
                    <a href="{{ route('register') }}" class="font-bold text-teal-600 hover:text-teal-700 ml-1">
                        Daftar di sini
                    </a>
                </p>
                <div class="mt-3">
                    <a href="{{ route('landing') }}" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                if (eyeOpen) eyeOpen.classList.add('hidden');
                if (eyeClosed) eyeClosed.classList.remove('hidden');
                btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
            } else {
                input.type = 'password';
                if (eyeOpen) eyeOpen.classList.remove('hidden');
                if (eyeClosed) eyeClosed.classList.add('hidden');
                btn.setAttribute('aria-label', 'Lihat kata sandi');
            }
        }
    </script>
</body>
</html>

