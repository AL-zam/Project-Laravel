
@extends('layouts.client')

@section('title', 'Tambah Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Tambah Barang</h1>
        <p>Masukkan informasi barang yang akan dicatat.</p>
    </div>

    <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
        Kembali
    </a>
</div>

<div class="notice">
    Form ini masih berupa tampilan awal dan belum menyimpan data ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Barang</h2>
            <p>Lengkapi data barang berikut.</p>
        </div>
    </div>

    <form>
        <div style="display: grid; gap: 18px; padding: 20px;">
            <div>
                <label for="kode">Kode Barang</label>
                <input id="kode" type="text" placeholder="Contoh: BRG-004" class="form-control">
            </div>

            <div>
                <label for="nama">Nama Barang</label>
                <input id="nama" type="text" placeholder="Masukkan nama barang" class="form-control">
            </div>

            <div>
                <label for="kategori">Kategori</label>
                <input id="kategori" type="text" placeholder="Contoh: Elektronik" class="form-control">
            </div>

            <div>
                <label for="satuan">Satuan</label>
                <input id="satuan" type="text" placeholder="Contoh: Unit" class="form-control">
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status" class="form-control">
                    <option value="">Pilih status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="button button-primary">
                    Simpan Barang
                </button>

                <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
                    Batal
                </a>
            </div>
        </div>
    </form>
</section>
@endsection
