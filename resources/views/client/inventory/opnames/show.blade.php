
@extends('layouts.client')

@section('title', 'Detail Stok Opname')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Detail Stok Opname</h1><p>Informasi hasil pemeriksaan fisik persediaan.</p></div>
    <a href="{{ url('/preview/client/inventory/opnames') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Informasi berikut merupakan data contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Informasi OPN-001</h2><p>Hasil pemeriksaan Gudang Utama.</p></div><span class="tag">Selesai</span></div>
    <div class="form-grid">
        <div class="form-group"><label>Kode Opname</label><p>OPN-001</p></div>
        <div class="form-group"><label>Tanggal</label><p>01/12/2026</p></div>
        <div class="form-group"><label>Gudang</label><p>Gudang Utama</p></div>
        <div class="form-group"><label>Petugas</label><p>Andi</p></div>
        <div class="form-group"><label>Jumlah Barang</label><p>25 jenis barang</p></div>
        <div class="form-group"><label>Status</label><p>Selesai</p></div>
    </div>
</section>

<section class="panel">
    <div class="panel-heading"><div><h2>Ringkasan Hasil Pemeriksaan</h2><p>Perbandingan stok sistem dengan stok fisik.</p></div></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Nama Barang</th><th>Stok Sistem</th><th>Stok Fisik</th><th>Selisih</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>Laptop</td><td>10</td><td>10</td><td>0</td></tr>
                <tr><td>2</td><td>Mouse</td><td>20</td><td>18</td><td>-2</td></tr>
                <tr><td>3</td><td>Keyboard</td><td>15</td><td>15</td><td>0</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
