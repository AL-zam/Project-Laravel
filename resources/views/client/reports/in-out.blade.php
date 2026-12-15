
@extends('layouts.client')

@section('title', 'Laporan Barang Masuk dan Keluar')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Barang Masuk & Keluar</h1>
        <p>Informasi transaksi barang masuk dan keluar.</p>
    </div>
    <a href="{{ url('/preview/client/laporan') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice notice-info">
    Data berikut hanya contoh tampilan dan belum terhubung ke database.
</div>

<div class="report-summary-grid">
    <div class="panel">
        <span>Total Barang Masuk</span>
        <h2>150</h2>
    </div>
    <div class="panel">
        <span>Total Barang Keluar</span>
        <h2>85</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Riwayat Transaksi</h2>
            <p>Contoh daftar barang masuk dan keluar.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Jenis Transaksi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01/12/2026</td>
                    <td>BRG-001</td>
                    <td>Mouse Wireless</td>
                    <td><span class="stock-status stock-available">Masuk</span></td>
                    <td>20 Unit</td>
                </tr>
                <tr>
                    <td>02/12/2026</td>
                    <td>BRG-002</td>
                    <td>Keyboard</td>
                    <td><span class="stock-status stock-low">Keluar</span></td>
                    <td>5 Unit</td>
                </tr>
                <tr>
                    <td>03/12/2026</td>
                    <td>BRG-003</td>
                    <td>Kertas A4</td>
                    <td><span class="stock-status stock-available">Masuk</span></td>
                    <td>30 Rim</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
