
@extends('layouts.client')

@section('title', 'Barang Masuk')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Barang Masuk</h1>
        <p>Kelola pencatatan barang yang masuk ke gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/stock-in/create') }}"
       class="button button-primary">
        + Tambah Barang Masuk
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Barang Masuk</h2>
            <p>Daftar transaksi barang masuk ke gudang.</p>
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
                    <th>Sumber</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>BM-001</td>
                    <td>01/12/2026</td>
                    <td>Laptop</td>
                    <td>10 Unit</td>
                    <td>Pembelian</td>
                    <td><span class="tag">Selesai</span></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>BM-002</td>
                    <td>02/12/2026</td>
                    <td>Mouse</td>
                    <td>25 Unit</td>
                    <td>Pembelian</td>
                    <td><span class="tag">Selesai</span></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>BM-003</td>
                    <td>03/12/2026</td>
                    <td>Keyboard</td>
                    <td>15 Unit</td>
                    <td>Retur</td>
                    <td><span class="tag">Selesai</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
