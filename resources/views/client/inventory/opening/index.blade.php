
@extends('layouts.client')

@section('title', 'Stok Awal')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Stok Awal</h1><p>Kelola pencatatan saldo persediaan awal barang.</p></div>
    <a href="{{ url('/preview/client/inventory/opening/create') }}" class="button button-primary">+ Tambah Stok Awal</a>
</div>

<div class="notice">Data berikut merupakan contoh dan belum terhubung ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Daftar Stok Awal</h2><p>Saldo awal persediaan berdasarkan gudang.</p></div><span class="tag">3 Contoh Barang</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Kode Barang</th><th>Nama Barang</th><th>Gudang</th><th>Jumlah Awal</th><th>Satuan</th><th>Tanggal Pencatatan</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>BRG-001</td><td>Laptop</td><td>Gudang Utama</td><td>10</td><td>Unit</td><td>01/12/2026</td></tr>
                <tr><td>2</td><td>BRG-002</td><td>Mouse</td><td>Gudang Utama</td><td>15</td><td>Unit</td><td>01/12/2026</td></tr>
                <tr><td>3</td><td>BRG-003</td><td>Keyboard</td><td>Gudang Cabang</td><td>12</td><td>Unit</td><td>01/12/2026</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
