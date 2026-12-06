
@extends('layouts.client')

@section('title', 'Data Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Barang</h1>
        <p>Kelola informasi barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/barang/tambah') }}"
       class="button button-primary">
        + Tambah Barang
    </a>
</div>

<div class="notice">
    Halaman ini merupakan tampilan awal. Data masih berupa contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Barang</h2>
            <p>Daftar barang yang tercatat dalam sistem.</p>
        </div>
        <span class="tag">3 Contoh Barang</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>BRG-001</td>
                    <td>Laptop</td>
                    <td>Elektronik</td>
                    <td>Unit</td>
                    <td><span class="tag">Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/menu/barang/detail') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/menu/barang/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>BRG-002</td>
                    <td>Mouse</td>
                    <td>Aksesori</td>
                    <td>Unit</td>
                    <td><span class="tag">Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/menu/barang/detail') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/menu/barang/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>BRG-003</td>
                    <td>Keyboard</td>
                    <td>Aksesori</td>
                    <td>Unit</td>
                    <td><span class="tag">Aktif</span></td>
                    <td>
                        <a href="{{ url('/preview/client/menu/barang/detail') }}" class="text-link">Detail</a>
                        |
                        <a href="{{ url('/preview/client/menu/barang/edit') }}" class="text-link">Edit</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
