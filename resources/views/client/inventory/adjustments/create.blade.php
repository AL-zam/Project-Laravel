
@extends('layouts.client')

@section('title', 'Buat Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Buat Penyesuaian Stok</h1>
        <p>Catat perubahan jumlah stok berdasarkan hasil pemeriksaan.</p>
    </div>
    <a href="{{ url('/preview/client/inventory/adjustments') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Formulir pratinjau. Data belum tersimpan ke database.</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Penyesuaian</h2>
            <p>Masukkan jumlah stok aktual dan alasan penyesuaian.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode Penyesuaian</label>
                <input id="kode" class="form-control" value="ADJ-004" disabled>
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" class="form-control">
            </div>
            <div class="form-group">
                <label for="barang">Nama Barang</label>
                <select id="barang" class="form-control">
                    <option value="">Pilih barang</option>
                    <option>Laptop</option>
                    <option>Mouse</option>
                    <option>Keyboard</option>
                </select>
            </div>
            <div class="form-group">
                <label for="gudang">Gudang</label>
                <select id="gudang" class="form-control">
                    <option value="">Pilih gudang</option>
                    <option>Gudang Utama</option>
                    <option>Gudang Cabang</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sistem">Stok Sistem</label>
                <input type="number" id="sistem" class="form-control" placeholder="Jumlah stok sistem">
            </div>
            <div class="form-group">
                <label for="aktual">Stok Aktual</label>
                <input type="number" id="aktual" class="form-control" min="0" placeholder="Jumlah stok aktual">
            </div>
            <div class="form-group">
                <label for="alasan">Alasan Penyesuaian</label>
                <select id="alasan" class="form-control">
                    <option value="">Pilih alasan</option>
                    <option>Barang rusak</option>
                    <option>Barang hilang</option>
                    <option>Kesalahan pencatatan</option>
                    <option>Hasil pemeriksaan fisik</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input id="keterangan" class="form-control" placeholder="Keterangan tambahan">
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/adjustments') }}" class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>Simpan Penyesuaian</button>
        </div>
    </form>
</section>
@endsection
