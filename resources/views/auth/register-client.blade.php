
@extends('layouts.guest')

@section('title', 'Registrasi Client')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <div class="brand-square">SI</div>
        <h1>SIP-IB</h1>
        <p>Sistem Informasi Persediaan dan Inventaris Barang</p>
    </div>

    <div class="auth-heading">
        <h2>Registrasi Client</h2>
        <p>Lengkapi informasi untuk membuat akun Client.</p>
    </div>

    @if ($errors->any())
        <div class="notice auth-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST">
        @csrf

        <div class="form-group">
            <label for="company_name">Nama Perusahaan</label>
            <input
                class="form-control"
                type="text"
                id="company_name"
                name="company_name"
                value="{{ old('company_name') }}"
                placeholder="Masukkan nama perusahaan"
                required
            >
        </div>

        <div class="form-group">
            <label for="name">Nama Penanggung Jawab</label>
            <input
                class="form-control"
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                class="form-control"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email aktif"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                class="form-control"
                type="password"
                id="password"
                name="password"
                placeholder="Buat password"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                class="form-control"
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="button button-primary auth-submit">
            Daftar
        </button>
    </form>

    <p class="auth-switch">
        Sudah punya akun?
        <a href="{{ url('/login') }}">Masuk</a>
    </p>
</div>
@endsection
