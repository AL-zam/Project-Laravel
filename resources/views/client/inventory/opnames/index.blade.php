
@extends('layouts.client')

@section('title', 'Stok Opname')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Stok Opname</h1><p>Kelola pemeriksaan fisik persediaan barang.</p></div>
    <a href="{{ url('/preview/client/inventory/opnames/create') }}" class="button button-primary">+ Buat Stok Opname</a>
</div>

<div class="notice">Data berikut merupakan contoh dan belum terhubung ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Daftar Stok Opname</h2><p>Riwayat pemeriksaan persediaan.</p></div><span class="tag">3 Contoh Pemeriksaan</span></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Kode Opname</th><th>Tanggal</th><th>Gudang</th><th>Jumlah Barang</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>OPN-001</td><td>01/12/2026</td><td>Gudang Utama</td><td>25</td><td><span class="tag">Selesai</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/opnames/show') }}">Detail</a> | <a class="text-link" href="{{ url('/preview/client/inventory/opnames/count') }}">Hitung</a></td></tr>
                <tr><td>2</td><td>OPN-002</td><td>03/12/2026</td><td>Gudang Cabang</td><td>18</td><td><span class="tag">Berlangsung</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/opnames/show') }}">Detail</a> | <a class="text-link" href="{{ url('/preview/client/inventory/opnames/count') }}">Hitung</a></td></tr>
                <tr><td>3</td><td>OPN-003</td><td>05/12/2026</td><td>Gudang Utama</td><td>12</td><td><span class="tag">Draft</span></td><td><a class="text-link" href="{{ url('/preview/client/inventory/opnames/show') }}">Detail</a> | <a class="text-link" href="{{ url('/preview/client/inventory/opnames/count') }}">Hitung</a></td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
