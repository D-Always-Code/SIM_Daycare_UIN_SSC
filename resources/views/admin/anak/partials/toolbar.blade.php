{{-- Search & Filter Toolbar --}}
<x-ui.card :padding="true">
    <form method="GET" action="{{ route('admin.anak.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="flex-1 min-w-[180px]">
            <x-ui.input
                name="q"
                placeholder="Cari nama anak atau NIK..."
                :value="request('q')"
            />
        </div>

        <select
            name="kelompok_id"
            onchange="this.form.submit()"
            class="h-9 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
        >
            <option value="">Semua Kelompok</option>
            @foreach($kelompoks as $kelompok)
                <option value="{{ $kelompok->id }}" {{ request('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                    {{ $kelompok->nama_kelompok }}
                </option>
            @endforeach
        </select>

        <select
            name="jenis_kelamin"
            onchange="this.form.submit()"
            class="h-9 px-2.5 text-xs rounded-lg border outline-none cursor-pointer"
            style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
        >
            <option value="">Semua Gender</option>
            <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <x-ui.button variant="primary" size="md" type="submit">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Cari
        </x-ui.button>

        @if(request()->hasAny(['q', 'kelompok_id', 'jenis_kelamin', 'status']))
            <a href="{{ route('admin.anak.index') }}">
                <x-ui.button variant="secondary" size="md" type="button">Reset</x-ui.button>
            </a>
        @endif
    </form>
</x-ui.card>
