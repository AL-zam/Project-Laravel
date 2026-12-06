
@extends('layouts.client')

@section('title', 'Buat Stok Opname')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Buat Stok Opname</h1><p>Buat jadwal pemeriksaan fisik barang.</p></div>
    <a href="{{ url('/preview/client/inventory/opnames') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Formulir pratinjau. Data belum disimpan ke database.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Informasi Stok Opname</h2><p>Lengkapi informasi pemeriksaan.</p></div></div>
    <form>
        <div class="form-grid">
            <div class="form-group"><label for="kode">Kode Opname</label><input id="kode" class="form-control" value="OPN-004" disabled></div>
            <div class="form-group"><label for="tanggal">Tanggal Pemeriksaan</label><input type="date" id="tanggal" class="form-control"></div>
            <div class="form-group"><label for="gudang">Gudang</label><select id="gudang" class="form-control"><option value="">Pilih gudang</option><option>Gudang Utama</option><option>Gudang Cabang</option></select></div>
            <div class="form-group"><label for="petugas">Petugas Pemeriksa</label><input id="petugas" class="form-control" placeholder="Nama petugas"></div>
            <div class="form-group"><label for="keterangan">Keterangan</label><input id="keterangan" class="form-control" placeholder="Catatan pemeriksaan"></div>
        </div>
        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/opnames') }}" class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>Buat Stok Opname</button>
        </div>
    </form>
</section>
@endsection
