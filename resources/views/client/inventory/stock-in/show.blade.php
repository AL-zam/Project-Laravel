
@extends('layouts.client')

@section('title', 'Detail Barang Masuk')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Barang Masuk</h1>
        <p>Informasi lengkap transaksi barang masuk.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/stock-in') }}"
       class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice">
    Informasi berikut merupakan data contoh untuk pratinjau.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Detail transaksi BM-001.</p>
        </div>
        <span class="tag">Selesai</span>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label>Kode Transaksi</label>
            <p>BM-001</p>
        </div>

        <div class="form-group">
            <label>Tanggal Masuk</label>
            <p>01/12/2026</p>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <p>Laptop</p>
        </div>

        <div class="form-group">
            <label>Jumlah Masuk</label>
            <p>10 Unit</p>
        </div>

        <div class="form-group">
            <label>Sumber Barang</label>
            <p>Pembelian</p>
        </div>

        <div class="form-group">
            <label>Gudang Tujuan</label>
            <p>Gudang Utama</p>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <p>Penerimaan barang pembelian.</p>
        </div>
    </div>
</section>
@endsection
