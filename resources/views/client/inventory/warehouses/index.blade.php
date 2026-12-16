@extends('layouts.client')

@section('title', 'Data Gudang')

@section('content')
@php
    $filters = $filters ?? ['search' => '', 'status' => ''];
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Data Gudang</h1>
        <p>Kelola lokasi penyimpanan inventaris milik client Anda.</p>
    </div>

    <a href="{{ route('client.inventory.warehouses.create') }}" class="button button-primary">
        + Tambah Gudang
    </a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Gudang</h2>
            <p>Gudang nonaktif tidak dapat dipilih untuk transaksi stok baru.</p>
        </div>
        @if (isset($warehouses))
            <span class="tag">{{ $warehouses->total() }} Gudang</span>
        @endif
    </div>

    <form method="GET" action="{{ route('client.inventory.warehouses.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari kode atau nama gudang..."
        >
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Cari</button>
        @if ($filters['search'] !== '' || $filters['status'] !== '')
            <a href="{{ route('client.inventory.warehouses.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Gudang</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($warehouses ?? [] as $warehouse)
                    @php
                        $isAktif = $warehouse->status === 'Aktif';
                        $modalId = 'confirm-warehouse-status-'.$warehouse->id;
                    @endphp
                    <tr>
                        <td>{{ ($warehouses->firstItem() ?? 1) + $loop->index }}</td>
                        <td><code>{{ $warehouse->code }}</code></td>
                        <td>{{ $warehouse->name }}</td>
                        <td>{{ $warehouse->location ?: '-' }}</td>
                        <td><x-status-badge :status="$warehouse->status" /></td>
                        <td>
                            <a href="{{ route('client.inventory.warehouses.show', $warehouse) }}" class="text-link">Detail</a>
                            |
                            <a href="{{ route('client.inventory.warehouses.edit', $warehouse) }}" class="text-link">Edit</a>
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
                                :title="$isAktif ? 'Nonaktifkan Gudang?' : 'Aktifkan Gudang?'"
                                :message="$isAktif
                                    ? 'Gudang '.$warehouse->name.' tidak dapat dipakai untuk transaksi stok baru, tetapi data historis tetap tersimpan.'
                                    : 'Gudang '.$warehouse->name.' akan diaktifkan kembali.'"
                                :action="route('client.inventory.warehouses.status', $warehouse)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state
                                title="Belum ada gudang"
                                description="Tambahkan gudang pertama untuk mulai mencatat lokasi stok barang."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($warehouses))
        <x-pagination :paginator="$warehouses" />
    @endif
</section>
@endsection
