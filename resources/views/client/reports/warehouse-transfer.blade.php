
@extends('layouts.client')

@section('title', 'Laporan Mutasi Gudang')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Mutasi Gudang</h1>
        <p>Informasi perpindahan barang antar lokasi penyimpanan.</p>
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
            <h2>Riwayat Mutasi</h2>
            <p>Daftar perpindahan barang antar gudang.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Lokasi Asal</th>
                    <th>Lokasi Tujuan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01/12/2026</td>
                    <td>BRG-001</td>
                    <td>Mouse Wireless</td>
                    <td>Gudang A</td>
                    <td>Gudang B</td>
                    <td>10 Unit</td>
                </tr>
                <tr>
                    <td>02/12/2026</td>
                    <td>BRG-002</td>
                    <td>Keyboard</td>
                    <td>Gudang B</td>
                    <td>Gudang C</td>
                    <td>5 Unit</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
