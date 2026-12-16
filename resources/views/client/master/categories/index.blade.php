@extends('layouts.client')

@section('title', 'Data Kategori')

@section('content')
@php
    $filters = $filters ?? ['search' => '', 'status' => ''];
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">MASTER DATA</span>
        <h1>Data Kategori</h1>
        <p>Kelola kategori barang dalam inventaris.</p>
    </div>

    <a href="{{ route('client.master.categories.create') }}" class="button button-primary">
        + Tambah Kategori
    </a>
</div>

<x-flash-message />

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar Kategori</h2>
            <p>Daftar kategori barang milik client aktif.</p>
        </div>
        @if (isset($categories))
            <span class="tag">{{ $categories->total() }} Kategori</span>
        @endif
    </div>

    <form method="GET" action="{{ route('client.master.categories.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari nama kategori..."
        >
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Cari</button>
        @if ($filters['search'] !== '' || $filters['status'] !== '')
            <a href="{{ route('client.master.categories.index') }}" class="button button-quiet">Reset</a>
        @endif
    </form>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories ?? [] as $category)
                    @php
                        $isAktif = $category->status === 'Aktif';
                        $modalId = 'confirm-category-status-'.$category->id;
                    @endphp
                    <tr>
                        <td>{{ ($categories->firstItem() ?? 1) + $loop->index }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?: '-' }}</td>
                        <td><x-status-badge :status="$category->status" /></td>
                        <td>
                            <a href="{{ route('client.master.categories.edit', $category) }}" class="text-link">Edit</a>
                            <button
                                type="button"
                                class="text-link"
                                onclick="document.getElementById('{{ $modalId }}').showModal()"
                            >
                                {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>

                            <x-confirm-modal
                                :id="$modalId"
                                :title="$isAktif ? 'Nonaktifkan Kategori?' : 'Aktifkan Kategori?'"
                                :message="$isAktif
                                    ? 'Kategori '.$category->name.' tidak akan dapat dipilih pada barang baru.'
                                    : 'Kategori '.$category->name.' akan diaktifkan kembali.'"
                                :action="route('client.master.categories.status', $category)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state
                                title="Belum ada kategori"
                                description="Tambahkan kategori barang pertama untuk mengelompokkan inventaris."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($categories))
        <x-pagination :paginator="$categories" />
    @endif
</section>
@endsection
