
@extends('layouts.client')

@section('title', 'Data Merek')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Merek</h1>
        <p>Kelola informasi merek barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/merek/tambah') }}"
       class="button button-primary">
        + Tambah Merek
    </a>
</div>

<div class="notice">
    Halaman ini masih berupa tampilan awal dengan data contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Merek</h2>
            <p>Daftar merek barang yang tersedia.</p>
        </div>
        <span class="tag">3 Contoh Merek</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Merek</th>
                    <th>Nama Merek</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>MRK-001</td>
                    <td>Logitech</td>
                    <td>Perangkat komputer</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/merek/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>MRK-002</td>
                    <td>Samsung</td>
                    <td>Perangkat elektronik</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/merek/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>MRK-003</td>
                    <td>Lenovo</td>
                    <td>Komputer dan laptop</td>
                    <td><x-status-badge status="nonaktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/merek/edit') }}" class="text-link">Edit</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
