
@extends('layouts.client')

@section('title', 'Tambah Stok Awal')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Tambah Stok Awal</h1><p>Catat jumlah persediaan awal barang.</p></div>
    <a href="{{ url('/preview/client/inventory/opening') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Formulir pratinjau. Data belum disimpan ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Informasi Stok Awal</h2><p>Lengkapi data persediaan awal.</p></div></div>
    <form>
        <div class="form-grid">
            <div class="form-group"><label for="tanggal">Tanggal Pencatatan</label><input type="date" id="tanggal" class="form-control"></div>
            <div class="form-group"><label for="barang">Nama Barang</label><select id="barang" class="form-control"><option value="">Pilih barang</option><option>Laptop</option><option>Mouse</option><option>Keyboard</option></select></div>
            <div class="form-group"><label for="gudang">Gudang</label><select id="gudang" class="form-control"><option value="">Pilih gudang</option><option>Gudang Utama</option><option>Gudang Cabang</option></select></div>
            <div class="form-group"><label for="jumlah">Jumlah Stok Awal</label><input type="number" id="jumlah" class="form-control" min="0" placeholder="Masukkan jumlah"></div>
            <div class="form-group"><label for="keterangan">Keterangan</label><input type="text" id="keterangan" class="form-control" placeholder="Keterangan tambahan"></div>
        </div>
        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/opening') }}" class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>Simpan Stok Awal</button>
        </div>
    </form>
</section>
@endsection
