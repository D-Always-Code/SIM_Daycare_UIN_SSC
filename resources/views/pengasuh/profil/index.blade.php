@extends('layouts.pengasuh')

@section('title', 'Profil Saya — Daycare UIN SSC')
@section('page-title', 'Profil Akun Pengasuh')

@section('content')
<div class="space-y-6 page-enter max-w-5xl mx-auto">

    {{-- 1. Header Banner: Avatar, Nama, Kelompok, Tombol Lihat Anak Binaan --}}
    @include('pengasuh.profil.partials.header')

    {{-- 2. Layout Dua Kolom: Informasi Penugasan & Formulir Edit --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Kolom Kiri: Penugasan, Anak Asuh & Statistik (5 cols) --}}
        @include('pengasuh.profil.partials.panel-kiri')

        {{-- Kolom Kanan: Form Edit Profil & Ganti Password (7 cols) --}}
        @include('pengasuh.profil.partials.panel-kanan')

    </div>

</div>
@endsection
