
@extends('layouts.client')

@section('title', 'Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Penyesuaian Stok</h1>
        <p>Koreksi saldo stok dengan alasan terdokumentasi tanpa menghapus riwayat lama.</p>
    </div>
    <a href="{{ route('client.inventory.adjustments.create') }}" class="button button-primary">+ Buat Penyesuaian</a>
</div>

<x-flash-message />
<x-flash-message type="error" />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Riwayat Penyesuaian Stok</h2>
            <p>Nilai selisih bertanda positif (+) menambah saldo dan negatif (-) mengurangi saldo.</p>
        </div>
        <span class="tag">{{ $adjustments->total() }} Penyesuaian</span>
    </div>

    <form method="GET" action="{{ route('client.inventory.adjustments.index') }}" class="filter-bar">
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
            placeholder="Cari referensi, alasan, atau barang..."
        >

        <button type="submit" class="button button-primary">Cari</button>

        @if ($filters['warehouse_id'] !== null || $filters['search'] !== '')
            <a href="{{ route('client.inventory.adjustments.index') }}" class="button button-quiet">Reset</a>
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
                    <th>Selisih</th>
                    <th>Saldo Akhir</th>
                    <th>Alasan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($adjustments as $adjustment)
                    @php
                        $diff = (float) $adjustment->quantity;
                        $sign = $diff > 0 ? '+' : '';
                    @endphp
                    <tr>
                        <td>{{ ($adjustments->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $adjustment->reference_code }}</code></td>
                        <td>{{ $adjustment->occurred_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $adjustment->item?->code }} — {{ $adjustment->item?->name }}</td>
                        <td>{{ $adjustment->warehouse?->name }}</td>
                        <td>{{ $sign }}{{ number_format($diff, 2, ',', '.') }}</td>
                        <td>{{ number_format((float) $adjustment->balance_after, 2, ',', '.') }}</td>
                        <td>{{ $adjustment->purpose ?: '-' }}</td>
                        <td>
                            <a href="{{ route('client.inventory.adjustments.show', $adjustment) }}" class="text-link">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <x-empty-state
                                title="Belum ada penyesuaian stok"
                                description="Buat penyesuaian stok ketika ditemukan selisih antara catatan sistem dan fisik."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$adjustments" />
</section>
@endsection