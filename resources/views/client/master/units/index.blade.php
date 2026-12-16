@extends('layouts.client')

@section('title', 'Data Satuan')

@section('content')
@php
    $filters = $filters ?? ['search' => '', 'status' => ''];
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Satuan</h1>
        <p>Kelola satuan barang seperti pcs, unit, box, atau liter.</p>
    </div>

    <a href="{{ route('client.master.units.create') }}" class="button button-primary">
        + Tambah Satuan
    </a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Satuan</h2>
            <p>Daftar satuan barang milik client aktif.</p>
        </div>
        @if (isset($units))
            <span class="tag">{{ $units->total() }} Satuan</span>
        @endif
    </div>

    <form method="GET" action="{{ route('client.master.units.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari nama atau simbol satuan..."
        >
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Cari</button>
        @if ($filters['search'] !== '' || $filters['status'] !== '')
            <a href="{{ route('client.master.units.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Satuan</th>
                    <th>Simbol</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($units ?? [] as $unit)
                    @php
                        $isAktif = $unit->status === 'Aktif';
                        $modalId = 'confirm-unit-status-'.$unit->id;
                    @endphp
                    <tr>
                        <td>{{ ($units->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $unit->name }}</td>
                        <td><code>{{ $unit->symbol }}</code></td>
                        <td><x-status-badge :status="$unit->status" /></td>
                        <td>
                            <a href="{{ route('client.master.units.edit', $unit) }}" class="text-link">Edit</a>
                            <button
                                type="button"
                                class="text-link"
                                onclick="document.getElementById('{{ $modalId }}').showModal()"
                            >
                                {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>

                            <x-confirm-modal
                                :id="$modalId"
                                :title="$isAktif ? 'Nonaktifkan Satuan?' : 'Aktifkan Satuan?'"
                                :message="$isAktif
                                    ? 'Satuan '.$unit->name.' tidak akan dapat dipilih pada barang baru.'
                                    : 'Satuan '.$unit->name.' akan diaktifkan kembali.'"
                                :action="route('client.master.units.status', $unit)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state
                                title="Belum ada satuan"
                                description="Tambahkan satuan barang terlebih dahulu sebelum membuat data barang."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($units))
        <x-pagination :paginator="$units" />
    @endif
</section>
@endsection
