@extends('layouts.guest')

@section('title', '419 Sesi Kedaluwarsa')

@section('content')
    <div class="text-center">
        <p class="text-sm font-bold uppercase tracking-wider text-amber-600">Error 419</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Sesi Halaman Kedaluwarsa</h1>
        <p class="mt-2 text-sm text-slate-600">
            Token keamanan formulir telah kedaluwarsa karena halaman terlalu lama terbuka. Silakan muat ulang halaman lalu coba kembali.
        </p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url()->previous() }}"
               class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Muat Ulang Halaman
            </a>
        </div>
    </div>
@endsection
