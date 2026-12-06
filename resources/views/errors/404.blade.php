
@extends('layouts.client')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="empty-state">
        <div class="empty-state-icon">404</div>
        <h3>Halaman Tidak Ditemukan</h3>
        <p>Halaman yang kamu cari tidak tersedia atau sudah dipindahkan.</p>

        <a href="{{ url('/') }}" class="button button-primary">
            Kembali ke Beranda
        </a>
    </div>
@endsection
