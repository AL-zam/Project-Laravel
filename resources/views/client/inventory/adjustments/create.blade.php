
@extends('layouts.client')

@section('title', 'Buat Penyesuaian Stok')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Buat Penyesuaian Stok</h1>
        <p>Catat jumlah stok aktual hasil verifikasi beserta alasan penyesuaian.</p>
    </div>
    <a href="{{ route('client.inventory.adjustments.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Penyesuaian</h2>
            <p>Sistem otomatis menghitung selisih dari saldo terkini di database saat disimpan.</p>
        </div>
    </div>

    <form id="adjustment-form" method="POST" action="{{ route('client.inventory.adjustments.store') }}">
        @csrf
        <input type="hidden" name="submission_token" value="{{ $submissionToken }}">

        <div class="form-grid">
            <div class="form-group">
                <label for="occurred_at">Tanggal Penyesuaian</label>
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
                <label for="warehouse_id">Gudang</label>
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
                <label for="actual_quantity">Stok Aktual (Hasil Koreksi)</label>
                <input
                    type="number"
                    id="actual_quantity"
                    name="actual_quantity"
                    class="form-control"
                    min="0"
                    step="0.01"
                    value="{{ old('actual_quantity') }}"
                    placeholder="Contoh: 18"
                    required
                >
                @error('actual_quantity') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="reason">Alasan Penyesuaian</label>
                <input
                    type="text"
                    id="reason"
                    name="reason"
                    class="form-control"
                    value="{{ old('reason') }}"
                    placeholder="Contoh: Barang rusak / kesalahan pencatatan"
                    required
                >
                @error('reason') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="note">Keterangan Tambahan</label>
                <input
                    type="text"
                    id="note"
                    name="note"
                    class="form-control"
                    value="{{ old('note') }}"
                    placeholder="Detail pemeriksaan (opsional)"
                >
                @error('note') <small class="field-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('client.inventory.adjustments.index') }}" class="button button-secondary">Batal</a>
            <button
                type="button"
                class="button button-primary"
                onclick="const f = document.getElementById('adjustment-form'); if (f.reportValidity()) document.getElementById('confirm-adjustment-modal').showModal();"
            >
                Simpan Penyesuaian
            </button>
        </div>
    </form>
</section>

<dialog id="confirm-adjustment-modal" class="confirm-modal">
    <div class="confirm-modal-content">
        <h3>Konfirmasi Penyesuaian Stok?</h3>
        <p>Saldo stok akan langsung disesuaikan sesuai jumlah aktual dan tercatat permanen sebagai transaksi ADJUSTMENT baru.</p>
        <div class="confirm-modal-actions">
            <form method="dialog">
                <button type="submit" class="button button-secondary">Batal</button>
            </form>
            <button
                type="button"
                class="button button-primary"
                onclick="document.getElementById('confirm-adjustment-modal').close(); document.getElementById('adjustment-form').submit();"
            >
                Ya, Simpan Penyesuaian
            </button>
        </div>
    </div>
</dialog>
@endsection