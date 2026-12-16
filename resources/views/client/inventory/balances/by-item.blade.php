
@extends('layouts.client')

@section('title', 'Distribusi Stok - '.$item->name)

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Distribusi Stok: {{ $item->name }}</h1>
        <p>Kode {{ $item->code }} · Kategori {{ $item->category?->name ?? '-' }} · Satuan {{ $item->unit?->name ?? '-' }}</p>
    </div>
    <a href="{{ route('client.inventory.balances.index') }}" class="button button-secondary">Kembali</a>
</div>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Total Stok pada Client</h2>
            <p>Batas stok minimum: {{ number_format((float) $item->min_stock, 2, ',', '.') }}</p>
        </div>
        <span class="tag">{{ number_format($totalStock, 2, ',', '.') }} {{ $item->unit?->symbol ?? $item->unit?->name ?? '' }}</span>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Gudang</th>
                    <th>Nama Gudang</th>
                    <th>Stok Tersedia</th>
                    <th>Status Gudang</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($balances as $balance)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $balance->warehouse?->code }}</code></td>
                        <td>{{ $balance->warehouse?->name }}</td>
                        <td>{{ number_format((float) $balance->quantity, 2, ',', '.') }}</td>
                        <td><x-status-badge :status="$balance->warehouse?->status ?? 'Aktif'" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state
                                title="Belum ada distribusi stok"
                                description="Barang ini belum memiliki saldo pada gudang mana pun."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection