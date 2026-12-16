@extends('layouts.client')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">PENGATURAN</span>
        <h1>Pengaturan Akun</h1>
        <p>Kelola informasi profil dan kata sandi akun Admin Client Anda.</p>
    </div>
</div>

<x-flash-message />
<x-form-errors />

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Informasi Profil</h2>
            <p>Client aktif: <strong>{{ $user->client?->name ?? '-' }}</strong> (<code>{{ $user->client?->code ?? '-' }}</code>)</p>
        </div>
    </div>

    <form method="POST" action="{{ route('client.account.update') }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input
                    class="form-control"
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name ?? '') }}"
                    placeholder="Masukkan nama pengguna"
                    required
                >
                @error('name')<small class="form-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    class="form-control"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email ?? '') }}"
                    placeholder="Masukkan alamat email"
                    required
                >
                @error('email')<small class="form-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="current_password">Kata Sandi Saat Ini (isi jika ingin ganti sandi)</label>
                <input
                    class="form-control"
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                >
                @error('current_password')<small class="form-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi Baru (opsional)</label>
                <input
                    class="form-control"
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                >
                @error('password')<small class="form-error">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                <input
                    class="form-control"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="button button-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
