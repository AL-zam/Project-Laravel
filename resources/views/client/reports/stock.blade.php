
@extends('layouts.client')

@section('title', 'Laporan Stok')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Laporan Stok</h1>
        <p>Informasi jumlah persediaan barang.</p>
    </div>
    <a href="{{ url('/preview/client/laporan') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice notice-info">
    Data berikut merupakan contoh tampilan dan belum terhubung ke database.
</div>

<div class="report-summary-grid">
    <div class="panel">
        <span>Total Jenis Barang</span>
        <h2>125</h2>
    </div>
    <div class="panel">
        <span>Stok Tersedia</span>
        <h2>980</h2>
    </div>
    <div class="panel">
        <span>Stok Menipis</span>
        <h2>12</h2>
    </div>
    <div class="panel">
        <span>Stok Habis</span>
        <h2>5</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Rincian Stok Barang</h2>
            <p>Daftar persediaan barang saat ini.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>BRG-001</td>
                    <td>Mouse Wireless</td>
                    <td>Elektronik</td>
                    <td>45</td>
                    <td>Unit</td>
                    <td><x-stock-status-badge status="tersedia" /></td>
                </tr>
                <tr>
                    <td>BRG-002</td>
                    <td>Keyboard</td>
                    <td>Elektronik</td>
                    <td>8</td>
                    <td>Unit</td>
                    <td><x-stock-status-badge status="menipis" /></td>
                </tr>
                <tr>
                    <td>BRG-003</td>
                    <td>Kertas A4</td>
                    <td>Peralatan Kantor</td>
                    <td>0</td>
                    <td>Rim</td>
                    <td><x-stock-status-badge status="habis" /></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
