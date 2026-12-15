
@extends('layouts.client')

@section('title', 'Barang Keluar')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Barang Keluar</h1>
        <p>Kelola pencatatan barang yang keluar dari gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/stock-out/create') }}"
       class="button button-primary">
        + Tambah Barang Keluar
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Barang Keluar</h2>
            <p>Daftar transaksi barang keluar dari gudang.</p>
        </div>
        <span class="tag">3 Contoh Transaksi</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>BK-001</td>
                    <td>02/12/2026</td>
                    <td>Laptop</td>
                    <td>2 Unit</td>
                    <td>Divisi Keuangan</td>
                    <td><span class="tag">Selesai</span></td>
                    <td><a href="{{ url('/preview/client/inventory/stock-out/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>BK-002</td>
                    <td>03/12/2026</td>
                    <td>Mouse</td>
                    <td>5 Unit</td>
                    <td>Divisi IT</td>
                    <td><span class="tag">Selesai</span></td>
                    <td><a href="{{ url('/preview/client/inventory/stock-out/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>BK-003</td>
                    <td>04/12/2026</td>
                    <td>Keyboard</td>
                    <td>3 Unit</td>
                    <td>Divisi Administrasi</td>
                    <td><span class="tag">Selesai</span></td>
                    <td><a href="{{ url('/preview/client/inventory/stock-out/show') }}" class="text-link">Detail</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
