
@extends('layouts.client')

@section('title', 'Detail Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Gudang</h1>
        <p>Informasi lengkap lokasi penyimpanan barang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/warehouses') }}"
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
            <h2>Informasi Gudang</h2>
            <p>Detail GDG-001.</p>
        </div>
        <span class="tag">Aktif</span>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label>Kode Gudang</label>
            <p>GDG-001</p>
        </div>

        <div class="form-group">
            <label>Nama Gudang</label>
            <p>Gudang Utama</p>
        </div>

        <div class="form-group">
            <label>Lokasi Gudang</label>
            <p>Gedung A</p>
        </div>

        <div class="form-group">
            <label>Penanggung Jawab</label>
            <p>Andi</p>
        </div>

        <div class="form-group">
            <label>Status Gudang</label>
            <p>Aktif</p>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <p>Gudang penyimpanan utama.</p>
        </div>
    </div>
</section>
@endsection
