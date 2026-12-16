@extends('layouts.platform')

@section('title', 'Daftar Client')

@section('content')
@php
    $filters = $filters ?? ['search' => '', 'status' => ''];
@endphp

<div class="page-header">
    <div>
        <span class="eyebrow">ADMINISTRASI PLATFORM</span>
        <h1>Daftar &amp; Status Client</h1>
        <p>Pantau informasi dan status client yang terdaftar pada platform.</p>
    </div>
</div>

<x-flash-message />
<x-form-errors />

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Data Client</h2>
            <p>Daftar seluruh client pada platform.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('platform.clients.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            class="form-control"
            value="{{ $filters['search'] }}"
            placeholder="Cari nama atau kode client..."
        >
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected($filters['status'] === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected($filters['status'] === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="button button-primary">Cari</button>
        @if ($filters['search'] !== '' || $filters['status'] !== '')
            <a href="{{ route('platform.clients.index') }}" class="button button-secondary">Reset</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Client</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clients ?? [] as $client)
                    @php
                        $isAktif = $client->status === 'Aktif';
                        $modalId = 'confirm-client-status-'.$client->id;
                    @endphp
                    <tr>
                        <td><code>{{ $client->code }}</code></td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->contact }}</td>
                        <td><x-status-badge :status="$client->status" /></td>
                        <td>
                            <a href="{{ route('platform.clients.show', $client) }}" class="button button-secondary">
                                Detail
                            </a>
                            <button
                                type="button"
                                class="button {{ $isAktif ? 'button-danger' : 'button-primary' }}"
                                onclick="document.getElementById('{{ $modalId }}').showModal()"
                            >
                                {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>

                            <x-confirm-modal
                                :id="$modalId"
                                :title="$isAktif ? 'Nonaktifkan Client?' : 'Aktifkan Client?'"
                                :message="$isAktif
                                    ? 'Client '.$client->name.' tidak dapat mengakses aplikasi sampai diaktifkan kembali.'
                                    : 'Client '.$client->name.' akan kembali dapat mengakses aplikasi.'"
                                :action="route('platform.clients.status', $client)"
                                method="PATCH"
                                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state
                                title="Belum ada data client"
                                description="Tidak ada client yang cocok dengan pencarian atau filter yang dipilih."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($clients))
        <x-pagination :paginator="$clients" />
    @endif
</div>
@endsection
