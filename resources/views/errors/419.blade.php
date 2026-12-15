
@extends('layouts.client')

@section('title', 'Sesi Berakhir')

@section('content')
    <div class="empty-state">
        <div class="empty-state-icon">419</div>
        <h3>Sesi Telah Berakhir</h3>
        <p>Sesi kamu sudah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.</p>

        <a href="{{ url('/') }}" class="button button-primary">
            Kembali ke Beranda
        </a>
    </div>
@endsection
