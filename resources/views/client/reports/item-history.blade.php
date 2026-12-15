
@extends('layouts.client')

@section('title', 'Riwayat Barang')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Riwayat Barang</h1>
        <p>Catatan aktivitas dan perubahan data barang.</p>
    </div>
    <a href="{{ url('/preview/client/laporan') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice notice-info">
    Data berikut hanya contoh tampilan dan belum terhubung ke database.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p>Daftar aktivitas barang berdasarkan tanggal.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01/12/2026</td>
                    <td>BRG-001</td>
                    <td>Mouse Wireless</td>
                    <td>Penambahan stok</td>
                    <td>Stok bertambah 20 unit</td>
                </tr>
                <tr>
                    <td>02/12/2026</td>
                    <td>BRG-002</td>
                    <td>Keyboard</td>
                    <td>Barang keluar</td>
                    <td>Stok berkurang 5 unit</td>
                </tr>
                <tr>
                    <td>03/12/2026</td>
                    <td>BRG-003</td>
                    <td>Kertas A4</td>
                    <td>Penambahan stok</td>
                    <td>Stok bertambah 30 rim</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
