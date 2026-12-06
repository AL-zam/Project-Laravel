@php
    $defaultMenus = [
        [
            'heading' => 'MASTER DATA',
            'items' => [
                ['key' => 'barang', 'initial' => 'BR', 'label' => 'Data Barang'],
                ['key' => 'kategori', 'initial' => 'KT', 'label' => 'Data Kategori'],
                ['key' => 'satuan', 'initial' => 'ST', 'label' => 'Data Satuan'],
                ['key' => 'merek', 'initial' => 'MR', 'label' => 'Data Merek'],
            ],
        ],
        [
            'heading' => 'INVENTORY',
            'items' => [
                ['key' => 'gudang', 'initial' => 'GD', 'label' => 'Gudang'],
                ['key' => 'barang-masuk', 'initial' => 'BM', 'label' => 'Barang Masuk'],
                ['key' => 'barang-keluar', 'initial' => 'BK', 'label' => 'Barang Keluar'],
            ],
        ],
    ];

    $menus = config('sipib.client_menus');

    if (empty($menus)) {
        $menus = $defaultMenus;
    }
@endphp

<aside class="sidebar" id="sidebar" aria-label="Navigasi Admin Client">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-square">SI</span>
        <span><strong>SIP-IB</strong><small>Inventaris Multi-Client</small></span>
    </a>

    <div class="sidebar-role">AREA CLIENT</div>

    <nav class="sidebar-nav" aria-label="Menu client">
        <a class="nav-link {{ request()->routeIs('preview.client') ? 'is-active' : '' }}"
           href="{{ route('preview.client') }}">
            <span class="nav-initial">DB</span> Dashboard
        </a>

        @foreach ($menus as $section)
            <div class="nav-section">{{ $section['heading'] }}</div>

            @foreach ($section['items'] as $item)
                <a class="nav-link {{ request()->route('key') === $item['key'] ? 'is-active' : '' }}"
                   href="{{ route('preview.client.module', ['key' => $item['key']]) }}">
                    <span class="nav-initial">{{ $item['initial'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="sidebar-bottom">Preview lokal · Data belum terhubung</div>
</aside>