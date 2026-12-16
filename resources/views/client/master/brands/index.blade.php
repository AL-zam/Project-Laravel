@extends('layouts.client')

@section('title', 'Data Merek')

@section('content')
@php
    $filters = $filters ?? ['search' => '', 'status' => ''];
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Merek</h1>
        <p>Kelola merek barang untuk mengelompokkan inventaris.</p>
    </div>

    <a href="{{ route('client.master.brands.create') }}" class="button button-primary">
        + Tambah Merek
    </a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Merek</h2>
            <p>Daftar merek barang milik client aktif.</p>
        </div>
        @if (isset($brands))
            <span class="tag">{{ $brands->total() }} Merek</span>
        @endif
    </div>

    <form method="GET" action="{{ route('client.master.brands.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari nama merek..."
        >
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Cari</button>
        @if ($filters['search'] !== '' || $filters['status'] !== '')
            <a href="{{ route('client.master.brands.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Merek</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($brands ?? [] as $brand)
                    @php
                        $isAktif = $brand->status === 'Aktif';
                        $modalId = 'confirm-brand-status-'.$brand->id;
                    @endphp
                    <tr>
                        <td>{{ ($brands->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $brand->name }}</td>
                        <td>{{ $brand->description ?: '-' }}</td>
                        <td><x-status-badge :status="$brand->status" /></td>
                        <td>
                            <a href="{{ route('client.master.brands.edit', $brand) }}" class="text-link">Edit</a>
                            <button
                                type="button"
                                class="text-link"
                                onclick="document.getElementById('{{ $modalId }}').showModal()"
                            >
                                {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>

                            <x-confirm-modal
                                :id="$modalId"
                                :title="$isAktif ? 'Nonaktifkan Merek?' : 'Aktifkan Merek?'"
                                :message="$isAktif
                                    ? 'Merek '.$brand->name.' tidak akan dapat dipilih pada barang baru.'
                                    : 'Merek '.$brand->name.' akan diaktifkan kembali.'"
                                :action="route('client.master.brands.status', $brand)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state
                                title="Belum ada merek"
                                description="Tambahkan merek barang pertama untuk melengkapi data master."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($brands))
        <x-pagination :paginator="$brands" />
    @endif
</section>
@endsection
