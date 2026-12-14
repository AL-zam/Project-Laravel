{{-- Sidebar otomatis memakai route permanen client.* jika sudah terdaftar, dan fallback ke preview.* jika belum. --}}
@php
    $clientMenus = config('sipib.client_menus', []);
    $dashboardHref = \Illuminate\Support\Facades\Route::has('client.dashboard')
        ? route('client.dashboard')
        : (\Illuminate\Support\Facades\Route::has('preview.client') ? route('preview.client') : url('/'));
    $homeHref = \Illuminate\Support\Facades\Route::has('public.home')
        ? route('public.home')
        : url('/');
@endphp

<aside class="sidebar" id="sidebar" aria-label="Navigasi Admin Client">
    <a class="brand" href="{{ $homeHref }}">
        <span class="brand-square">SI</span>
        <span><strong>SIP-IB</strong><small>Inventaris Multi-Client</small></span>
    </a>
    <div class="sidebar-role">AREA CLIENT</div>
    <nav class="sidebar-nav" aria-label="Menu client">
        <a class="nav-link {{ request()->routeIs('client.dashboard', 'preview.client') ? 'is-active' : '' }}"
           href="{{ $dashboardHref }}">
            <span class="nav-initial">DB</span> Dashboard
        </a>
        @foreach ($clientMenus as $section)
            <div class="nav-section">{{ $section['heading'] ?? '' }}</div>
            @foreach (($section['items'] ?? []) as $item)
                @php
                    $targetRoute = $item['route'] ?? null;
                    $hasPermanentRoute = $targetRoute && \Illuminate\Support\Facades\Route::has($targetRoute);
                    $href = $hasPermanentRoute
                        ? route($targetRoute)
                        : (\Illuminate\Support\Facades\Route::has('preview.client.module')
                            ? route('preview.client.module', ['key' => $item['key']])
                            : '#');
                    $isActive = $hasPermanentRoute
                        ? request()->routeIs($item['active_pattern'] ?? $targetRoute)
                        : request()->route('key') === ($item['key'] ?? null);
                @endphp
                <a class="nav-link {{ $isActive ? 'is-active' : '' }}" href="{{ $href }}">
                    <span class="nav-initial">{{ $item['initial'] ?? '•' }}</span>
                    <span>{{ $item['label'] ?? '' }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>
    <div class="sidebar-bottom">
        {{ \Illuminate\Support\Facades\Route::has('client.dashboard') ? 'SIP-IB · Multi-Tenant' : 'Preview lokal · Data belum terhubung' }}
    </div>
</aside>
