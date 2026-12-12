@extends('layouts.app')

@section('title', 'Data Orang Tua / Wali — Daycare UIN SSC')
@section('page-title', 'Orang Tua / Wali')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b"
         style="border-color: var(--border-color);">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-primary);">
                    Data Orang Tua & Wali Anak
                </h1>
                <x-ui.badge variant="primary">{{ $totalOrangTua }} Terdaftar</x-ui.badge>
            </div>
            <p class="text-xs mt-1" style="color: var(--text-secondary);">
                Kelola akun wali murid, informasi kontak darurat, alamat rumah, dan anak yang terhubung.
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
            <x-ui.button variant="primary" size="sm" onclick="openModal('modal-create-ortu')">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Orang Tua Baru
            </x-ui.button>
        </div>
    </div>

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

    {{-- Stat Cards Orang Tua --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-ui.stat-card
            title="Total Akun Orang Tua"
            :value="$totalOrangTua . ' Akun'"
        />
        <x-ui.stat-card
            title="Sudah Mendaftarkan Anak"
            :value="$ortuDenganAnak . ' Wali'"
        />
        <x-ui.stat-card
            title="Total Anak Aktif"
            :value="$totalAnakTerkait . ' Anak'"
        />
    </div>

    {{-- Search Toolbar --}}
    <x-ui.card :padding="true">
        <form method="GET" action="{{ route('admin.orangtua.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <x-ui.input
                    name="q"
                    placeholder="Cari nama orang tua, email, atau kontak WhatsApp..."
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
                <a href="{{ route('admin.orangtua.index') }}">
                    <x-ui.button variant="secondary" size="md" type="button">Reset</x-ui.button>
                </a>
            @endif
        </form>
    </x-ui.card>

    {{-- Grid Kartu Orang Tua / Wali (Maksimal 2 Kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($users as $u)
            <x-ui.profile-card
                :title="$u->name"
                :avatarName="$u->name"
                :avatarUrl="$u->foto_url"
                :subtitle="$u->anaks->count() > 0 ? $u->anaks->count() . ' Anak Terdaftar' : null"
                footerLeft="Bergabung {{ $u->created_at->translatedFormat('d M Y') }}"
            >
                @if($u->anaks->isEmpty())
                    <x-slot:subtitleSlot>
                        <span class="text-[11px] block text-amber-600 dark:text-amber-400 font-medium mt-0.5">
                            Belum Ada Anak Terdaftar
                        </span>
                    </x-slot:subtitleSlot>
                @endif

                <x-slot:actions>
                    <button
                        type="button"
                        onclick="openEditOrtuModal({{ json_encode($u) }})"
                        class="p-1.5 rounded-lg border hover:bg-black/5 dark:hover:bg-white/5 transition-colors text-[var(--primary)] cursor-pointer"
                        style="border-color: var(--border-color);"
                        title="Edit Profil">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        onclick="confirmDeleteUser({{ $u->id }}, '{{ addslashes($u->name) }}')"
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
                    <span class="font-medium truncate max-w-[170px]" style="color: var(--text-primary);" title="{{ $u->email }}">{{ $u->email }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span style="color: var(--text-muted);">No. WhatsApp:</span>
                    @if($u->no_hp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $u->no_hp) }}"
                           target="_blank"
                           class="font-semibold text-[#2E7D5B] hover:underline flex items-center gap-1">
                            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            {{ $u->no_hp }}
                        </a>
                    @else
                        <span style="color: var(--text-muted);">-</span>
                    @endif
                </div>

                <div class="pt-1.5 border-t space-y-1.5" style="border-color: var(--border-color);">
                    <div class="flex items-center justify-between">
                        <span style="color: var(--text-muted);">Anak Terdaftar:</span>
                        <span class="font-semibold text-xs text-[var(--primary)]">
                            {{ $u->anaks->count() }} Anak
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-1 pt-0.5">
                        @forelse($u->anaks as $anak)
                            <a href="{{ route('admin.anak.index', ['q' => $anak->nama_lengkap]) }}"
                               class="px-2 py-0.5 rounded text-[10px] font-semibold border transition-all hover:border-[var(--primary)]"
                               style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                               title="Lihat data {{ $anak->nama_lengkap }}">
                                {{ $anak->nama_lengkap }} ({{ $anak->kelompok->nama_kelompok ?? 'Tanpa Kelompok' }})
                            </a>
                        @empty
                            <span class="text-[11px] italic" style="color: var(--text-muted);">Belum ada anak terhubung</span>
                        @endforelse
                    </div>
                </div>

                <div class="pt-1.5 border-t" style="border-color: var(--border-color);">
                    <span style="color: var(--text-muted);">Alamat:</span>
                    <p class="mt-0.5 line-clamp-2" style="color: var(--text-secondary);">{{ $u->alamat ?? '-' }}</p>
                </div>

                <x-slot:footerRight>
                    @if($u->anaks->isNotEmpty())
                        <a href="{{ route('admin.anak.index', ['q' => $u->name]) }}" class="font-semibold text-[var(--primary)] hover:underline text-[11px]">
                            Data Anak &rarr;
                        </a>
                    @else
                        <span class="text-[11px]" style="color: var(--text-muted);">Wali Murid</span>
                    @endif
                </x-slot:footerRight>
            </x-ui.profile-card>
        @empty
            <div class="col-span-full">
                <x-ui.empty-state
                    title="Belum ada data orang tua / wali"
                    description="Belum ada akun wali murid yang terdaftar di sistem atau sesuai pencarian. Silakan tambahkan akun orang tua baru."
                    actionText="Tambah Orang Tua Baru"
                    actionClick="openModal('modal-create-ortu')"
                >
                    <x-slot:icon>
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </x-slot:icon>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

    {{ $users->links('components.ui.pagination') }}
</div>

{{-- MODAL TAMBAH ORANG TUA --}}
<x-ui.modal id="modal-create-ortu" title="Tambah Akun Orang Tua / Wali Baru" maxWidth="md">
    <form id="form-create-ortu" method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="role" value="orangtua">

        <x-ui.input
            label="Nama Lengkap Wali Murid"
            name="name"
            placeholder="Contoh: Ibu Sarah Nabilah"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Alamat Email"
                name="email"
                type="email"
                placeholder="nama@email.com"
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
            label="Password Akun (Default: password123)"
            name="password"
            type="password"
            placeholder="Kosongkan untuk default..."
        />

        <div class="space-y-1.5">
            <label for="create_alamat_ortu" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Alamat Tempat Tinggal
            </label>
            <textarea
                id="create_alamat_ortu"
                name="alamat"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
                placeholder="Alamat lengkap domisili..."
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-create-ortu')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-create-ortu">
            Simpan Akun
        </x-ui.button>
    </x-slot>
</x-ui.modal>

{{-- MODAL EDIT ORANG TUA --}}
<x-ui.modal id="modal-edit-ortu" title="Edit Akun Orang Tua" maxWidth="md">
    <form id="form-edit-ortu" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <x-ui.input
            label="Nama Lengkap"
            id="edit_ortu_name"
            name="name"
            required
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.input
                label="Alamat Email"
                id="edit_ortu_email"
                name="email"
                type="email"
                required
            />
            <x-ui.input
                label="No. WhatsApp / HP"
                id="edit_ortu_no_hp"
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
            <label for="edit_ortu_alamat" class="block text-xs font-semibold" style="color: var(--text-primary);">
                Alamat Tempat Tinggal
            </label>
            <textarea
                id="edit_ortu_alamat"
                name="alamat"
                rows="2"
                class="w-full px-3.5 py-2 text-xs rounded-lg border outline-none transition-colors"
                style="background-color: var(--bg-surface); border-color: var(--border-color); color: var(--text-primary);"
            ></textarea>
        </div>
    </form>

    <x-slot name="footer">
        <x-ui.button variant="secondary" size="sm" type="button" onclick="closeModal('modal-edit-ortu')">
            Batal
        </x-ui.button>
        <x-ui.button variant="primary" size="sm" type="submit" form="form-edit-ortu">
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
                Apakah Anda yakin ingin menghapus akun <strong id="delete_user_name" class="font-bold text-red-600"></strong>?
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
    function openEditOrtuModal(user) {
        const form = document.getElementById('form-edit-ortu');
        form.action = `/admin/users/${user.id}`;

        document.getElementById('edit_ortu_name').value = user.name || '';
        document.getElementById('edit_ortu_email').value = user.email || '';
        document.getElementById('edit_ortu_no_hp').value = user.no_hp || '';
        document.getElementById('edit_ortu_alamat').value = user.alamat || '';

        openModal('modal-edit-ortu');
    }

    function confirmDeleteUser(id, name) {
        const form = document.getElementById('form-delete-user');
        form.action = `/admin/users/${id}`;
        document.getElementById('delete_user_name').innerText = name;
        openModal('modal-delete-user');
    }
</script>
@endsection
