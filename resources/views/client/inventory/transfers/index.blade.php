
@extends('layouts.client')

@section('title', 'Transfer Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Transfer Barang</h1>
        <p>Kelola pemindahan barang antar gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/transfers/create') }}"
       class="button button-primary">
        + Tambah Transfer
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Transfer</h2>
            <p>Daftar pemindahan barang antar gudang.</p>
        </div>
        <span class="tag">3 Contoh Transaksi</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transfer</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Gudang Asal</th>
                    <th>Gudang Tujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>TRF-001</td>
                    <td>02/12/2026</td>
                    <td>Laptop</td>
                    <td>5 Unit</td>
                    <td>Gudang Utama</td>
                    <td>Gudang Cabang</td>
                    <td><span class="tag">Selesai</span></td>
                    <td><a href="{{ url('/preview/client/inventory/transfers/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>TRF-002</td>
                    <td>03/12/2026</td>
                    <td>Mouse</td>
                    <td>10 Unit</td>
                    <td>Gudang Cabang</td>
                    <td>Gudang Utama</td>
                    <td><span class="tag">Diproses</span></td>
                    <td><a href="{{ url('/preview/client/inventory/transfers/show') }}" class="text-link">Detail</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>TRF-003</td>
                    <td>04/12/2026</td>
                    <td>Keyboard</td>
                    <td>8 Unit</td>
                    <td>Gudang Utama</td>
                    <td>Gudang Cabang</td>
                    <td><span class="tag">Selesai</span></td>
                    <td><a href="{{ url('/preview/client/inventory/transfers/show') }}" class="text-link">Detail</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
