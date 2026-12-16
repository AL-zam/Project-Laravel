@extends('layouts.client')

@section('title', 'Laporan Stok')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">LAPORAN</span>
        <h1>Laporan Stok</h1>
        <p>Informasi jumlah persediaan barang.</p>
    </div>
    <a href="{{ url('/preview/client/laporan') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<form method="GET" action="{{ url()->current() }}" class="panel">
    <div class="panel-header">
        <h2>Filter Laporan</h2>
    </div>

    <div class="form-grid">
        <div>
            <label for="search">Cari Barang</label>
            <input type="text" id="search" name="search"
                value="{{ request('search') }}" placeholder="Kode atau nama barang">
        </div>

        <div>
            <label for="category_id">ID Kategori</label>
            <input type="number" id="category_id" name="category_id"
                value="{{ request('category_id') }}" min="1">
        </div>

        <div>
            <label for="warehouse_id">ID Gudang</label>
            <input type="number" id="warehouse_id" name="warehouse_id"
                value="{{ request('warehouse_id') }}" min="1">
        </div>
    </div>

    <button type="submit" class="button button-primary">Terapkan Filter</button>
    <a href="{{ url()->current() }}" class="button button-secondary">Reset</a>
</form>

<div class="report-summary-grid">
    <div class="panel">
        <span>Total Jenis Barang</span>
        <h2>{{ $summary['total_items'] }}</h2>
    </div>
    <div class="panel">
        <span>Total Stok</span>
        <h2>{{ number_format($summary['total_quantity'], 2, ',', '.') }}</h2>
    </div>
    <div class="panel">
        <span>Stok Menipis</span>
        <h2>{{ $summary['low_stock'] }}</h2>
    </div>
    <div class="panel">
        <span>Stok Habis</span>
        <h2>{{ $summary['out_of_stock'] }}</h2>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Rincian Stok Barang</h2>
            <p>Daftar persediaan barang berdasarkan gudang.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Gudang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->item_code }}</td>
                        <td>{{ $row->item_name }}</td>
                        <td>{{ $row->category_name ?? '-' }}</td>
                        <td>{{ $row->warehouse_name }}</td>
                        <td>{{ number_format($row->quantity, 2, ',', '.') }}</td>
                        <td>{{ $row->unit_symbol ?? $row->unit_name ?? '-' }}</td>
                        <td>
                            @if ($row->stock_status === 'Habis')
                                <x-stock-status-badge status="habis" />
                            @elseif ($row->stock_status === 'Menipis')
                                <x-stock-status-badge status="menipis" />
                            @else
                                <x-stock-status-badge status="tersedia" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
