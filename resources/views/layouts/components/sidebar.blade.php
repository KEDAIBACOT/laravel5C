@php
    $menu = [
        ['dashboard', 'dashboard', 'speedometer2', 'Dashboard'],
        ['products.index', 'products.*', 'box-seam', 'Barang'],
        ['categories.index', 'categories.*', 'tags', 'Kategori'],
        ['offers.index', 'offers.*', 'chat-square-quote', 'Tawaran'],
        ['transactions.index', 'transactions.*', 'receipt', 'Transaksi'],
        ['reviews.index', 'reviews.*', 'star', 'Ulasan'],
    ];
@endphp
<aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text fw-semibold">PRELOVED MARKET</span></a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column">
                @foreach ($menu as [$route, $pattern, $icon, $label])
                    <li class="nav-item">
                        <a href="{{ route($route) }}" @class(['nav-link', 'active' => request()->routeIs($pattern)])>
                            <i class="nav-icon bi bi-{{ $icon }}" aria-hidden="true"></i>
                            <p>{{ $label }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
