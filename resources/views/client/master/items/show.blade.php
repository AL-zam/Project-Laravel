@extends('layouts.client')

@section('title', 'Detail Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Detail Barang</h1>
        <p>Informasi lengkap barang dan distribusi stok per gudang.</p>
    </div>

    <a href="{{ route('client.master.items.index') }}" class="button button-quiet">
        Kembali
    </a>
</div>

<x-flash-message />

@if (isset($item))
    @php
        $qty = (float) ($totalStock ?? 0);
        $min = (float) $item->min_stock;
        $stockState = $qty <= 0 ? 'habis' : ($min > 0 && $qty <= $min ? 'menipis' : 'tersedia');
    @endphp

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $item->name }}</h2>
                <p>Kode: <code>{{ $item->code }}</code></p>
            </div>
            <div>
                <x-status-badge :status="$item->status" />
                <x-stock-status-badge :status="$stockState" />
            </div>
        </div>

        <div style="padding: 20px;">
            <table class="data-table">
                <tbody>
                    <tr>
                        <th>Kode Barang</th>
                        <td><code>{{ $item->code }}</code></td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $item->name }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $item->category?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Merek</th>
                        <td>{{ $item->brand?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Satuan</th>
                        <td>{{ $item->unit?->name ?? '-' }} ({{ $item->unit?->symbol ?? '-' }})</td>
                    </tr>
                    <tr>
                        <th>Total Stok / Minimum</th>
                        <td>{{ $qty }} / {{ $min }} {{ $item->unit?->symbol }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $item->description ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                <a href="{{ route('client.master.items.edit', $item) }}" class="button button-primary">
                    Edit Barang
                </a>
                <a href="{{ route('client.master.items.index') }}" class="button button-quiet">
                    Kembali ke Daftar Barang
                </a>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Stok per Gudang</h2>
                <p>Saldo terkini barang pada setiap gudang.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Gudang</th>
                        <th>Nama Gudang</th>
                        <th>Jumlah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($item->stockBalances as $balance)
                        <tr>
                            <td><code>{{ $balance->warehouse?->code ?? '-' }}</code></td>
                            <td>{{ $balance->warehouse?->name ?? '-' }}</td>
                            <td>{{ $balance->quantity }} {{ $item->unit?->symbol }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <x-empty-state
                                    title="Belum ada saldo stok"
                                    description="Barang ini belum memiliki pencatatan stok pada gudang mana pun."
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
