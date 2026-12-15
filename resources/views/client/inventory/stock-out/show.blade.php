
@extends('layouts.client')

@section('title', 'Detail Barang Keluar')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Barang Keluar</h1>
        <p>Informasi lengkap transaksi barang keluar.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/stock-out') }}"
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
            <p>Detail transaksi BK-001.</p>
        </div>
        <span class="tag">Selesai</span>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label>Kode Transaksi</label>
            <p>BK-001</p>
        </div>

        <div class="form-group">
            <label>Tanggal Keluar</label>
            <p>02/12/2026</p>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <p>Laptop</p>
        </div>

        <div class="form-group">
            <label>Jumlah Keluar</label>
            <p>2 Unit</p>
        </div>

        <div class="form-group">
            <label>Gudang Asal</label>
            <p>Gudang Utama</p>
        </div>

        <div class="form-group">
            <label>Tujuan Pengeluaran</label>
            <p>Divisi Keuangan</p>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <p>Pengeluaran untuk kebutuhan operasional.</p>
        </div>
    </div>
</section>
@endsection
