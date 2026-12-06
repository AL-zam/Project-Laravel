
@extends('layouts.client')

@section('title', 'Data Satuan')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Satuan</h1>
        <p>Kelola satuan pengukuran barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/satuan/tambah') }}"
       class="button button-primary">
        + Tambah Satuan
    </a>
</div>

<div class="notice">
    Halaman ini masih berupa tampilan awal dengan data contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Satuan</h2>
            <p>Daftar satuan yang tersedia dalam sistem.</p>
        </div>
        <span class="tag">3 Contoh Satuan</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Satuan</th>
                    <th>Nama Satuan</th>
                    <th>Simbol</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>STN-001</td>
                    <td>Unit</td>
                    <td>unit</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/satuan/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>STN-002</td>
                    <td>Kilogram</td>
                    <td>kg</td>
                    <td><x-status-badge status="aktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/satuan/edit') }}" class="text-link">Edit</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>STN-003</td>
                    <td>Liter</td>
                    <td>l</td>
                    <td><x-status-badge status="nonaktif" /></td>
                    <td><a href="{{ url('/preview/client/menu/satuan/edit') }}" class="text-link">Edit</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
