{{-- BANNER AKSI CEPAT SERENTAK KONDISI KESEHATAN --}}
<div class="p-4 sm:p-5 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 transition-all"
     style="background-color: var(--bg-surface); border-color: var(--border-color);">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-base bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 shrink-0">
            🩺
        </div>
        <div>
            <h2 class="font-bold text-sm leading-none" style="color: var(--text-primary);">
                Skrining Kondisi Harian Serentak
            </h2>
            <p class="text-[11px] mt-1" style="color: var(--text-secondary);">
                Catat kondisi rutin (default: Sehat &amp; Normal) untuk semua anak dalam 1 klik, lalu edit di card anak jika ada yang demam/batuk.
            </p>
        </div>
    </div>

    <x-ui.button
        variant="primary"
        size="sm"
        type="button"
        onclick="openBatchKondisiModal()"
        class="!bg-emerald-600 hover:!bg-emerald-700 shrink-0 justify-center">
        ⚡ Catat Kondisi Serentak
    </x-ui.button>
</div>
