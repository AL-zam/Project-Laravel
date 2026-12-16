
@extends('layouts.client')

@section('title', 'Detail Transfer Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Transfer Barang</h1>
        <p>Kode referensi bersama <code>{{ $referenceCode }}</code></p>
    </div>
    <a href="{{ route('client.inventory.transfers.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-flash-message />

@php
    $primary = $outTransaction ?? $inTransaction;
@endphp

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Ringkasan Pemindahan</h2>
            <p>Perubahan dua gudang tercatat dalam satu transaksi database yang atomik.</p>
        </div>
        <span class="tag">Transfer Antar-Gudang</span>
    </div>

    <div class="form-grid">
        <div class="form-group"><label>Kode Referensi</label><p><code>{{ $referenceCode }}</code></p></div>
        <div class="form-group"><label>Tanggal</label><p>{{ $primary?->occurred_at?->format('d/m/Y H:i') }}</p></div>
        <div class="form-group"><label>Barang</label><p>{{ $primary?->item?->code }} — {{ $primary?->item?->name }}</p></div>
        <div class="form-group"><label>Jumlah Dipindahkan</label><p>{{ number_format((float) ($primary?->quantity ?? 0), 2, ',', '.') }} {{ $primary?->item?->unit?->symbol ?? '' }}</p></div>
        <div class="form-group"><label>Gudang Asal</label><p>{{ $outTransaction?->warehouse?->name ?? '-' }} (Saldo akhir: {{ number_format((float) ($outTransaction?->balance_after ?? 0), 2, ',', '.') }})</p></div>
        <div class="form-group"><label>Gudang Tujuan</label><p>{{ $inTransaction?->warehouse?->name ?? '-' }} (Saldo akhir: {{ number_format((float) ($inTransaction?->balance_after ?? 0), 2, ',', '.') }})</p></div>
        <div class="form-group"><label>Keperluan</label><p>{{ $primary?->purpose ?: '-' }}</p></div>
        <div class="form-group"><label>Petugas</label><p>{{ $primary?->user?->name ?? '-' }}</p></div>
        <div class="form-group"><label>Keterangan</label><p>{{ $primary?->note ?: '-' }}</p></div>
    </div>
</section>
@endsection