
@extends('layouts.client')

@section('title', 'Laporan')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAINNYA</span>
        <h1>Laporan</h1>
        <p>Pilih jenis laporan untuk melihat informasi inventaris.</p>
    </div>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Data laporan belum terhubung ke database.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Daftar Laporan</h2>
            <p>Pilih laporan yang ingin ditampilkan.</p>
        </div>
    </div>

    <div class="report-grid">
        <a href="{{ url('/preview/client/laporan/stock') }}" class="report-card">
            <span class="report-icon">ST</span>
            <h3>Laporan Stok</h3>
            <p>Informasi jumlah dan kondisi stok barang.</p>
            <span class="report-link">Lihat laporan →</span>
        </a>

        <a href="{{ url('/preview/client/laporan/in-out') }}" class="report-card">
            <span class="report-icon">KM</span>
            <h3>Laporan Barang Masuk & Keluar</h3>
            <p>Riwayat transaksi barang masuk dan keluar.</p>
            <span class="report-link">Lihat laporan →</span>
        </a>

        <a href="{{ url('/preview/client/laporan/item-history') }}" class="report-card">
            <span class="report-icon">RH</span>
            <h3>Riwayat Barang</h3>
            <p>Riwayat aktivitas setiap barang.</p>
            <span class="report-link">Lihat laporan →</span>
        </a>

        <a href="{{ url('/preview/client/laporan/warehouse-transfer') }}" class="report-card">
            <span class="report-icon">MT</span>
            <h3>Mutasi Gudang</h3>
            <p>Informasi perpindahan barang antar lokasi.</p>
            <span class="report-link">Lihat laporan →</span>
        </a>

        <a href="{{ url('/preview/client/laporan/summary') }}" class="report-card">
            <span class="report-icon">RK</span>
            <h3>Ringkasan Inventaris</h3>
            <p>Ringkasan informasi inventaris.</p>
            <span class="report-link">Lihat laporan →</span>
        </a>
    </div>
</div>
@endsection
