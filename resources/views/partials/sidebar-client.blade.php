{{-- Sidebar otomatis memakai route permanen client.* jika sudah terdaftar, dan fallback ke preview.* jika belum. --}}
@php
    $menus = config('sipib.client_menus', []);
    $dashboardHref = \Illuminate\Support\Facades\Route::has('client.dashboard')
        ? route('client.dashboard')
        : route('preview.client');
@endphp

<aside class="sidebar" id="sidebar" aria-label="Navigasi Admin Client">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-square">SI</span>
        <span><strong>SIP-IB</strong><small>Inventaris Multi-Client</small></span>
    </a>

    <div class="sidebar-role">AREA CLIENT</div>

    <nav class="sidebar-nav" aria-label="Menu client">
        <a class="nav-link {{ request()->routeIs('client.dashboard', 'preview.client') ? 'is-active' : '' }}"
           href="{{ $dashboardHref }}">
            <span class="nav-initial">DB</span> Dashboard
        </a>

        @foreach ($menus as $section)
            <div class="nav-section">{{ $section['heading'] }}</div>

            @foreach ($section['items'] as $item)
                @php
                    $targetRoute = $item['route'] ?? null;
                    $hasPermanent = $targetRoute && \Illuminate\Support\Facades\Route::has($targetRoute);
                    $href = $hasPermanent
                        ? route($targetRoute)
                        : route('preview.client.module', ['key' => $item['key']]);
                    $isActive = $hasPermanent
                        ? request()->routeIs($item['active_pattern'] ?? $targetRoute)
                        : request()->route('key') === $item['key'];
                @endphp
                <a class="nav-link {{ $isActive ? 'is-active' : '' }}" href="{{ $href }}">
                    <span class="nav-initial">{{ $item['initial'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="sidebar-bottom">SIP-IB · Multi-Tenant</div>
</aside>
