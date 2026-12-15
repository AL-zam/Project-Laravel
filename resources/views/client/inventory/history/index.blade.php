
@extends('layouts.client')

@section('title', 'Riwayat Stok')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Riwayat Stok</h1><p>Telusuri aktivitas perubahan persediaan barang.</p></div>
</div>

<div class="notice">Data berikut merupakan contoh dan belum terhubung ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Riwayat Aktivitas</h2><p>Daftar transaksi perubahan stok.</p></div><span class="tag">4 Contoh Aktivitas</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Tanggal</th><th>Nama Barang</th><th>Jenis Aktivitas</th><th>Jumlah</th><th>Gudang</th><th>Keterangan</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>01/12/2026</td><td>Laptop</td><td>Barang Masuk</td><td>+10 Unit</td><td>Gudang Utama</td><td>Pembelian</td></tr>
                <tr><td>2</td><td>02/12/2026</td><td>Mouse</td><td>Barang Keluar</td><td>-5 Unit</td><td>Gudang Utama</td><td>Operasional</td></tr>
                <tr><td>3</td><td>03/12/2026</td><td>Keyboard</td><td>Transfer</td><td>8 Unit</td><td>Gudang Cabang</td><td>Transfer gudang</td></tr>
                <tr><td>4</td><td>04/12/2026</td><td>Laptop</td><td>Penyesuaian</td><td>-2 Unit</td><td>Gudang Utama</td><td>Barang rusak</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
