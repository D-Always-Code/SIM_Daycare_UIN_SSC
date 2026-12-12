{{-- TRACKER TARGET 2 FOTO DOKUMENTASI / ANAK (COMPACT & CLEAN) --}}
<div class="space-y-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <h2 class="text-sm font-bold tracking-tight" style="color: var(--text-primary);">
                Target Dokumentasi Foto Per Anak
            </h2>
            <x-ui.badge variant="neutral">Target 2 Foto / Anak / Hari</x-ui.badge>
        </div>
        <span class="text-xs hidden sm:inline" style="color: var(--text-secondary);">
            Klik slot untuk mengunggah atau mengganti foto kegiatan
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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

                {{-- 2 Slot Thumbnail Foto Dokumentasi Bebas --}}
                @if(in_array($anak->status_presensi ?? 'hadir', ['alpa', 'izin', 'sakit']))
                    <div class="p-3 rounded-lg border text-center text-xs italic" style="border-color: var(--border-color); background-color: var(--bg-app); color: var(--text-muted);">
                        Anak berstatus {{ ucfirst($anak->status_presensi) }} — dokumentasi foto tidak tersedia.
                    </div>
                @else
                <div class="grid grid-cols-2 gap-2">
                    @php
                        $fotos = $anak->foto_items->values();
                    @endphp

                    {{-- Slot Foto 1 --}}
                    @if(isset($fotos[0]))
                        <div class="relative group aspect-4/3 rounded-lg overflow-hidden border bg-black/5" style="border-color: var(--border-color);">
                            <img src="{{ asset($fotos[0]->foto_url) }}" alt="Foto 1 {{ $anak->nama_lengkap }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-between p-1.5">
                                <span class="text-[10px] text-white font-mono font-semibold">⏰ {{ \Carbon\Carbon::parse($fotos[0]->waktu)->format('H:i') }}</span>
                                <form method="POST" action="{{ route('pengasuh.aktivitas.destroy', $fotos[0]->id) }}" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 rounded bg-rose-600 hover:bg-rose-700 text-white transition-colors" title="Hapus Foto">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('pengasuh.aktivitas.upload-foto') }}" enctype="multipart/form-data" class="block">
                            @csrf
                            <input type="hidden" name="anak_id" value="{{ $anak->id }}">
                            <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
                            <input type="hidden" name="waktu" value="{{ \Carbon\Carbon::now()->format('H:i') }}">
                            <label class="aspect-4/3 rounded-lg border border-dashed flex flex-col items-center justify-center gap-1 cursor-pointer hover:border-indigo-500 hover:bg-indigo-500/5 transition-all text-slate-400 hover:text-indigo-600"
                                   style="border-color: var(--border-color); background-color: var(--bg-app);">
                                <input type="file" name="foto" accept="image/*" class="hidden" onchange="this.form.submit()">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="text-[10px] font-semibold">+ Foto 1</span>
                            </label>
                        </form>
                    @endif

                    {{-- Slot Foto 2 --}}
                    @if(isset($fotos[1]))
                        <div class="relative group aspect-4/3 rounded-lg overflow-hidden border bg-black/5" style="border-color: var(--border-color);">
                            <img src="{{ asset($fotos[1]->foto_url) }}" alt="Foto 2 {{ $anak->nama_lengkap }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-between p-1.5">
                                <span class="text-[10px] text-white font-mono font-semibold">⏰ {{ \Carbon\Carbon::parse($fotos[1]->waktu)->format('H:i') }}</span>
                                <form method="POST" action="{{ route('pengasuh.aktivitas.destroy', $fotos[1]->id) }}" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 rounded bg-rose-600 hover:bg-rose-700 text-white transition-colors" title="Hapus Foto">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('pengasuh.aktivitas.upload-foto') }}" enctype="multipart/form-data" class="block">
                            @csrf
                            <input type="hidden" name="anak_id" value="{{ $anak->id }}">
                            <input type="hidden" name="tanggal" value="{{ $selectedDate->format('Y-m-d') }}">
                            <input type="hidden" name="waktu" value="{{ \Carbon\Carbon::now()->format('H:i') }}">
                            <label class="aspect-4/3 rounded-lg border border-dashed flex flex-col items-center justify-center gap-1 cursor-pointer hover:border-indigo-500 hover:bg-indigo-500/5 transition-all text-slate-400 hover:text-indigo-600"
                                   style="border-color: var(--border-color); background-color: var(--bg-app);">
                                <input type="file" name="foto" accept="image/*" class="hidden" onchange="this.form.submit()">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="text-[10px] font-semibold">+ Foto 2</span>
                            </label>
                        </form>
                    @endif
                </div>
                @endif
            </div>
        @empty
            <div class="col-span-full py-6 text-center text-xs" style="color: var(--text-muted);">
                Tidak ada anak binaan yang terdaftar pada kelompok ini.
            </div>
        @endforelse
    </div>
</div>
