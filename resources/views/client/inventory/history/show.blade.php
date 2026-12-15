
@extends('layouts.client')

@section('title', 'Detail Riwayat Stok')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Detail Riwayat Stok</h1><p>Informasi perubahan stok barang.</p></div>
    <a href="{{ url('/preview/client/inventory/history') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Informasi berikut merupakan data contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Detail Aktivitas</h2><p>Transaksi barang masuk BM-001.</p></div><span class="tag">Selesai</span></div>
    <div class="form-grid">
        <div class="form-group"><label>Tanggal</label><p>01/12/2026</p></div>
        <div class="form-group"><label>Kode Transaksi</label><p>BM-001</p></div>
        <div class="form-group"><label>Nama Barang</label><p>Laptop</p></div>
        <div class="form-group"><label>Jenis Aktivitas</label><p>Barang Masuk</p></div>
        <div class="form-group"><label>Jumlah Perubahan</label><p>+10 Unit</p></div>
        <div class="form-group"><label>Gudang</label><p>Gudang Utama</p></div>
        <div class="form-group"><label>Stok Sebelum</label><p>10 Unit</p></div>
        <div class="form-group"><label>Stok Sesudah</label><p>20 Unit</p></div>
        <div class="form-group"><label>Keterangan</label><p>Penerimaan barang pembelian.</p></div>
    </div>
</section>
@endsection
