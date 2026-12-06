
{{-- SIP-IB | PIC: Anggota 1 | Detail Client Platform --}}
@extends('layouts.platform')

@section('title', 'Detail Client')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">ADMINISTRASI PLATFORM</span>
        <h1>Detail Client</h1>
        <p>Informasi lengkap client yang terdaftar pada platform.</p>
    </div>

    <a href="{{ url('/preview/platform/clients') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Detail client belum terhubung ke database.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Informasi Client</h2>
            <p>Detail akun dan informasi perusahaan client.</p>
        </div>
    </div>

    <x-empty-state
        title="Data client belum tersedia"
        description="Informasi detail akan ditampilkan setelah integrasi tabel tb_clients selesai."
    />
</div>
@endsection
