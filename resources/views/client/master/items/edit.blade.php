
@extends('layouts.client')

@section('title', 'Edit Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Edit Barang</h1>
        <p>Perbarui informasi barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
        Kembali
    </a>
</div>

<div class="notice">
    Halaman ini masih berupa tampilan awal. Perubahan belum disimpan ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Barang</h2>
            <p>Ubah data barang berikut.</p>
        </div>
    </div>

    <form>
        <div style="display: grid; gap: 18px; padding: 20px;">
            <div>
                <label for="kode">Kode Barang</label>
                <input id="kode" type="text" value="BRG-001" readonly>
            </div>

            <div>
                <label for="nama">Nama Barang</label>
                <input id="nama" type="text" value="Laptop">
            </div>

            <div>
                <label for="kategori">Kategori</label>
                <input id="kategori" type="text" value="Elektronik">
            </div>

            <div>
                <label for="satuan">Satuan</label>
                <input id="satuan" type="text" value="Unit">
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status">
                    <option value="aktif" selected>Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="button button-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
                    Batal
                </a>
            </div>
        </div>
    </form>
</section>
@endsection
