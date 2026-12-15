
@extends('layouts.client')

@section('title', 'Tambah Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Tambah Gudang</h1>
        <p>Tambahkan lokasi penyimpanan baru.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/warehouses') }}"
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
            <h2>Informasi Gudang</h2>
            <p>Lengkapi data gudang yang akan ditambahkan.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="kode">Kode Gudang</label>
                <input type="text" id="kode" name="kode"
                       class="form-control" value="GDG-004" disabled>
            </div>

            <div class="form-group">
                <label for="nama">Nama Gudang</label>
                <input type="text" id="nama" name="nama"
                       class="form-control" placeholder="Masukkan nama gudang">
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Gudang</label>
                <input type="text" id="lokasi" name="lokasi"
                       class="form-control" placeholder="Masukkan lokasi gudang">
            </div>

            <div class="form-group">
                <label for="penanggung_jawab">Penanggung Jawab</label>
                <input type="text" id="penanggung_jawab" name="penanggung_jawab"
                       class="form-control" placeholder="Nama penanggung jawab">
            </div>

            <div class="form-group">
                <label for="status">Status Gudang</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Pilih status</option>
                    <option value="aktif">Aktif</option>
                    <option value="tidak_aktif">Tidak Aktif</option>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" id="keterangan" name="keterangan"
                       class="form-control" placeholder="Keterangan tambahan">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ url('/preview/client/inventory/warehouses') }}"
               class="button button-secondary">Batal</a>
            <button type="button" class="button button-primary" disabled>
                Simpan Gudang
            </button>
        </div>
    </form>
</section>
@endsection
