
@extends('layouts.client')

@section('title', 'Barang Keluar')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Barang Keluar</h1>
        <p>Catat dan pantau seluruh pengeluaran stok dari gudang.</p>
    </div>
    <a href="{{ route('client.inventory.stock-out.create') }}" class="button button-primary">+ Tambah Barang Keluar</a>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Barang Keluar</h2>
            <p>Sistem otomatis menolak transaksi jika jumlah keluar melebihi saldo gudang.</p>
        </div>
        <span class="tag">{{ $transactions->total() }} Transaksi</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.stock-out.index') }}" class="filter-bar">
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
            placeholder="Cari referensi, tujuan, atau barang..."
        >

        <button type="submit" class="button button-primary">Cari</button>

        @if ($filters['warehouse_id'] !== null || $filters['search'] !== '')
            <a href="{{ route('client.inventory.stock-out.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Referensi</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Gudang Asal</th>
                    <th>Jumlah</th>
                    <th>Tujuan / Penerima</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ ($transactions->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $transaction->reference_code }}</code></td>
                        <td>{{ $transaction->occurred_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->item?->code }} — {{ $transaction->item?->name }}</td>
                        <td>{{ $transaction->warehouse?->name }}</td>
                        <td>-{{ number_format((float) $transaction->quantity, 2, ',', '.') }} {{ $transaction->item?->unit?->symbol ?? '' }}</td>
                        <td>{{ $transaction->destination ?: '-' }}</td>
                        <td>
                            <a href="{{ route('client.inventory.stock-out.show', $transaction) }}" class="text-link">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <x-empty-state
                                title="Belum ada transaksi barang keluar"
                                description="Tambahkan transaksi barang keluar saat barang didistribusikan atau digunakan."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$transactions" />
</section>
@endsection