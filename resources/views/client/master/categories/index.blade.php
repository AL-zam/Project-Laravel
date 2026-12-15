
@extends('layouts.client')

@section('title', 'Data Kategori')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Kategori</h1>
        <p>Kelola kategori barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/kategori/tambah') }}"
       class="button button-primary">
        + Tambah Kategori
    </a>
</div>

<div class="notice">
    Halaman ini masih berupa tampilan awal dengan data contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Kategori</h2>
            <p>Daftar kategori barang yang tersedia.</p>
        </div>
        <span class="tag">3 Contoh Kategori</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>KAT-001</td>
                    <td>Elektronik</td>
                    <td>Peralatan elektronik</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/kategori/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>KAT-002</td>
                    <td>Aksesori</td>
                    <td>Perlengkapan pendukung</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/kategori/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>KAT-003</td>
                    <td>Peralatan Kantor</td>
                    <td>Kebutuhan operasional kantor</td>
                    <td><x-status-badge status="nonaktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/kategori/edit') }}" class="text-link">Edit</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
