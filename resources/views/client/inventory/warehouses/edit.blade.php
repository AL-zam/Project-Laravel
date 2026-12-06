
@extends('layouts.client')

@section('title', 'Edit Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Edit Gudang</h1>
        <p>Perbarui informasi gudang yang terdaftar.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/warehouses') }}"
       class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice">
    Formulir ini merupakan pratinjau. Perubahan belum disimpan ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Gudang</h2>
            <p>Perbarui data Gudang Utama.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode Gudang</label>
                <input type="text" id="kode" name="kode"
                       class="form-control" value="GDG-001" disabled>
            </div>

            <div class="form-group">
                <label for="nama">Nama Gudang</label>
                <input type="text" id="nama" name="nama"
                       class="form-control" value="Gudang Utama">
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Gudang</label>
                <input type="text" id="lokasi" name="lokasi"
                       class="form-control" value="Gedung A">
            </div>

            <div class="form-group">
                <label for="penanggung_jawab">Penanggung Jawab</label>
                <input type="text" id="penanggung_jawab" name="penanggung_jawab"
                       class="form-control" value="Andi">
            </div>

            <div class="form-group">
                <label for="status">Status Gudang</label>
                <select id="status" name="status" class="form-control">
                    <option value="aktif" selected>Aktif</option>
                    <option value="tidak_aktif">Tidak Aktif</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan"
                       class="form-control" value="Gudang penyimpanan utama.">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/warehouses') }}"
               class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>
                Simpan Perubahan
            </button>
        </div>
    </form>
</section>
@endsection
