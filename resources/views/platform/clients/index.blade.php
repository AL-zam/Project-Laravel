
{{-- SIP-IB | PIC: Anggota 1 | Daftar Client Platform --}}
@extends('layouts.platform')

@section('title', 'Daftar Client')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">ADMINISTRASI PLATFORM</span>
        <h1>Daftar & Status Client</h1>
        <p>Pantau informasi dan status client yang terdaftar pada platform.</p>
    </div>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Data client belum terhubung ke tabel tb_clients.
    Pengelolaan status menunggu integrasi autentikasi dan audit log.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Data Client</h2>
            <p>Daftar seluruh client pada platform.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Client</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5">
                        <x-empty-state
                            title="Belum ada data client"
                            description="Data client akan ditampilkan setelah integrasi database selesai."
                        />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
