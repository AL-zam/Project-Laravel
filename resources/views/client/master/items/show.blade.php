
@extends('layouts.client')

@section('title', 'Detail Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Detail Barang</h1>
        <p>Informasi lengkap barang dalam inventaris.</p>
    </div>

    <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
        Kembali
    </a>
</div>

<div class="notice">
    Data berikut merupakan contoh dan belum terhubung ke database.
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Barang</h2>
            <p>Rincian barang yang dipilih.</p>
        </div>

        <span class="tag">Aktif</span>
    </div>

    <div style="padding: 20px;">
        <table class="data-table">
            <tbody>
                <tr>
                    <th>Kode Barang</th>
                    <td>BRG-001</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>Laptop</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>Elektronik</td>
                </tr>
                <tr>
                    <th>Satuan</th>
                    <td>Unit</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span class="tag">Aktif</span></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <a href="{{ url('/preview/client/menu/barang') }}" class="button button-quiet">
                Kembali ke Daftar Barang
            </a>
        </div>
    </div>
</section>
@endsection
