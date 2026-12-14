@extends('layouts.guest')

@section('title', '403 Akses Ditolak')

@section('content')
    <div class="text-center">
        <p class="text-sm font-bold uppercase tracking-wider text-rose-600">Error 403</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Akses Ditolak</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ $exception?->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan tindakan ini.' }}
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
