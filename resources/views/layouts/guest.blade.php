<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIP-IB') | {{ config('app.name', 'SIP-IB') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('public.home') }}" class="mb-6 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">
                SI
            </span>
            <span class="flex flex-col">
                <strong class="text-base font-bold tracking-tight text-slate-900">SIP-IB</strong>
                <small class="text-xs text-slate-500">Inventaris Barang Multi-Tenant</small>
            </span>
        </a>

        <main class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <x-flash-message />
            @yield('content')
        </main>

        <footer class="mt-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} SIP-IB &middot; Sistem Informasi Pengelolaan Inventaris Barang
        </footer>
    </div>
</body>
</html>
