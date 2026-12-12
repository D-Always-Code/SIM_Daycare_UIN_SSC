<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Orang Tua — Daycare UIN SSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uin.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-xl px-4">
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
                Pendaftaran Akun Orang Tua
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Lengkapi formulir berikut untuk membuat akun wali dan mendaftarkan buah hati Anda.
            </p>
        </div>

        {{-- Main Register Card --}}
        <div class="bg-white py-7 px-5 sm:px-8 rounded-2xl border border-slate-200 shadow-xs">
            
            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Input Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap Orang Tua / Wali <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           placeholder="Contoh: Sarah Nabilah, S.E."
                           class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('name') border-rose-400 bg-rose-50/30 @enderror">
                    @error('name')
                        <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row Email & No HP --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat Email Aktif <span class="text-rose-500">*</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="nama@email.com"
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('email') border-rose-400 bg-rose-50/30 @enderror">
                        @error('email')
                            <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input No HP / WhatsApp --}}
                    <div>
                        <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nomor WhatsApp / HP <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel"
                               id="no_hp"
                               name="no_hp"
                               value="{{ old('no_hp') }}"
                               required
                               placeholder="Contoh: 081234567890"
                               class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('no_hp') border-rose-400 bg-rose-50/30 @enderror">
                        @error('no_hp')
                            <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Input Alamat Lengkap --}}
                <div>
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Domisili Tempat Tinggal <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="2"
                              required
                              placeholder="Masukkan nama jalan, nomor rumah, RT/RW, kelurahan, dan kota..."
                              class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors resize-none @error('alamat') border-rose-400 bg-rose-50/30 @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row Password & Konfirmasi --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   placeholder="Minimal 6 karakter"
                                   class="w-full px-3.5 pr-10 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors @error('password') border-rose-400 bg-rose-50/30 @enderror">
                            <button type="button"
                                    onclick="togglePasswordVisibility('password', this)"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors cursor-pointer"
                                    aria-label="Lihat kata sandi"
                                    tabindex="-1">
                                {{-- Icon Mata Terbuka --}}
                                <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                {{-- Icon Mata Dicoret --}}
                                <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Ulangi Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   placeholder="Ketik ulang kata sandi"
                                   class="w-full px-3.5 pr-10 py-2.5 text-xs rounded-xl border border-slate-300 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 outline-none transition-colors">
                            <button type="button"
                                    onclick="togglePasswordVisibility('password_confirmation', this)"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition-colors cursor-pointer"
                                    aria-label="Lihat kata sandi"
                                    tabindex="-1">
                                {{-- Icon Mata Terbuka --}}
                                <svg class="w-4 h-4 eye-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                {{-- Icon Mata Dicoret --}}
                                <svg class="w-4 h-4 eye-closed hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Ketentuan Pendaftaran --}}
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-500 leading-relaxed">
                    Dengan mendaftar, Anda menyetujui bahwa data ini akan digunakan untuk keperluan komunikasi harian, pemantauan anak asuh, dan verifikasi keamanan penjemputan resmi.
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 px-4 text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 rounded-xl transition-colors shadow-xs">
                        Daftarkan Akun Sekarang &rarr;
                    </button>
                </div>
            </form>

            {{-- Link Login --}}
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-600">
                    Sudah memiliki akun terdaftar?
                    <a href="{{ route('login') }}" class="font-bold text-teal-600 hover:text-teal-700 ml-1">
                        Masuk di sini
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

