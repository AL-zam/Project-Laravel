
@extends('layouts.client')

@section('title', 'Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Penyesuaian Stok</h1>
        <p>Kelola koreksi jumlah stok barang di gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/adjustments/create') }}"
       class="button button-primary">
        + Buat Penyesuaian
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Penyesuaian</h2>
            <p>Daftar perubahan jumlah stok barang.</p>
        </div>
        <span class="tag">3 Contoh Transaksi</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Penyesuaian</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Stok Sistem</th>
                    <th>Stok Aktual</th>
                    <th>Selisih</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>ADJ-001</td>
                    <td>01/12/2026</td>
                    <td>Laptop</td>
                    <td>20 Unit</td>
                    <td>18 Unit</td>
                    <td>-2 Unit</td>
                    <td><a href="{{ url('/preview/client/inventory/adjustments/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>ADJ-002</td>
                    <td>02/12/2026</td>
                    <td>Mouse</td>
                    <td>50 Unit</td>
                    <td>48 Unit</td>
                    <td>-2 Unit</td>
                    <td><a href="{{ url('/preview/client/inventory/adjustments/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>ADJ-003</td>
                    <td>03/12/2026</td>
                    <td>Keyboard</td>
                    <td>30 Unit</td>
                    <td>32 Unit</td>
                    <td>+2 Unit</td>
                    <td><a href="{{ url('/preview/client/inventory/adjustments/show') }}" class="text-link">Detail</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
