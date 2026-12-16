@extends('layouts.client')

@section('title', 'Detail Gudang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Gudang</h1>
        <p>Informasi lengkap gudang dan saldo stok barang di dalamnya.</p>
    </div>

    <a href="{{ route('client.inventory.warehouses.index') }}" class="button button-quiet">
        Kembali
    </a>
</div>

<x-flash-message />

@if (isset($warehouse))
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $warehouse->name }}</h2>
                <p>Kode: <code>{{ $warehouse->code }}</code></p>
            </div>
            <x-status-badge :status="$warehouse->status" />
        </div>

        <div style="padding: 20px;">
            <table class="data-table">
                <tbody>
                    <tr>
                        <th>Kode Gudang</th>
                        <td><code>{{ $warehouse->code }}</code></td>
                    </tr>
                    <tr>
                        <th>Nama Gudang</th>
                        <td>{{ $warehouse->name }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $warehouse->location ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $warehouse->description ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                <a href="{{ route('client.inventory.warehouses.edit', $warehouse) }}" class="button button-primary">
                    Edit Gudang
                </a>
                <a href="{{ route('client.inventory.warehouses.index') }}" class="button button-quiet">
                    Kembali ke Daftar Gudang
                </a>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Stok Barang di Gudang Ini</h2>
                <p>Daftar saldo stok terkini pada gudang {{ $warehouse->name }}.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warehouse->stockBalances as $balance)
                        <tr>
                            <td><code>{{ $balance->item?->code ?? '-' }}</code></td>
                            <td>{{ $balance->item?->name ?? '-' }}</td>
                            <td>{{ $balance->quantity }} {{ $balance->item?->unit?->symbol }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <x-empty-state
                                    title="Belum ada stok di gudang ini"
                                    description="Saldo barang akan tampil setelah ada pencatatan stok awal atau barang masuk."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection
