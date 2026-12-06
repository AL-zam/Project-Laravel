
@extends('layouts.client')

@section('title', 'Kesalahan Server')

@section('content')
    <div class="empty-state">
        <div class="empty-state-icon">500</div>
        <h3>Terjadi Kesalahan Server</h3>
        <p>Server mengalami masalah saat memproses permintaan. Silakan coba lagi.</p>

        <a href="{{ url('/') }}" class="button button-primary">
            Kembali ke Beranda
        </a>
    </div>
@endsection
