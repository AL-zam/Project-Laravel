
@extends('layouts.client')

@section('title', 'Data Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Data Gudang</h1>
        <p>Kelola informasi lokasi penyimpanan barang.</p>
    </div>

    <a href="{{ url('/preview/client/inventory/warehouses/create') }}"
       class="button button-primary">
        + Tambah Gudang
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Gudang</h2>
            <p>Informasi gudang yang terdaftar dalam sistem.</p>
        </div>
        <span class="tag">3 Contoh Gudang</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Gudang</th>
                    <th>Nama Gudang</th>
                    <th>Lokasi</th>
                    <th>Penanggung Jawab</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>GDG-001</td>
                    <td>Gudang Utama</td>
                    <td>Gedung A</td>
                    <td>Andi</td>
                    <td><span class="tag">Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/inventory/warehouses/show') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/inventory/warehouses/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>GDG-002</td>
                    <td>Gudang Cabang</td>
                    <td>Gedung B</td>
                    <td>Budi</td>
                    <td><span class="tag">Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/inventory/warehouses/show') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/inventory/warehouses/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>GDG-003</td>
                    <td>Gudang Cadangan</td>
                    <td>Gedung C</td>
                    <td>Rina</td>
                    <td><span class="tag">Tidak Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/inventory/warehouses/show') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/inventory/warehouses/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
