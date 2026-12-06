
@extends('layouts.client')

@section('title', 'Stok Menipis')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Stok Menipis</h1>
        <p>Pantau barang yang jumlah persediaannya mencapai batas minimum.</p>
    </div>
</div>

<div class="notice">Data berikut merupakan contoh dan belum terhubung ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Daftar Stok Menipis</h2><p>Barang yang perlu segera diperiksa atau ditambah.</p></div><span class="tag">2 Barang</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Kode Barang</th><th>Nama Barang</th><th>Gudang</th><th>Stok Saat Ini</th><th>Stok Minimum</th><th>Selisih</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>BRG-002</td><td>Mouse</td><td>Gudang Utama</td><td>8 Unit</td><td>10 Unit</td><td>-2 Unit</td></tr>
                <tr><td>2</td><td>BRG-004</td><td>Headset</td><td>Gudang Cabang</td><td>3 Unit</td><td>5 Unit</td><td>-2 Unit</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
