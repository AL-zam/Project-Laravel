@extends('layouts.guest')

@section('title', '500 Terjadi Kesalahan Server')

@section('content')
    <div class="text-center">
        <p class="text-sm font-bold uppercase tracking-wider text-rose-600">Error 500</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Terjadi Kesalahan pada Server</h1>
        <p class="mt-2 text-sm text-slate-600">
            Maaf, sistem mengalami kendala saat memproses permintaan Anda. Silakan coba beberapa saat lagi atau hubungi administrator.
        </p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('public.home') }}"
               class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Ke Beranda
            </a>
        </div>
    </div>
@endsection
