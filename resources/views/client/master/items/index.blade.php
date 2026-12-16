@extends('layouts.client')

@section('title', 'Data Barang')

@section('content')
@php
    $filters = $filters ?? [
        'search' => '',
        'category_id' => '',
        'brand_id' => '',
        'status' => '',
        'warehouse_id' => '',
        'stock_condition' => '',
    ];
    $hasFilter = collect($filters)->contains(fn ($v) => $v !== '');
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Barang</h1>
        <p>Kelola informasi barang, stok minimum, dan status dalam inventaris.</p>
    </div>

    <a href="{{ route('client.master.items.create') }}" class="button button-primary">
        + Tambah Barang
    </a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Barang</h2>
            <p>Daftar barang milik client aktif beserta kondisi stok terkini.</p>
        </div>
        @if (isset($items))
            <span class="tag">{{ $items->total() }} Barang</span>
        @endif
    </div>

    <form method="GET" action="{{ route('client.master.items.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari kode atau nama barang..."
        >
        <select name="category_id" class="form-control">
            <option value="">Semua Kategori</option>
            @foreach ($categories ?? [] as $cat)
                <option value="{{ $cat->id }}" @selected((string) $filters['category_id'] === (string) $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <select name="brand_id" class="form-control">
            <option value="">Semua Merek</option>
            @foreach ($brands ?? [] as $br)
                <option value="{{ $br->id }}" @selected((string) $filters['brand_id'] === (string) $br->id)>
                    {{ $br->name }}
                </option>
            @endforeach
        </select>
        <select name="warehouse_id" class="form-control">
            <option value="">Semua Gudang</option>
            @foreach ($warehouses ?? [] as $wh)
                <option value="{{ $wh->id }}" @selected((string) $filters['warehouse_id'] === (string) $wh->id)>
                    {{ $wh->name }}
                </option>
            @endforeach
        </select>
        <select name="stock_condition" class="form-control">
            <option value="">Semua Kondisi Stok</option>
            <option value="normal" @selected($filters['stock_condition'] === 'normal')>Normal / Tersedia</option>
            <option value="menipis" @selected($filters['stock_condition'] === 'menipis')>Menipis</option>
            <option value="habis" @selected($filters['stock_condition'] === 'habis')>Habis</option>
        </select>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Filter</button>
        @if ($hasFilter)
            <a href="{{ route('client.master.items.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Merek</th>
                    <th>Stok / Min</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items ?? [] as $item)
                    @php
                        $isAktif = $item->status === 'Aktif';
                        $modalId = 'confirm-item-status-'.$item->id;
                        $qty = (float) ($item->total_stock ?? 0);
                        $min = (float) $item->min_stock;
                        $stockState = $qty <= 0 ? 'habis' : ($min > 0 && $qty <= $min ? 'menipis' : 'tersedia');
                    @endphp
                    <tr>
                        <td>{{ ($items->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $item->code }}</code></td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                        <td>{{ $item->brand?->name ?? '-' }}</td>
                        <td>{{ rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') }} / {{ rtrim(rtrim(number_format($min, 2, '.', ''), '0'), '.') }} {{ $item->unit?->symbol }}</td>
                        <td><x-stock-status-badge :status="$stockState" /></td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td>
                            <a href="{{ route('client.master.items.show', $item) }}" class="text-link">Detail</a>
                            |
                            <a href="{{ route('client.master.items.edit', $item) }}" class="text-link">Edit</a>
                            |
                            <button
                                type="button"
                                class="text-link"
                                onclick="document.getElementById('{{ $modalId }}').showModal()"
                            >
                                {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>

                            <x-confirm-modal
                                :id="$modalId"
                                :title="$isAktif ? 'Nonaktifkan Barang?' : 'Aktifkan Barang?'"
                                :message="$isAktif
                                    ? 'Barang '.$item->name.' tidak dapat dipakai transaksi baru, tetapi riwayat stoknya tetap tersimpan.'
                                    : 'Barang '.$item->name.' akan kembali dapat dipakai pada transaksi stok.'"
                                :action="route('client.master.items.status', $item)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <x-empty-state
                                title="Belum ada data barang"
                                description="Tidak ada barang yang sesuai dengan pencarian atau filter yang dipilih."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($items))
        <x-pagination :paginator="$items" />
    @endif
</section>
@endsection
