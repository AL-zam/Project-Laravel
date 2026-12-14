@extends('layouts.guest')

@section('title', '404 Halaman Tidak Ditemukan')

@section('content')
    <div class="text-center">
        <p class="text-sm font-bold uppercase tracking-wider text-amber-600">Error 404</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm text-slate-600">
            Data atau halaman yang Anda cari tidak tersedia, telah dipindahkan, atau tidak termasuk dalam client Anda.
        </p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url()->previous() }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Kembali
            </a>
            <a href="{{ route('public.home') }}"
               class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Ke Beranda
            </a>
        </div>
    </div>
@endsection
