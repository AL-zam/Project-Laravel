
@extends('layouts.client')

@section('title', 'Saldo Stok - '.$warehouse->name)

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Saldo Gudang: {{ $warehouse->name }}</h1>
        <p>Kode gudang {{ $warehouse->code }} · {{ $warehouse->location ?: 'Lokasi belum diisi' }}</p>
    </div>
    <a href="{{ route('client.inventory.balances.index') }}" class="button button-secondary">Kembali</a>
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Barang pada Gudang</h2>
            <p>Saldo terkini setiap barang yang tersimpan di {{ $warehouse->name }}.</p>
        </div>
        <span class="tag">{{ $balances->total() }} Barang</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.balances.warehouse', $warehouse) }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $search }}"
            placeholder="Cari kode atau nama barang..."
        >
        <button type="submit" class="button button-primary">Cari</button>
        @if ($search !== '')
            <a href="{{ route('client.inventory.balances.warehouse', $warehouse) }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Min. Stok</th>
                    <th>Status</th>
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
                        <td>{{ $balance->item?->category?->name ?? '-' }}</td>
                        <td>{{ number_format($qty, 2, ',', '.') }} {{ $balance->item?->unit?->symbol ?? '' }}</td>
                        <td>{{ number_format($min, 2, ',', '.') }}</td>
                        <td><x-stock-status-badge :status="$stockState" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state
                                title="Gudang belum memiliki stok"
                                description="Belum ada saldo barang tercatat pada gudang ini."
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