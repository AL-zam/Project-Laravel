
@extends('layouts.client')

@section('title', 'Tambah Barang Masuk')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Tambah Barang Masuk</h1>
        <p>Catat transaksi barang yang masuk ke gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/stock-in') }}"
       class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice">
    Formulir ini masih berupa pratinjau dan belum menyimpan data ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Lengkapi informasi barang masuk.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="tanggal">Tanggal Masuk</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control">
            </div>

            <div class="form-group">
                <label for="kode">Kode Transaksi</label>
                <input type="text" id="kode" name="kode"
                       class="form-control" value="BM-004" disabled>
            </div>

            <div class="form-group">
                <label for="barang">Nama Barang</label>
                <select id="barang" name="barang" class="form-control">
                    <option value="">Pilih barang</option>
                    <option value="BRG-001">Laptop</option>
                    <option value="BRG-002">Mouse</option>
                    <option value="BRG-003">Keyboard</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Masuk</label>
                <input type="number" id="jumlah" name="jumlah"
                       class="form-control" min="1" placeholder="Masukkan jumlah">
            </div>

            <div class="form-group">
                <label for="sumber">Sumber Barang</label>
                <select id="sumber" name="sumber" class="form-control">
                    <option value="">Pilih sumber</option>
                    <option value="Pembelian">Pembelian</option>
                    <option value="Retur">Retur</option>
                    <option value="Transfer">Transfer</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="gudang">Gudang Tujuan</label>
                <select id="gudang" name="gudang" class="form-control">
                    <option value="">Pilih gudang</option>
                    <option value="Gudang Utama">Gudang Utama</option>
                    <option value="Gudang Cabang">Gudang Cabang</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan"
                       class="form-control" placeholder="Keterangan tambahan">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/stock-in') }}"
               class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>
                Simpan Barang Masuk
            </button>
        </div>
    </form>
</section>
@endsection
