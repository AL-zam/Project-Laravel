
@extends('layouts.client')

@section('title', 'Saldo Stok per Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Saldo Stok per Gudang</h1>
        <p>Rincian persediaan barang berdasarkan lokasi gudang.</p>
    </div>
    <a href="{{ url('/preview/client/inventory/balances') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Data berikut merupakan contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Stok Gudang Utama</h2><p>Daftar barang yang tersimpan di gudang utama.</p></div><span class="tag">3 Contoh Barang</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Satuan</th><th>Status</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>BRG-001</td><td>Laptop</td><td>Elektronik</td><td>15</td><td>Unit</td><td><span class="tag">Tersedia</span></td></tr>
                <tr><td>2</td><td>BRG-002</td><td>Mouse</td><td>Aksesori</td><td>8</td><td>Unit</td><td><span class="tag">Menipis</span></td></tr>
                <tr><td>3</td><td>BRG-003</td><td>Keyboard</td><td>Aksesori</td><td>0</td><td>Unit</td><td><span class="tag">Habis</span></td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
