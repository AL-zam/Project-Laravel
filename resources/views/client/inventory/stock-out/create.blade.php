
@extends('layouts.client')

@section('title', 'Tambah Barang Keluar')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Tambah Barang Keluar</h1>
        <p>Catat transaksi barang yang keluar dari gudang asal.</p>
    </div>
    <a href="{{ route('client.inventory.stock-out.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Jumlah keluar tidak boleh melebihi saldo yang tersedia pada gudang asal.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('client.inventory.stock-out.store') }}">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

        <div class="form-grid">
            <div class="form-group">
                <label for="occurred_at">Tanggal Keluar</label>
                <input
                    type="date"
                    id="occurred_at"
                    name="occurred_at"
                    class="form-control"
                    value="{{ old('occurred_at', now()->toDateString()) }}"
                    required
                >
                @error('occurred_at') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="item_id">Nama Barang</label>
                <select id="item_id" name="item_id" class="form-control" required>
                    <option value="">Pilih barang aktif</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected((int) old('item_id') === $item->id)>
                            {{ $item->code }} — {{ $item->name }} ({{ $item->unit?->symbol ?? $item->unit?->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('item_id') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="warehouse_id">Gudang Asal</label>
                <select id="warehouse_id" name="warehouse_id" class="form-control" required>
                    <option value="">Pilih gudang aktif</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id') === $warehouse->id)>
                            {{ $warehouse->code }} — {{ $warehouse->name }}
                        </option>
                    @endforeach
                </select>
                @error('warehouse_id') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Keluar</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    min="0.01"
                    step="0.01"
                    value="{{ old('quantity') }}"
                    placeholder="Contoh: 5"
                    required
                >
                @error('quantity') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="destination">Tujuan / Penerima</label>
                <input
                    type="text"
                    id="destination"
                    name="destination"
                    class="form-control"
                    value="{{ old('destination') }}"
                    placeholder="Contoh: Divisi Operasional / Budi Santoso"
                    required
                >
                @error('destination') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="purpose">Keperluan</label>
                <input
                    type="text"
                    id="purpose"
                    name="purpose"
                    class="form-control"
                    value="{{ old('purpose') }}"
                    placeholder="Contoh: Kebutuhan operasional harian"
                    required
                >
                @error('purpose') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="note">Keterangan</label>
                <input
                    type="text"
                    id="note"
                    name="note"
                    class="form-control"
                    value="{{ old('note') }}"
                    placeholder="Catatan tambahan (opsional)"
                >
                @error('note') <small class="field-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('client.inventory.stock-out.index') }}" class="button button-secondary">Batal</a>
            <button type="submit" class="button button-primary">Simpan Barang Keluar</button>
        </div>
    </form>
</section>
@endsection