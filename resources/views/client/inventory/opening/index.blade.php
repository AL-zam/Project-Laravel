
@extends('layouts.client')

@section('title', 'Stok Awal')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Stok Awal</h1>
        <p>Kelola pencatatan saldo persediaan awal barang per gudang.</p>
    </div>
    <a href="{{ route('client.inventory.opening.create') }}" class="button button-primary">+ Tambah Stok Awal</a>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Stok Awal</h2>
            <p>Stok awal hanya dapat ditetapkan satu kali untuk setiap pasangan barang dan gudang.</p>
        </div>
        <span class="tag">{{ $openings->total() }} Catatan</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.opening.index') }}" class="filter-bar">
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
            placeholder="Cari referensi, kode, atau nama barang..."
        >

        <button type="submit" class="button button-primary">Cari</button>

        @if ($filters['warehouse_id'] !== null || $filters['search'] !== '')
            <a href="{{ route('client.inventory.opening.index') }}" class="button button-quiet">Reset</a>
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
                    <th>Gudang</th>
                    <th>Jumlah Awal</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($openings as $opening)
                    <tr>
                        <td>{{ ($openings->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $opening->reference_code }}</code></td>
                        <td>{{ $opening->occurred_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $opening->item?->code }} — {{ $opening->item?->name }}</td>
                        <td>{{ $opening->warehouse?->name }}</td>
                        <td>{{ number_format((float) $opening->quantity, 2, ',', '.') }} {{ $opening->item?->unit?->symbol ?? '' }}</td>
                        <td>{{ $opening->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state
                                title="Belum ada pencatatan stok awal"
                                description="Klik tombol Tambah Stok Awal untuk menetapkan saldo awal barang pada gudang."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$openings" />
</section>
@endsection