
@extends('layouts.client')

@section('title', 'Tambah Transfer Barang')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Tambah Transfer Barang</h1>
        <p>Catat pemindahan barang antar-gudang milik client yang sama.</p>
    </div>
    <a href="{{ route('client.inventory.transfers.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Transfer</h2>
            <p>Gudang asal dan tujuan harus berbeda serta berstatus aktif.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('client.inventory.transfers.store') }}">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

        <div class="form-grid">
            <div class="form-group">
                <label for="occurred_at">Tanggal Transfer</label>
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
                <label for="from_warehouse_id">Gudang Asal</label>
                <select id="from_warehouse_id" name="from_warehouse_id" class="form-control" required>
                    <option value="">Pilih gudang asal</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected((int) old('from_warehouse_id') === $warehouse->id)>
                            {{ $warehouse->code }} — {{ $warehouse->name }}
                        </option>
                    @endforeach
                </select>
                @error('from_warehouse_id') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="to_warehouse_id">Gudang Tujuan</label>
                <select id="to_warehouse_id" name="to_warehouse_id" class="form-control" required>
                    <option value="">Pilih gudang tujuan</option>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected((int) old('to_warehouse_id') === $warehouse->id)>
                            {{ $warehouse->code }} — {{ $warehouse->name }}
                        </option>
                    @endforeach
                </select>
                @error('to_warehouse_id') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Transfer</label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    min="0.01"
                    step="0.01"
                    value="{{ old('quantity') }}"
                    placeholder="Contoh: 20"
                    required
                >
                @error('quantity') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="purpose">Keperluan Transfer</label>
                <input
                    type="text"
                    id="purpose"
                    name="purpose"
                    class="form-control"
                    value="{{ old('purpose') }}"
                    placeholder="Contoh: Pemerataan stok cabang"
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
            <a href="{{ route('client.inventory.transfers.index') }}" class="button button-secondary">Batal</a>
            <button type="submit" class="button button-primary">Simpan Transfer</button>
        </div>
    </form>
</section>
@endsection