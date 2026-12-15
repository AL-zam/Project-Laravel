
@extends('layouts.client')

@section('title', 'Detail Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Penyesuaian Stok</h1>
        <p>Informasi transaksi penyesuaian persediaan.</p>
    </div>
    <a href="{{ url('/preview/client/inventory/adjustments') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Informasi berikut merupakan data contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Detail ADJ-001.</p>
        </div>
        <span class="tag">Selesai</span>
    </div>

    <div class="form-grid">
        <div class="form-group"><label>Kode Penyesuaian</label><p>ADJ-001</p></div>
        <div class="form-group"><label>Tanggal</label><p>01/12/2026</p></div>
        <div class="form-group"><label>Nama Barang</label><p>Laptop</p></div>
        <div class="form-group"><label>Gudang</label><p>Gudang Utama</p></div>
        <div class="form-group"><label>Stok Sistem</label><p>20 Unit</p></div>
        <div class="form-group"><label>Stok Aktual</label><p>18 Unit</p></div>
        <div class="form-group"><label>Selisih</label><p>-2 Unit</p></div>
        <div class="form-group"><label>Alasan</label><p>Barang rusak</p></div>
        <div class="form-group"><label>Keterangan</label><p>Ditemukan dua barang rusak saat pemeriksaan.</p></div>
    </div>
</section>
@endsection
