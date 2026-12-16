@extends('layouts.platform')

@section('title', 'Detail Client')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">ADMINISTRASI PLATFORM</span>
        <h1>Detail Client</h1>
        <p>Informasi lengkap client yang terdaftar pada platform.</p>
    </div>

    <a href="{{ route('platform.clients.index') }}" class="button button-secondary">
        Kembali
    </a>
</div>

<x-flash-message />

@if (isset($client))
    @php
        $isAktif = $client->status === 'Aktif';
        $modalId = 'confirm-detail-client-status-'.$client->id;
    @endphp

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2>{{ $client->name }}</h2>
                <p>Kode: <code>{{ $client->code }}</code></p>
            </div>
            <div>
                <x-status-badge :status="$client->status" />
            </div>
        </div>

        <dl class="detail-list">
            <div>
                <dt>Kontak</dt>
                <dd>{{ $client->contact }}</dd>
            </div>
            <div>
                <dt>Alamat</dt>
                <dd>{{ $client->address !== '' ? $client->address : '-' }}</dd>
            </div>
            <div>
                <dt>Terdaftar Pada</dt>
                <dd>{{ $client->created_at }}</dd>
            </div>
        </dl>

        <div class="mt-4">
            <button
                type="button"
                class="button {{ $isAktif ? 'button-danger' : 'button-primary' }}"
                onclick="document.getElementById('{{ $modalId }}').showModal()"
            >
                {{ $isAktif ? 'Nonaktifkan Client' : 'Aktifkan Client' }}
            </button>

            <x-confirm-modal
                :id="$modalId"
                :title="$isAktif ? 'Nonaktifkan Client?' : 'Aktifkan Client?'"
                :message="$isAktif
                    ? 'Akun client '.$client->name.' tidak dapat melakukan operasi inventaris sampai diaktifkan kembali.'
                    : 'Akun client '.$client->name.' akan kembali dapat menggunakan sistem.'"
                :action="route('platform.clients.status', $client)"
                method="PATCH"
                :confirm-text="$isAktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'"
            />
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2>Akun Pengguna Client</h2>
                <p>Daftar akun yang terikat pada client ini.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($client->users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td><x-status-badge :status="$user->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state
                                    title="Belum ada akun"
                                    description="Belum ada pengguna terdaftar pada client ini."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="panel">
        <x-empty-state
            title="Data client belum tersedia"
            description="Pilih client dari daftar untuk melihat informasinya."
        />
    </div>
@endif
@endsection
