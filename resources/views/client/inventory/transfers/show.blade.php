
@extends('layouts.client')

@section('title', 'Detail Transfer Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Transfer Barang</h1>
        <p>Informasi lengkap pemindahan barang antar gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/transfers') }}"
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
            <h2>Informasi Transfer</h2>
            <p>Detail transaksi TRF-001.</p>
        </div>
        <span class="tag">Selesai</span>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label>Kode Transfer</label>
            <p>TRF-001</p>
        </div>

        <div class="form-group">
            <label>Tanggal Transfer</label>
            <p>02/12/2026</p>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <p>Laptop</p>
        </div>

        <div class="form-group">
            <label>Jumlah Transfer</label>
            <p>5 Unit</p>
        </div>

        <div class="form-group">
            <label>Gudang Asal</label>
            <p>Gudang Utama</p>
        </div>

        <div class="form-group">
            <label>Gudang Tujuan</label>
            <p>Gudang Cabang</p>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <p>Pemindahan stok untuk kebutuhan gudang cabang.</p>
        </div>
    </div>
</section>
@endsection
