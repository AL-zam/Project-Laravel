
@extends('layouts.client')

@section('title', 'Tambah Transfer Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Tambah Transfer Barang</h1>
        <p>Catat pemindahan barang antar gudang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/transfers') }}"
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
            <h2>Informasi Transfer</h2>
            <p>Lengkapi data pemindahan barang.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="tanggal">Tanggal Transfer</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control">
            </div>

            <div class="form-group">
                <label for="kode">Kode Transfer</label>
                <input type="text" id="kode" name="kode"
                       class="form-control" value="TRF-004" disabled>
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
                <label for="jumlah">Jumlah Transfer</label>
                <input type="number" id="jumlah" name="jumlah"
                       class="form-control" min="1" placeholder="Masukkan jumlah">
            </div>

            <div class="form-group">
                <label for="asal">Gudang Asal</label>
                <select id="asal" name="asal" class="form-control">
                    <option value="">Pilih gudang asal</option>
                    <option value="Gudang Utama">Gudang Utama</option>
                    <option value="Gudang Cabang">Gudang Cabang</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tujuan">Gudang Tujuan</label>
                <select id="tujuan" name="tujuan" class="form-control">
                    <option value="">Pilih gudang tujuan</option>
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
            <a href="{{ url('/preview/client/inventory/transfers') }}"
               class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>
                Simpan Transfer
            </button>
        </div>
    </form>
</section>
@endsection
