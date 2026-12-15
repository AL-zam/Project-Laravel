
@extends('layouts.client')

@section('title', 'Import Data Barang')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Import Data Barang</h1>
        <p>Impor data barang menggunakan file spreadsheet.</p>
    </div>

    <a href="{{ url('/preview/client/menu/barang') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Proses import belum terhubung ke backend.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Upload File</h2>
            <p>Pilih file data barang yang ingin diimpor.</p>
        </div>
    </div>

    <form>
        <div class="form-group">
            <label for="file">File Data Barang</label>
            <input
                class="form-control"
                type="file"
                id="file"
                name="file"
                accept=".xlsx,.xls,.csv"
                disabled
            >
            <small>Format yang direncanakan: XLSX, XLS, atau CSV.</small>
        </div>

        <div class="form-actions">
            <button type="button" class="button button-primary" disabled>
                Import Data
            </button>
        </div>
    </form>
</div>
@endsection
