
@extends('layouts.client')

@section('title', 'Ringkasan Inventaris')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Ringkasan Inventaris</h1>
        <p>Gambaran umum kondisi inventaris.</p>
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
        <span>Total Barang</span>
        <h2>125</h2>
    </div>
    <div class="panel">
        <span>Total Kategori</span>
        <h2>8</h2>
    </div>
    <div class="panel">
        <span>Total Stok</span>
        <h2>980</h2>
    </div>
    <div class="panel">
        <span>Total Lokasi</span>
        <h2>4</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Ringkasan Kondisi Stok</h2>
            <p>Distribusi kondisi persediaan barang.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kondisi</th>
                    <th>Jumlah Barang</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><x-stock-status-badge status="tersedia" /></td>
                    <td>108</td>
                    <td>Stok dalam kondisi tersedia</td>
                </tr>
                <tr>
                    <td><x-stock-status-badge status="menipis" /></td>
                    <td>12</td>
                    <td>Stok perlu diperhatikan</td>
                </tr>
                <tr>
                    <td><x-stock-status-badge status="habis" /></td>
                    <td>5</td>
                    <td>Stok tidak tersedia</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
