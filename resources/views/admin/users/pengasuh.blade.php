@extends('layouts.app')

@section('title', 'Data Pengasuh Daycare — Daycare UIN SSC')
@section('page-title', 'Pengasuh')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
         style="border-color: var(--border-color);">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                    Data Pengasuh Daycare
                </h1>
                <x-ui.badge variant="primary">{{ $totalPengasuh }} Pengasuh</x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Kelola akun staf pendamping & pengasuh, penugasan kelompok usia, dan kontak aktif.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.dashboard') }}">
                <x-ui.button variant="secondary" size="sm">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Dashboard
                </x-ui.button>
            </a>
            <x-ui.button variant="primary" size="sm" onclick="openModal('modal-create-pengasuh')">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Pengasuh Baru
            </x-ui.button>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <x-ui.alert type="success" dismissible="true">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    {{-- Stat Cards Pengasuh --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-ui.stat-card
            title="Total Akun Pengasuh"
            :value="$totalPengasuh . ' Orang'"
        />
        <x-ui.stat-card
            title="Pengasuh Bertugas"
            :value="$pengasuhBertugas . ' Orang'"
        />
        <x-ui.stat-card
            title="Total Anak Diasuh"
            :value="$totalAnakDiasuh . ' Anak'"
        />
    </div>

    {{-- Search Toolbar --}}
    <x-ui.card :padding="true">
        <form method="GET" action="{{ route('admin.pengasuh.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <x-ui.input
                    name="q"
                    placeholder="Cari nama pengasuh, email, atau kontak WhatsApp..."
                    :value="request('q')"
                />
            </div>
            <x-ui.button variant="primary" size="md" type="submit">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </x-ui.button>
            @if(request()->filled('q'))
                <a href="{{ route('admin.pengasuh.index') }}">
                    <x-ui.button variant="secondary" size="md" type="button">Reset</x-ui.button>
                </a>
            @endif
        </form>
    </x-ui.card>

    {{-- Grid Pengasuh Cards (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($users as $pengasuh)
            @php
                $kelompokAktif = $pengasuh->kelompokAktif;
            @endphp
            <x-ui.profile-card
                :title="$pengasuh->name"
                :avatarName="$pengasuh->name"
                :avatarUrl="$pengasuh->foto_url"
                :subtitle="$kelompokAktif ? $kelompokAktif->nama_kelompok . ' (' . $kelompokAktif->rentang_usia . ')' : null"
                footerLeft="Role: Pengasuh"
            >
                @if(!$kelompokAktif)
                    <x-slot:subtitleSlot>
                        <span class="text-[11px] block text-amber-600 dark:text-amber-400 font-medium mt-0.5">
                            Belum Ditugaskan ke Kelompok
                        </span>
                    </x-slot:subtitleSlot>
                @endif

                <x-slot:actions>
                    <button
                        type="button"
                        onclick="openEditPengasuhModal({{ json_encode($pengasuh) }})"
                        class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                        style="border-color: var(--border-color);"
                        title="Edit Profil">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        onclick="confirmDeleteUser({{ $pengasuh->id }}, '{{ addslashes($pengasuh->name) }}')"
                        class="p-1.5 rounded-lg border hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors text-[#D64545] cursor-pointer"
                        style="border-color: var(--border-color);"
                        title="Hapus Akun">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </x-slot:actions>

                <div class="flex items-center justify-between">
                    <span style="color: var(--text-muted);">Email:</span>
                    <span class="font-medium" style="color: var(--text-primary);">{{ $pengasuh->email }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span style="color: var(--text-muted);">No. WhatsApp:</span>
                    @if($pengasuh->no_hp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pengasuh->no_hp) }}"
                           target="_blank"
                           class="font-semibold text-[#2E7D5B] hover:underline">
                            {{ $pengasuh->no_hp }}
                        </a>
                    @else
                        <span style="color: var(--text-muted);">-</span>
                    @endif
                </div>
                <div class="flex items-center justify-between">
                    <span style="color: var(--text-muted);">Anak Binaan Langsung:</span>
                    <span class="font-semibold text-[var(--primary)]">
                        {{ $pengasuh->anak_asuh_count ?? $pengasuh->anakAsuh->count() }} Anak
                    </span>
                </div>
                <div class="pt-1 border-t" style="border-color: var(--border-color);">
                    <span style="color: var(--text-muted);">Alamat:</span>
                    <p class="mt-0.5 line-clamp-2" style="color: var(--text-secondary);">{{ $pengasuh->alamat ?? '-' }}</p>
                </div>

                <x-slot:footerRight>
                    <a href="{{ route('admin.kelompok.index') }}" class="font-semibold text-[var(--primary)] hover:underline text-[11px]">
                        Atur Penugasan &rarr;
                    </a>
                </x-slot:footerRight>
            </x-ui.profile-card>
        @empty
            <div class="col-span-full">
                <x-ui.empty-state
                    title="Belum ada data pengasuh"
                    description="Belum ada akun pengasuh yang terdaftar di sistem atau sesuai pencarian. Silakan tambahkan pengasuh baru."
                    actionText="Tambah Pengasuh Baru"
                    actionClick="openModal('modal-create-pengasuh')"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

    {{ $users->links('components.ui.pagination') }}
</div>

{{-- MODAL TAMBAH PENGASUH --}}
<x-ui.modal id="modal-create-pengasuh" title="Tambah Pengasuh Baru" maxWidth="md">
    <form id="form-create-pengasuh" method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="role" value="pengasuh">

        <x-ui.input
            label="Nama Lengkap & Gelar Pengasuh"
            name="name"
            placeholder="Contoh: Miss Aulia Rahma, S.Pd"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Alamat Email"
                name="email"
                type="email"
                placeholder="nama@daycare.com"
                required
            />
            <x-ui.input
                label="No. WhatsApp / HP"
                name="no_hp"
                placeholder="08xxxxxxxxxx"
                required
            />
        </div>

        <x-ui.input
            label="Password Login (Default: password123)"
            name="password"
            type="password"
            placeholder="Kosongkan untuk default..."
        />

        <div class="space-y-1.5">
            <label for="create_alamat_pengasuh" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Alamat Domisili
            </label>
            <textarea
                id="create_alamat_pengasuh"
                name="alamat"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Alamat lengkap..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-pengasuh')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-pengasuh">
            Simpan Pengasuh
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT PENGASUH --}}
<x-ui.modal id="modal-edit-pengasuh" title="Edit Akun Pengasuh" maxWidth="md">
    <form id="form-edit-pengasuh" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <x-ui.input
            label="Nama Lengkap & Gelar"
            id="edit_pengasuh_name"
            name="name"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Alamat Email"
                id="edit_pengasuh_email"
                name="email"
                type="email"
                required
            />
            <x-ui.input
                label="No. WhatsApp / HP"
                id="edit_pengasuh_no_hp"
                name="no_hp"
            />
        </div>

        <x-ui.input
            label="Password Baru (Kosongkan jika tidak diubah)"
            name="password"
            type="password"
            placeholder="Minimal 6 karakter..."
        />

        <div class="space-y-1.5">
            <label for="edit_pengasuh_alamat" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Alamat Domisili
            </label>
            <textarea
                id="edit_pengasuh_alamat"
                name="alamat"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-pengasuh')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-pengasuh">
            Perbarui Akun
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL HAPUS USER --}}
<x-ui.modal id="modal-delete-user" title="Hapus Akun Pengguna" maxWidth="sm">
    <form id="form-delete-user" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="space-y-2 text-xs">
            <p style="color: var(--text-secondary);">
                Apakah Anda yakin ingin menghapus akun pengasuh <strong id="delete_user_name" class="font-bold text-red-600"></strong>?
            </p>
        </div>
    </form>
    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-delete-user')">
            Batal
        </x-ui.button>
        <x-ui.button variant="danger" size="sm" type="submit" form="form-delete-user">
            Hapus Akun
        </x-ui.button>
    </x-slot>
</x-ui.modal>

<script>
    function openEditPengasuhModal(user) {
        const form = document.getElementById('form-edit-pengasuh');
        form.action = `/admin/users/${user.id}`;

        document.getElementById('edit_pengasuh_name').value = user.name || '';
        document.getElementById('edit_pengasuh_email').value = user.email || '';
        document.getElementById('edit_pengasuh_no_hp').value = user.no_hp || '';
        document.getElementById('edit_pengasuh_alamat').value = user.alamat || '';

        openModal('modal-edit-pengasuh');
    }

    function confirmDeleteUser(id, name) {
        const form = document.getElementById('form-delete-user');
        form.action = `/admin/users/${id}`;
        document.getElementById('delete_user_name').innerText = name;
        openModal('modal-delete-user');
    }
</script>
@endsection
