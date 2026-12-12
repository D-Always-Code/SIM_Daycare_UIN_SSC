{{-- TRACKER TARGET 2 FOTO DOKUMENTASI ANANDA (PERSPEKTIF ORANG TUA - READ ONLY) --}}
<div class="space-y-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <h2 class="text-sm font-bold tracking-tight" style="color: var(--text-primary);">
                Dokumentasi Foto Kegiatan Harian
            </h2>
            <x-ui.badge variant="neutral">Target 2 Foto / Hari</x-ui.badge>
        </div>
        <span class="text-xs hidden sm:inline" style="color: var(--text-secondary);">
            Klik foto untuk memperbesar tampilan
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
        @forelse($anakList as $anak)
            <div class="p-3.5 rounded-xl border flex flex-col justify-between gap-2.5 transition-all hover:shadow-xs"
                 style="background-color: var(--bg-surface); border-color: var(--border-color);">
                
                {{-- Header Kartu Anak --}}
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <x-ui.avatar :name="$anak->nama_lengkap" :avatar="$anak->foto_url" size="sm" class="shrink-0" />
                        <div class="min-w-0">
                            <h3 class="text-xs font-bold leading-tight truncate" style="color: var(--text-primary);" title="{{ $anak->nama_lengkap }}">
                                {{ $anak->nama_lengkap }}
                            </h3>
                            <span class="text-[10px] block mt-0.5 truncate" style="color: var(--text-muted);">
                                {{ $anak->usia }} • {{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                @if($anak->kelompok)
                                    • {{ $anak->kelompok->nama_kelompok }}
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- Badge Progress Foto --}}
                    @if($anak->status_foto === 'lengkap')
                        <x-ui.badge variant="success" size="sm">2/2 Lengkap ✅</x-ui.badge>
                    @elseif($anak->status_foto === 'kurang')
                        <x-ui.badge variant="warning" size="sm">1/2 Kurang 1</x-ui.badge>
                    @else
                        <x-ui.badge variant="neutral" size="sm">0/2 Foto</x-ui.badge>
                    @endif
                </div>

                {{-- 2 Slot Thumbnail Foto Dokumentasi (Read Only) --}}
                <div class="grid grid-cols-2 gap-2">
                    @php
                        $fotos = $anak->foto_items->values();
                    @endphp

                    {{-- Slot Foto 1 --}}
                    @if(isset($fotos[0]))
                        @php
                            $fotoPath1 = asset($fotos[0]->foto_url);
                        @endphp
                        <div
                            onclick="openDetailAktivitasModal('{{ addslashes($anak->nama_lengkap) }}', 'Dokumentasi Foto Ananda', '{{ \Carbon\Carbon::parse($fotos[0]->waktu)->format('H:i') }}', 'Dokumentasi', 'Foto dokumentasi kegiatan ananda di daycare.', '{{ $fotoPath1 }}')"
                            class="relative group aspect-4/3 rounded-lg overflow-hidden border bg-black/5 cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Klik untuk memperbesar"
                        >
                            <img src="{{ $fotoPath1 }}" alt="Foto 1 {{ $anak->nama_lengkap }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-between p-1.5">
                                <span class="text-[10px] text-white font-mono font-semibold">⏰ {{ \Carbon\Carbon::parse($fotos[0]->waktu)->format('H:i') }}</span>
                                <span class="text-[10px] text-white bg-white/20 px-1.5 py-0.5 rounded">🔍 Lihat</span>
                            </div>
                        </div>
                    @else
                        <div class="aspect-4/3 rounded-lg border border-dashed flex flex-col items-center justify-center gap-1 text-slate-400 select-none"
                             style="border-color: var(--border-color); background-color: var(--bg-app);">
                            <svg class="w-4 h-4 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-[10px] text-slate-400">Menunggu foto 1</span>
                        </div>
                    @endif

                    {{-- Slot Foto 2 --}}
                    @if(isset($fotos[1]))
                        @php
                            $fotoPath2 = asset($fotos[1]->foto_url);
                        @endphp
                        <div
                            onclick="openDetailAktivitasModal('{{ addslashes($anak->nama_lengkap) }}', 'Dokumentasi Foto Ananda', '{{ \Carbon\Carbon::parse($fotos[1]->waktu)->format('H:i') }}', 'Dokumentasi', 'Foto dokumentasi kegiatan ananda di daycare.', '{{ $fotoPath2 }}')"
                            class="relative group aspect-4/3 rounded-lg overflow-hidden border bg-black/5 cursor-pointer"
                            style="border-color: var(--border-color);"
                            title="Klik untuk memperbesar"
                        >
                            <img src="{{ $fotoPath2 }}" alt="Foto 2 {{ $anak->nama_lengkap }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-between p-1.5">
                                <span class="text-[10px] text-white font-mono font-semibold">⏰ {{ \Carbon\Carbon::parse($fotos[1]->waktu)->format('H:i') }}</span>
                                <span class="text-[10px] text-white bg-white/20 px-1.5 py-0.5 rounded">🔍 Lihat</span>
                            </div>
                        </div>
                    @else
                        <div class="aspect-4/3 rounded-lg border border-dashed flex flex-col items-center justify-center gap-1 text-slate-400 select-none"
                             style="border-color: var(--border-color); background-color: var(--bg-app);">
                            <svg class="w-4 h-4 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-[10px] text-slate-400">Menunggu foto 2</span>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-6 text-center text-xs" style="color: var(--text-muted);">
                Belum ada data ananda terdaftar.
            </div>
        @endforelse
    </div>
</div>
