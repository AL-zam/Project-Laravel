
@extends('layouts.client')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="empty-state">
        <div class="empty-state-icon">403</div>
        <h3>Akses Ditolak</h3>
        <p>Kamu tidak memiliki izin untuk mengakses halaman ini.</p>

        <a href="{{ url('/') }}" class="button button-primary">
            Kembali ke Beranda
        </a>
    </div>
@endsection
