
@extends('layouts.client')

@section('title', 'Detail Barang Keluar')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Barang Keluar</h1>
        <p>Referensi transaksi <code>{{ $transaction->reference_code }}</code></p>
    </div>
    <a href="{{ route('client.inventory.stock-out.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Riwayat transaksi bersifat permanen dan tidak dapat diubah.</p>
        </div>
        <span class="tag">Barang Keluar</span>
    </div>

    <div class="form-grid">
        <div class="form-group"><label>Kode Referensi</label><p><code>{{ $transaction->reference_code }}</code></p></div>
        <div class="form-group"><label>Tanggal Transaksi</label><p>{{ $transaction->occurred_at?->format('d/m/Y H:i') }}</p></div>
        <div class="form-group"><label>Barang</label><p>{{ $transaction->item?->code }} — {{ $transaction->item?->name }}</p></div>
        <div class="form-group"><label>Gudang Asal</label><p>{{ $transaction->warehouse?->code }} — {{ $transaction->warehouse?->name }}</p></div>
        <div class="form-group"><label>Jumlah Keluar</label><p>-{{ number_format((float) $transaction->quantity, 2, ',', '.') }} {{ $transaction->item?->unit?->symbol ?? '' }}</p></div>
        <div class="form-group"><label>Saldo Setelah Transaksi</label><p>{{ number_format((float) $transaction->balance_after, 2, ',', '.') }} {{ $transaction->item?->unit?->symbol ?? '' }}</p></div>
        <div class="form-group"><label>Tujuan / Penerima</label><p>{{ $transaction->destination ?: '-' }}</p></div>
        <div class="form-group"><label>Keperluan</label><p>{{ $transaction->purpose ?: '-' }}</p></div>
        <div class="form-group"><label>Petugas</label><p>{{ $transaction->user?->name ?? '-' }}</p></div>
        <div class="form-group"><label>Keterangan</label><p>{{ $transaction->note ?: '-' }}</p></div>
    </div>
</section>
@endsection
