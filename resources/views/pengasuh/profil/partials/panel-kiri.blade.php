{{-- Kolom Kiri: Penugasan, Anak Asuh, & Statistik --}}
<div class="lg:col-span-5 space-y-6">

    {{-- Kartu Informasi Penugasan & Kontak --}}
    <x-ui.card title="Informasi Penugasan & Kontak">
        <x-slot:headerAction>
            <x-ui.badge variant="neutral" size="sm">Aktif</x-ui.badge>
        </x-slot:headerAction>

        <div class="space-y-3.5 text-xs">
            <div>
                <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Kelompok Kelas</span>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="font-bold text-sm" style="color: var(--text-primary);">
                        {{ $kelompok ? $kelompok->nama_kelompok : 'Belum Ditugaskan' }}
                    </span>
                    @if($kelompok)
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                            {{ $kelompok->rentang_usia }}
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Peran dalam Kelompok</span>
                <span class="font-semibold" style="color: var(--text-primary);">
                    {{ $isKoordinator ? 'Koordinator Kelompok' : 'Pengasuh Tim' }}
                </span>
            </div>

            <div class="pt-2 border-t" style="border-color: var(--border-color);">
                <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Alamat Email Login</span>
                <span class="font-semibold" style="color: var(--text-primary);">{{ $user->email }}</span>
            </div>

            <div>
                <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Nomor WhatsApp / HP</span>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="font-semibold text-emerald-600 dark:text-emerald-400">{{ $user->no_hp ?? '-' }}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">WA Orang Tua</span>
                </div>
                <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">
                    Nomor ini digunakan orang tua untuk menghubungi Anda via WhatsApp.
                </p>
            </div>

            <div>
                <span class="block text-[11px] font-medium" style="color: var(--text-muted);">Alamat Domisili</span>
                <span class="font-normal leading-relaxed" style="color: var(--text-secondary);">
                    {{ $user->alamat ?? 'Belum diisi' }}
                </span>
            </div>
        </div>
    </x-ui.card>

    {{-- Kartu Anak Asuh Tanggung Jawab --}}
    <x-ui.card title="Anak Asuh Tanggung Jawab">
        <x-slot:headerAction>
            <x-ui.badge variant="primary" size="sm">{{ $anaks->count() }} Anak Diploting</x-ui.badge>
        </x-slot:headerAction>

        @if($anaks->count() > 0)
            <div class="space-y-2.5">
                @foreach($anaks as $anak)
                    <div class="p-2.5 rounded-xl border flex items-center justify-between gap-3"
                         style="background-color: var(--bg-app); border-color: var(--border-color);">
                        <div class="flex items-center gap-2.5">
                            <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="sm" />
                            <div>
                                <h4 class="text-xs font-bold leading-tight" style="color: var(--text-primary);">
                                    {{ $anak->nama_lengkap }}
                                </h4>
                                <p class="text-[11px] mt-0.5" style="color: var(--text-secondary);">
                                    {{ $anak->usia }} • {{ $anak->jenis_kelamin === 'L' ? '👦 Laki-laki' : '👧 Perempuan' }}
                                </p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                            Diploting
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-4 text-center">
                <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 mb-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <p class="text-xs font-semibold" style="color: var(--text-primary);">Belum Ada Anak yang Diploting</p>
                <p class="text-[11px] mt-0.5" style="color: var(--text-muted);">
                    Admin belum memploting anak asuh secara personal ke akun Anda.
                </p>
            </div>
        @endif
    </x-ui.card>

    {{-- Kartu Ringkasan Statistik Kontribusi --}}
    <x-ui.card title="Statistik Catatan Operasional">
        <div class="grid grid-cols-2 gap-3 text-center">
            <div class="p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <span class="text-xl font-bold text-[var(--primary)]">{{ $totalAktivitas }}</span>
                <span class="block text-[11px] font-medium mt-0.5" style="color: var(--text-secondary);">Aktivitas Harian</span>
            </div>
            <div class="p-3 rounded-xl border" style="background-color: var(--bg-app); border-color: var(--border-color);">
                <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">{{ $totalKehadiran }}</span>
                <span class="block text-[11px] font-medium mt-0.5" style="color: var(--text-secondary);">Presensi Anak</span>
            </div>
        </div>
    </x-ui.card>

</div>
