
@extends('layouts.client')

@section('title', 'Stock Opname')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Stock Opname</h1>
        <p>Cocokkan saldo stok sistem dengan hasil perhitungan fisik gudang.</p>
    </div>
    <a href="{{ route('client.inventory.opnames.create') }}" class="button button-primary">+ Buat Stock Opname</a>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Stock Opname</h2>
            <p>Konfirmasi opname otomatis membukukan selisih sebagai transaksi penyesuaian stok.</p>
        </div>
        <span class="tag">{{ $opnames->total() }} Dokumen</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.opnames.index') }}" class="filter-bar">
        <select name="warehouse_id" class="form-control">
            <option value="">Semua Gudang</option>
            @foreach ($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}" @selected($filters['warehouse_id'] === $warehouse->id)>
                    {{ $warehouse->code }} — {{ $warehouse->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="draft" @selected($filters['status'] === 'draft')>Draf</option>
            <option value="confirmed" @selected($filters['status'] === 'confirmed')>Terkonfirmasi</option>
            <option value="cancelled" @selected($filters['status'] === 'cancelled')>Dibatalkan</option>
        </select>

        <button type="submit" class="button button-primary">Filter</button>

        @if ($filters['warehouse_id'] !== null || $filters['status'] !== '')
            <a href="{{ route('client.inventory.opnames.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Opname</th>
                    <th>Tanggal</th>
                    <th>Gudang</th>
                    <th>Jumlah Barang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($opnames as $opname)
                    @php
                        $statusEnum = \App\Enums\StockOpnameStatus::tryFrom($opname->status);
                    @endphp
                    <tr>
                        <td>{{ ($opnames->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $opname->code }}</code></td>
                        <td>{{ $opname->opname_date?->format('d/m/Y') }}</td>
                        <td>{{ $opname->warehouse?->name }}</td>
                        <td>{{ $opname->details_count }} barang</td>
                        <td><span class="tag">{{ $statusEnum?->label() ?? ucfirst($opname->status) }}</span></td>
                        <td>
                            <a href="{{ route('client.inventory.opnames.show', $opname) }}" class="text-link">Detail</a>
                            @if ($opname->status === 'draft')
                                |
                                <a href="{{ route('client.inventory.opnames.count', $opname) }}" class="text-link">Input Fisik</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state
                                title="Belum ada dokumen stock opname"
                                description="Buat draf stock opname baru untuk mulai mencocokkan stok fisik pada gudang."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$opnames" />
</section>
@endsection