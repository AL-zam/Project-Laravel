
@extends('layouts.client')

@section('title', 'Input Hasil Opname - '.$opname->code)

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Input Hasil Opname</h1>
        <p>{{ $opname->code }} · {{ $opname->warehouse?->name }} · {{ $opname->opname_date?->format('d/m/Y') }}</p>
    </div>
    <a href="{{ route('client.inventory.opnames.show', $opname) }}" class="button button-secondary">Kembali ke Detail</a>
</div>

<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Perhitungan Fisik Barang</h2>
            <p>Kosongkan kolom fisik jika barang belum diperiksa. Selisih dihitung otomatis (Fisik - Sistem).</p>
        </div>
        <span class="tag">{{ $opname->details->count() }} Barang</span>
    </div>

    <form method="POST" action="{{ route('client.inventory.opnames.details.update', $opname) }}" data-opname-form>
        @csrf
        @method('PUT')

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Stok Sistem</th>
                        <th>Stok Fisik</th>
                        <th>Selisih</th>
                        <th>Status Barang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($opname->details as $detail)
                        <tr data-opname-row data-system-qty="{{ (float) $detail->system_quantity }}">
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $detail->item?->code }}</code></td>
                            <td>{{ $detail->item?->name }}</td>
                            <td>{{ number_format((float) $detail->system_quantity, 2, ',', '.') }} {{ $detail->item?->unit?->symbol ?? '' }}</td>
                            <td>
                                <input
                                    type="number"
                                    name="physical_quantities[{{ $detail->id }}]"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    value="{{ old('physical_quantities.'.$detail->id, $detail->physical_quantity !== null ? (float) $detail->physical_quantity : '') }}"
                                    placeholder="Belum dicek"
                                    data-physical-input
                                >
                            </td>
                            <td data-diff-cell>
                                @if ($detail->physical_quantity === null)
                                    -
                                @else
                                    {{ (float) $detail->difference_quantity > 0 ? '+' : '' }}{{ number_format((float) $detail->difference_quantity, 2, ',', '.') }}
                                @endif
                            </td>
                            <td data-status-cell><span class="tag">{{ $detail->status_barang }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <a href="{{ route('client.inventory.opnames.show', $opname) }}" class="button button-secondary">Batal</a>
            <button type="submit" class="button button-primary">Simpan Hasil Opname</button>
        </div>
    </form>
</section>
@endsection