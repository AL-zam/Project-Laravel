
@extends('layouts.client')

@section('title', 'Detail Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Penyesuaian Stok</h1>
        <p>Referensi transaksi <code>{{ $transaction->reference_code }}</code></p>
    </div>
    <a href="{{ route('client.inventory.adjustments.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-flash-message />

@php
    $diff = (float) $transaction->quantity;
    $sign = $diff > 0 ? '+' : '';
@endphp

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Penyesuaian</h2>
            <p>Penyesuaian dicatat sebagai transaksi baru tanpa mengubah histori sebelumnya.</p>
        </div>
        <span class="tag">Penyesuaian Stok</span>
    </div>

    <div class="form-grid">
        <div class="form-group"><label>Kode Referensi</label><p><code>{{ $transaction->reference_code }}</code></p></div>
        <div class="form-group"><label>Tanggal</label><p>{{ $transaction->occurred_at?->format('d/m/Y H:i') }}</p></div>
        <div class="form-group"><label>Barang</label><p>{{ $transaction->item?->code }} — {{ $transaction->item?->name }}</p></div>
        <div class="form-group"><label>Gudang</label><p>{{ $transaction->warehouse?->code }} — {{ $transaction->warehouse?->name }}</p></div>
        <div class="form-group"><label>Selisih Penyesuaian</label><p>{{ $sign }}{{ number_format($diff, 2, ',', '.') }} {{ $transaction->item?->unit?->symbol ?? '' }}</p></div>
        <div class="form-group"><label>Saldo Setelah Penyesuaian</label><p>{{ number_format((float) $transaction->balance_after, 2, ',', '.') }} {{ $transaction->item?->unit?->symbol ?? '' }}</p></div>
        <div class="form-group"><label>Alasan</label><p>{{ $transaction->purpose ?: '-' }}</p></div>
        <div class="form-group"><label>Petugas</label><p>{{ $transaction->user?->name ?? '-' }}</p></div>
        <div class="form-group"><label>Keterangan</label><p>{{ $transaction->note ?: '-' }}</p></div>
    </div>
</section>
@endsection