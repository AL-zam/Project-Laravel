
@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <div class="brand-square">SI</div>
        <h1>SIP-IB</h1>
        <p>Sistem Informasi Persediaan dan Inventaris Barang</p>
    </div>

    <div class="auth-heading">
        <h2>Selamat Datang</h2>
        <p>Silakan masuk ke akun Anda.</p>
    </div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice auth-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
                class="form-control"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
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
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="button button-primary auth-submit">
            Masuk
        </button>
    </form>

    <p class="auth-switch">
        Belum punya akun?
        <a href="{{ url('/register-client') }}">Daftar sebagai Client</a>
    </p>
</div>
@endsection
