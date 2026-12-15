
@extends('layouts.client')

@section('title', 'Saldo Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Saldo Stok</h1>
        <p>Ringkasan persediaan barang di seluruh gudang.</p>
    </div>
</div>

<div class="notice">Data berikut merupakan contoh dan belum terhubung ke database.</div>

<section class="panel">
    <div class="panel-heading">
        <div><h2>Daftar Saldo Stok</h2><p>Jumlah persediaan setiap barang.</p></div>
        <span class="tag">3 Contoh Barang</span>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Total Stok</th><th>Satuan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>BRG-001</td><td>Laptop</td><td>Elektronik</td><td>20</td><td>Unit</td><td><span class="tag">Tersedia</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/balances/by-item') }}">Detail</a></td></tr>
                <tr><td>2</td><td>BRG-002</td><td>Mouse</td><td>Aksesori</td><td>8</td><td>Unit</td><td><span class="tag">Menipis</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/balances/by-item') }}">Detail</a></td></tr>
                <tr><td>3</td><td>BRG-003</td><td>Keyboard</td><td>Aksesori</td><td>0</td><td>Unit</td><td><span class="tag">Habis</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/balances/by-item') }}">Detail</a></td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
