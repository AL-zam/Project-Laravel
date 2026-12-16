
@extends('layouts.client')

@section('title', 'Transfer Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Transfer Antar-Gudang</h1>
        <p>Pindahkan persediaan antar-gudang dalam client Anda secara atomik.</p>
    </div>
    <a href="{{ route('client.inventory.transfers.create') }}" class="button button-primary">+ Buat Transfer</a>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Transfer Barang</h2>
            <p>Setiap transfer menghasilkan pasangan transaksi keluar dan masuk dengan referensi yang sama.</p>
        </div>
        <span class="tag">{{ $transfers->total() }} Transfer</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.transfers.index') }}" class="filter-bar">
        <select name="warehouse_id" class="form-control">
            <option value="">Semua Gudang Asal</option>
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
            placeholder="Cari referensi, gudang, atau barang..."
        >

        <button type="submit" class="button button-primary">Cari</button>

        @if ($filters['warehouse_id'] !== null || $filters['search'] !== '')
            <a href="{{ route('client.inventory.transfers.index') }}" class="button button-quiet">Reset</a>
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
                    <th>Dari Gudang</th>
                    <th>Ke Gudang</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transfers as $transfer)
                    <tr>
                        <td>{{ ($transfers->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $transfer->reference_code }}</code></td>
                        <td>{{ $transfer->occurred_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $transfer->item?->code }} — {{ $transfer->item?->name }}</td>
                        <td>{{ $transfer->source ?: ($transfer->warehouse?->name ?? '-') }}</td>
                        <td>{{ $transfer->destination ?: '-' }}</td>
                        <td>{{ number_format((float) $transfer->quantity, 2, ',', '.') }} {{ $transfer->item?->unit?->symbol ?? '' }}</td>
                        <td>
                            <a href="{{ route('client.inventory.transfers.show', $transfer) }}" class="text-link">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <x-empty-state
                                title="Belum ada transfer antar-gudang"
                                description="Buat transfer baru untuk memindahkan barang dari satu gudang ke gudang lain."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$transfers" />
</section>
@endsection