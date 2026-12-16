
@extends('layouts.client')

@section('title', 'Stok per Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Stok per Gudang</h1>
        <p>Pantau saldo persediaan barang pada setiap gudang milik client Anda.</p>
    </div>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Ringkasan Saldo</h2>
            <p>Agregasi langsung dari saldo stok terkini pada client aktif.</p>
        </div>
        <span class="tag">{{ $summary['total_rows'] }} Baris Saldo</span>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Total Kuantitas</label>
            <p><strong>{{ number_format($summary['total_quantity'], 2, ',', '.') }}</strong></p>
        </div>
        <div class="form-group">
            <label>Stok Menipis</label>
            <p><strong>{{ $summary['low_stock'] }}</strong></p>
        </div>
        <div class="form-group">
            <label>Stok Habis</label>
            <p><strong>{{ $summary['out_of_stock'] }}</strong></p>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Saldo Stok</h2>
            <p>Filter berdasarkan gudang, barang, atau kondisi stok.</p>
        </div>
        <span class="tag">{{ $balances->total() }} Data</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.balances.index') }}" class="filter-bar">
        <select name="warehouse_id" class="form-control">
            <option value="">Semua Gudang</option>
            @foreach ($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}" @selected($filters['warehouse_id'] === $warehouse->id)>
                    {{ $warehouse->code }} — {{ $warehouse->name }}
                </option>
            @endforeach
        </select>

        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari kode atau nama barang..."
        >

        <select name="stock_status" class="form-control">
            <option value="">Semua Kondisi</option>
            <option value="tersedia" @selected($filters['stock_status'] === 'tersedia')>Tersedia</option>
            <option value="menipis" @selected($filters['stock_status'] === 'menipis')>Menipis</option>
            <option value="habis" @selected($filters['stock_status'] === 'habis')>Habis</option>
        </select>

        <button type="submit" class="button button-primary">Filter</button>

        @if ($filters['warehouse_id'] !== null || $filters['search'] !== '' || $filters['stock_status'] !== '')
            <a href="{{ route('client.inventory.balances.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Gudang</th>
                    <th>Stok</th>
                    <th>Min. Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($balances as $balance)
                    @php
                        $qty = (float) $balance->quantity;
                        $min = (float) ($balance->item?->min_stock ?? 0);
                        $stockState = $qty <= 0 ? 'habis' : ($qty <= $min ? 'menipis' : 'tersedia');
                    @endphp
                    <tr>
                        <td>{{ ($balances->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $balance->item?->code }}</code></td>
                        <td>{{ $balance->item?->name }}</td>
                        <td>
                            <a href="{{ route('client.inventory.balances.warehouse', $balance->warehouse_id) }}" class="text-link">
                                {{ $balance->warehouse?->name }}
                            </a>
                        </td>
                        <td>{{ number_format($qty, 2, ',', '.') }}</td>
                        <td>{{ number_format($min, 2, ',', '.') }}</td>
                        <td>{{ $balance->item?->unit?->symbol ?? $balance->item?->unit?->name ?? '-' }}</td>
                        <td><x-stock-status-badge :status="$stockState" /></td>
                        <td>
                            <a href="{{ route('client.inventory.balances.item', $balance->item_id) }}" class="text-link">
                                Distribusi Barang
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <x-empty-state
                                title="Belum ada data saldo stok"
                                description="Catat stok awal atau barang masuk untuk mulai melihat saldo per gudang."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$balances" />
</section>
@endsection