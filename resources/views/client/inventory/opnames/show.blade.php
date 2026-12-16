
@extends('layouts.client')

@section('title', 'Detail Stock Opname - '.$opname->code)

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">INVENTARIS</span>
        <h1>Detail Stock Opname</h1>
        <p>Kode <code>{{ $opname->code }}</code> · {{ $opname->warehouse?->name }}</p>
    </div>
    <a href="{{ route('client.inventory.opnames.index') }}" class="button button-secondary">Kembali</a>
</div>

<x-flash-message />
<x-flash-message type="error" />
<x-form-errors />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Informasi Opname</h2>
            <p>{{ $opname->note ?: 'Tidak ada catatan tambahan.' }}</p>
        </div>
        <span class="tag">{{ $statusEnum->label() }}</span>
    </div>

    <div class="form-grid">
        <div class="form-group"><label>Kode Opname</label><p><code>{{ $opname->code }}</code></p></div>
        <div class="form-group"><label>Tanggal</label><p>{{ $opname->opname_date?->format('d/m/Y') }}</p></div>
        <div class="form-group"><label>Gudang</label><p>{{ $opname->warehouse?->code }} — {{ $opname->warehouse?->name }}</p></div>
        <div class="form-group"><label>Petugas</label><p>{{ $opname->user?->name ?? '-' }}</p></div>
        <div class="form-group"><label>Status</label><p>{{ $statusEnum->label() }}</p></div>
        <div class="form-group"><label>Waktu Konfirmasi</label><p>{{ $opname->confirmed_at?->format('d/m/Y H:i') ?? '-' }}</p></div>
    </div>

    @if ($opname->status === 'draft')
        <div class="form-actions">
            <a href="{{ route('client.inventory.opnames.count', $opname) }}" class="button button-secondary">
                Input / Ubah Hasil Fisik
            </a>

            <button
                type="button"
                class="button button-quiet"
                onclick="document.getElementById('cancel-opname-modal').showModal()"
            >
                Batalkan Opname
            </button>

            <button
                type="button"
                class="button button-primary"
                onclick="document.getElementById('confirm-opname-modal').showModal()"
                @disabled($uncheckedCount > 0)
            >
                Konfirmasi &amp; Sesuaikan Stok
            </button>
        </div>

        @if ($uncheckedCount > 0)
            <p><small>Masih ada {{ $uncheckedCount }} barang berstatus Belum Dicek. Lengkapi seluruh stok fisik sebelum konfirmasi.</small></p>
        @endif

        <dialog id="confirm-opname-modal" class="confirm-modal">
            <div class="confirm-modal-content">
                <h3>Konfirmasi Stock Opname {{ $opname->code }}?</h3>
                <p>Setiap barang yang memiliki selisih akan otomatis menghasilkan transaksi ADJUSTMENT dan memperbarui saldo gudang. Aksi ini hanya dapat dilakukan satu kali.</p>
                <div class="confirm-modal-actions">
                    <form method="dialog">
                        <button type="submit" class="button button-secondary">Batal</button>
                    </form>
                    <form method="POST" action="{{ route('client.inventory.opnames.confirm', $opname) }}">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ $confirmToken }}">
                        <button type="submit" class="button button-primary">Ya, Konfirmasi Opname</button>
                    </form>
                </div>
            </div>
        </dialog>

        <x-confirm-modal
            id="cancel-opname-modal"
            title="Batalkan Stock Opname?"
            message="Opname akan ditandai Dibatalkan dan tidak akan mengubah saldo stok mana pun."
            :action="route('client.inventory.opnames.cancel', $opname)"
            method="POST"
            confirm-text="Ya, Batalkan"
        />
    @endif
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Ringkasan Hasil Pemeriksaan</h2>
            <p>Selisih dihitung dari stok fisik dikurangi stok sistem.</p>
        </div>
        <span class="tag">{{ $opname->details->count() }} Barang</span>
    </div>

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
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $detail->item?->code }}</code></td>
                        <td>{{ $detail->item?->name }}</td>
                        <td>{{ number_format((float) $detail->system_quantity, 2, ',', '.') }}</td>
                        <td>{{ $detail->physical_quantity !== null ? number_format((float) $detail->physical_quantity, 2, ',', '.') : '-' }}</td>
                        <td>
                            @if ($detail->physical_quantity === null)
                                -
                            @else
                                {{ (float) $detail->difference_quantity > 0 ? '+' : '' }}{{ number_format((float) $detail->difference_quantity, 2, ',', '.') }}
                            @endif
                        </td>
                        <td><span class="tag">{{ $detail->status_barang }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection