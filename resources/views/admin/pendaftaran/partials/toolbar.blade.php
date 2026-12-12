{{-- Filter Toolbar --}}
<x-ui.card :padding="true">
    <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
        <input type="hidden" name="status" value="{{ $activeStatus }}">

        <div class="flex-1 w-full">
            <x-ui.input
                name="q"
                placeholder="Cari nama calon anak, orang tua, atau paket layanan..."
                :value="request('q')"
            />
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <x-ui.button variant="primary" size="md" type="submit" class="w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </x-ui.button>

            @if(request()->filled('q'))
                <a href="{{ route('admin.pendaftaran.index', ['status' => $activeStatus]) }}" class="shrink-0">
                    <x-ui.button variant="secondary" size="md" type="button">
                        Reset
                    </x-ui.button>
                </a>
            @endif
        </div>
    </form>
</x-ui.card>
