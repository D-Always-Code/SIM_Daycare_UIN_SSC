{{-- Kolom Kanan: Form Edit Data Diri & Ganti Password --}}
<div class="lg:col-span-7 space-y-6">

    {{-- Form Edit Data Profil --}}
    <x-ui.card title="Perbarui Informasi Akun" subtitle="Pastikan kontak Anda selalu aktif agar orang tua dan admin mudah berkoordinasi.">
        <form action="{{ route('pengasuh.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <x-ui.avatar :name="$user->name" :avatar="$user->foto_url" size="lg" class="shrink-0 !rounded-xl" />
                <div class="flex-1 min-w-0 space-y-1.5">
                    <label for="foto_profil" class="block text-xs font-semibold" style="color: var(--text-primary);">
                        Foto Profil <span class="font-normal text-[11px]" style="color: var(--text-muted);">(Opsional, JPG/PNG/WEBP maks 2 MB)</span>
                    </label>
                    <input type="file"
                           id="foto_profil"
                           name="foto_profil"
                           accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:cursor-pointer"
                           style="color: var(--text-secondary);">
                    @if($user->foto_url)
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-500 cursor-pointer pt-0.5">
                            <input type="checkbox" name="hapus_foto" value="1" class="rounded">
                            Hapus foto profil saat ini
                        </label>
                    @endif
                    @if(isset($errors) && $errors->has('foto_profil'))
                        <p class="text-[11px] text-rose-500">{{ $errors->first('foto_profil') }}</p>
                    @endif
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       required
                       placeholder="Nama pengasuh"
                       class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                       style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                @if(isset($errors) && $errors->has('name'))
                    <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('name') }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                           style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                    @if(isset($errors) && $errors->has('email'))
                        <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                        Nomor WhatsApp / HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel"
                           id="no_hp"
                           name="no_hp"
                           value="{{ old('no_hp', $user->no_hp) }}"
                           required
                           placeholder="0812xxxxxxxx"
                           class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                           style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                    @if(isset($errors) && $errors->has('no_hp'))
                        <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('no_hp') }}</p>
                    @endif
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                    Alamat Domisili
                </label>
                <textarea id="alamat"
                          name="alamat"
                          rows="3"
                          placeholder="Alamat domisili pengasuh..."
                          class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors resize-none"
                          style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">{{ old('alamat', $user->alamat) }}</textarea>
                @if(isset($errors) && $errors->has('alamat'))
                    <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('alamat') }}</p>
                @endif
            </div>

            <div class="pt-2 flex justify-end">
                <x-ui.button type="submit" variant="primary" size="sm">
                    Simpan Perubahan Profil
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Form Ganti Password --}}
    <x-ui.card title="Keamanan Akun & Kata Sandi" subtitle="Perbarui kata sandi secara berkala untuk menjaga keamanan akses sistem daycare.">
        <form action="{{ route('pengasuh.profil.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                    Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                </label>
                <input type="password"
                       id="current_password"
                       name="current_password"
                       required
                       placeholder="••••••••"
                       class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                       style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                @if(isset($errors) && $errors->has('current_password'))
                    <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('current_password') }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                        Kata Sandi Baru <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimal 6 karakter"
                           class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                           style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                    @if(isset($errors) && $errors->has('password'))
                        <p class="mt-1 text-[11px] text-rose-500">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                        Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi kata sandi baru"
                           class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                           style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <x-ui.button type="submit" variant="secondary" size="sm">
                    Perbarui Kata Sandi
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

</div>
