@extends('layouts.orangtua')

@section('title', 'Profil Saya — Daycare UIN SSC')
@section('page-title', 'Profil Akun')

@section('content')
<div class="space-y-6 page-enter max-w-5xl mx-auto">

    {{-- Header Banner Profil --}}
    <x-ui.card>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <x-ui.avatar :name="$user->name" :avatar="$user->foto_url" size="lg" class="shadow-xs shrink-0" />
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight" style="color: var(--text-primary);">
                            {{ $user->name }}
                        </h1>
                        <x-ui.badge variant="primary">
                            Orang Tua / Wali
                        </x-ui.badge>
                    </div>
                    <p class="text-xs mt-1" style="color: var(--text-secondary);">
                        Terdaftar sejak <strong>{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</strong> • Akun aktif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('orangtua.pendaftaran.index') }}">
                    <x-ui.button variant="primary" size="sm" class="whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Daftar Anak Baru</span>
                    </x-ui.button>
                </a>
            </div>
        </div>
    </x-ui.card>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <x-ui.alert type="success" dismissible="true">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    @if(session('error'))
        <x-ui.alert type="danger" dismissible="true">
            {{ session('error') }}
        </x-ui.alert>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Kolom Kiri: Ringkasan Info & Anak Terdaftar (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            
            {{-- Kartu Ringkasan Informasi Kontak --}}
            <x-ui.card title="Informasi Kontak">
                <x-slot:headerAction>
                    <x-ui.badge variant="neutral" size="sm">Terverifikasi</x-ui.badge>
                </x-slot:headerAction>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Alamat Email</span>
                        <span class="font-semibold" style="color: var(--text-primary);">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Nomor WhatsApp / HP</span>
                        <span class="font-semibold" style="color: var(--text-primary);">{{ $user->no_hp ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Alamat Domisili</span>
                        <span class="font-normal leading-relaxed" style="color: var(--text-secondary);">{{ $user->alamat ?? 'Belum diisi' }}</span>
                    </div>
                </div>
            </x-ui.card>

            {{-- Kartu Daftar Anak Terdaftar --}}
            <x-ui.card title="Buah Hati Terdaftar">
                <x-slot:headerAction>
                    <x-ui.badge variant="primary" size="sm">{{ $anaks->count() }} Anak</x-ui.badge>
                </x-slot:headerAction>

                @if($anaks->count() > 0)
                    <div class="space-y-3">
                        @foreach($anaks as $anak)
                            <div class="p-3 rounded-xl border flex items-center justify-between gap-3"
                                 style="background-color: var(--bg-app); border-color: var(--border-color);">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="sm" />
                                    <div>
                                        <h4 class="text-xs font-bold leading-tight" style="color: var(--text-primary);">
                                            {{ $anak->nama_lengkap }}
                                        </h4>
                                        <p class="text-[11px] mt-0.5" style="color: var(--text-secondary);">
                                            {{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} • {{ $anak->kelompok ? $anak->kelompok->nama_kelompok : 'Belum diploting' }}
                                        </p>
                                    </div>
                                </div>
                                <x-ui.badge variant="success" size="sm" dot>Aktif</x-ui.badge>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-ui.empty-state
                        title="Belum Ada Anak Terdaftar"
                        description="Anda belum memiliki anak yang aktif terdaftar."
                        actionText="Daftarkan Anak Sekarang"
                        :actionHref="route('orangtua.pendaftaran.index')"
                    />
                @endif
            </x-ui.card>

        </div>

        {{-- Kolom Kanan: Form Edit Data Diri & Ganti Password (7 cols) --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Form Edit Data Profil --}}
            <x-ui.card title="Perbarui Informasi Akun" subtitle="Pastikan data kontak Anda selalu aktif agar pengasuh mudah menghubungi saat keadaan darurat.">
                <form action="{{ route('orangtua.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <x-ui.avatar :name="$user->name" :avatar="$user->foto_url" size="lg" class="shrink-0" />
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
                            @error('foto_profil')
                                <p class="text-[11px] text-rose-500">{{ $message }}</p>
                            @enderror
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
                               class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                               style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                        @error('name')
                            <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                        @enderror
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
                            @error('email')
                                <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                            @enderror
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
                                   class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                                   style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">
                            @error('no_hp')
                                <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="alamat" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                            Alamat Tempat Tinggal <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"
                                  required
                                  class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors resize-none"
                                  style="background-color: var(--bg-app); border-color: var(--border-color); color: var(--text-primary);">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2 flex justify-end">
                        <x-ui.button type="submit" variant="primary" size="sm">
                            Simpan Perubahan Profil
                        </x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            {{-- Form Ganti Password --}}
            <x-ui.card title="Keamanan Akun & Kata Sandi" subtitle="Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.">
                <form action="{{ route('orangtua.profil.password') }}" method="POST" class="space-y-4">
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
                        @error('current_password')
                            <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                        @enderror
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
                            @error('password')
                                <p class="mt-1 text-[11px] text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold mb-1.5" style="color: var(--text-primary);">
                                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   placeholder="Ketik ulang kata sandi baru"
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

    </div>

</div>
@endsection
