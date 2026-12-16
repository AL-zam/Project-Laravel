@extends('layouts.platform')
@section('title', 'Dashboard Platform')
@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">OVERVIEW PLATFORM</span>
            <h1>Dashboard Admin Platform</h1>
            <p>Kelola client yang menggunakan SIP-IB.</p>
        </div>
        <a class="button button-primary" href="{{ route('platform.clients.index') }}">Lihat Daftar Client</a>
    </div>

    <x-flash-message />

    <div class="stats-grid stats-grid-three">
        <article class="stat-card">
            <span class="stat-label">Total Client</span>
            <strong>{{ $stats['total'] ?? 0 }}</strong>
            <small>Semua client terdaftar</small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Client Aktif</span>
            <strong>{{ $stats['aktif'] ?? 0 }}</strong>
            <small>Client yang dapat memakai aplikasi</small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Client Nonaktif</span>
            <strong>{{ $stats['nonaktif'] ?? 0 }}</strong>
            <small>Akses operasional dibatasi</small>
        </article>
    </div>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Administrasi Client</h2>
                <p>Kontrol status client tanpa menghapus data historis.</p>
            </div>
            <span class="tag">FR-TEN-01 / FR-TEN-02</span>
        </div>
        <div class="two-column">
            <div class="feature-line">
                <span class="feature-symbol">01</span>
                <div>
                    <strong>Daftar Client</strong>
                    <p>Pantau nama, kode, kontak, dan status seluruh client yang terdaftar.</p>
                </div>
            </div>
            <div class="feature-line">
                <span class="feature-symbol">02</span>
                <div>
                    <strong>Aktif/Nonaktif Client</strong>
                    <p>Setiap perubahan status client dicatat otomatis pada audit log.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
