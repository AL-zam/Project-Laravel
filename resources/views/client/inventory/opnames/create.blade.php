
@extends('layouts.client')

@section('title', 'Buat Stock Opname')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Buat Stock Opname</h1>
        <p>Buat draf pemeriksaan fisik untuk satu gudang aktif.</p>
    </div>
    <a href="{{ route('client.inventory.opnames.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Draf Opname</h2>
            <p>Sistem akan menyalin saldo sistem terkini untuk seluruh barang aktif pada gudang terpilih.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('client.inventory.opnames.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="opname_date">Tanggal Opname</label>
                <input
                    type="date"
                    id="opname_date"
                    name="opname_date"
                    class="form-control"
                    value="{{ old('opname_date', now()->toDateString()) }}"
                    required
                >
                @error('opname_date') <small class="field-error">{{ $message }}</small> @enderror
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
                <label for="note">Catatan Opname</label>
                <input
                    type="text"
                    id="note"
                    name="note"
                    class="form-control"
                    value="{{ old('note') }}"
                    placeholder="Contoh: Opname bulanan Desember 2026"
                >
                @error('note') <small class="field-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('client.inventory.opnames.index') }}" class="button button-secondary">Batal</a>
            <button type="submit" class="button button-primary">Buat Draf Opname</button>
        </div>
    </form>
</section>
@endsection