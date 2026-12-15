
@extends('layouts.client')

@section('title', 'Saldo Stok per Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Saldo Stok per Barang</h1>
        <p>Rincian jumlah barang pada setiap gudang.</p>
    </div>
    <a href="{{ url('/preview/client/inventory/balances') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Data berikut merupakan contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Rincian Stok Laptop</h2><p>Kode barang BRG-001.</p></div><span class="tag">20 Unit</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Gudang</th><th>Stok</th><th>Stok Minimum</th><th>Status</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>Gudang Utama</td><td>15 Unit</td><td>5 Unit</td><td><span class="tag">Tersedia</span></td></tr>
                <tr><td>2</td><td>Gudang Cabang</td><td>5 Unit</td><td>3 Unit</td><td><span class="tag">Tersedia</span></td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
