
@extends('layouts.client')

@section('title', 'Input Hasil Opname')

@section('content')
<div class="page-heading">
    <div><span class="eyebrow">INVENTARIS</span><h1>Input Hasil Opname</h1><p>Masukkan hasil perhitungan fisik barang.</p></div>
    <a href="{{ url('/preview/client/inventory/opnames') }}" class="button button-secondary">Kembali</a>
</div>

<div class="notice">Data berikut merupakan contoh untuk pratinjau.</div>

<section class="panel">
    <div class="panel-heading"><div><h2>Hasil Pemeriksaan OPN-002</h2><p>Gudang Cabang · 03/12/2026</p></div></div>
    <form>
        <div class="table-scroll">
            <table class="data-table">
                <thead><tr><th>No.</th><th>Nama Barang</th><th>Stok Sistem</th><th>Stok Fisik</th><th>Keterangan</th></tr></thead>
                <tbody>
                    <tr><td>1</td><td>Laptop</td><td>10 Unit</td><td><input type="number" class="form-control" value="10" min="0"></td><td>Sesuai</td></tr>
                    <tr><td>2</td><td>Mouse</td><td>20 Unit</td><td><input type="number" class="form-control" value="18" min="0"></td><td>Selisih kurang</td></tr>
                    <tr><td>3</td><td>Keyboard</td><td>15 Unit</td><td><input type="number" class="form-control" value="15" min="0"></td><td>Sesuai</td></tr>
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <button type="button" class="button button-primary" disabled>Simpan Hasil Opname</button>
        </div>
    </form>
</section>
@endsection
