{{-- BANNER AKSI CEPAT SERENTAK TIDUR SIANG --}}
@if($anakBelumTidur > 0 || $anakSedangTidur > 0)
<div class="p-4 sm:p-5 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 transition-all"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-base bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 shrink-0">
            💤
        </div>
        <div>
            <h2 class="font-bold text-sm leading-none" style="color: var(--text-primary);">
                Pencatatan Tidur Serentak
            </h2>
            <p class="text-[11px] mt-1" style="color: var(--text-secondary);">
                Mulai atau bangunkan anak secara bersamaan dalam 1 klik, lalu edit jam spesifik di card anak jika ada perbedaan.
            </p>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        @if($anakBelumTidur > 0 && $kelompok)
            <x-ui.button variant="primary" size="sm" type="button" onclick="openModal('modal-bulk-tidur')" class="!bg-indigo-600 hover:!bg-indigo-700">
                🌙 Tidur Serentak ({{ $anakBelumTidur }})
            </x-ui.button>
        @endif

        @if($anakSedangTidur > 0)
            <x-ui.button variant="primary" size="sm" type="button" onclick="openModal('modal-bulk-bangun')" class="!bg-emerald-600 hover:!bg-emerald-700">
                ☀️ Bangun Serentak ({{ $anakSedangTidur }})
            </x-ui.button>
        @endif
    </div>
</div>
@endif
