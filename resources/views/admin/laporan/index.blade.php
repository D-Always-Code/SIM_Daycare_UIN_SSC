@extends('layouts.app')

@section('title', 'Laporan & Rekapitulasi Operasional — Daycare UIN SSC')
@section('page-title', 'Laporan Operasional')

@section('content')
<div class="space-y-6 page-enter max-w-7xl mx-auto">

    @include('admin.laporan.partials.header')

    @include('admin.laporan.partials.print-header')

    @include('admin.laporan.partials.stats')

    @include('admin.laporan.partials.operational-summary')

    @include('admin.laporan.partials.table')

    @include('admin.laporan.partials.print-signature')

</div>
@endsection
