@php
    $user = auth()->user();
    // [route, pola aktif, ikon, label, peran yang boleh (kosong = semua), jumlah baru]
    $menu = [
        ['dashboard', 'dashboard', 'speedometer2', 'Dashboard'],
        ['catalog.index', 'catalog.*', 'shop', 'Katalog'],
        ['products.index', 'products.*', 'box-seam', $user->isOwner() ? 'Barang saya' : 'Barang', ['admin', 'owner']],
        ['categories.index', 'categories.*', 'tags', 'Kategori', ['admin']],
        ['wishlist.index', 'wishlist.*', 'heart', 'Wishlist', ['customer']],
        ['offers.index', 'offers.*', 'chat-square-quote', 'Tawaran'],
        ['transactions.index', 'transactions.*', 'receipt', 'Transaksi'],
        ['messages.index', 'messages.*', 'chat-dots', 'Pesan', ['owner', 'customer'], $user->unreadMessageCount()],
        ['reviews.index', 'reviews.*', 'star', 'Ulasan'],
        ['payouts.index', 'payouts.*', 'wallet2', $user->isAdmin() ? 'Pencairan dana' : 'Saldo', ['admin', 'owner'], $user->isAdmin() ? \App\Models\Payout::where('status', 'requested')->count() : 0],
        ['reports.index', 'reports.*', 'file-earmark-pdf', 'Laporan', ['admin', 'owner']],
        ['product-reports.index', 'product-reports.*', 'flag', 'Moderasi', ['admin'], $user->isAdmin() ? \App\Models\ProductReport::where('status', 'open')->count() : 0],
        ['users.index', 'users.*', 'people', 'Pengguna', ['admin']],
    ];
@endphp
<aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link"><span class="brand-text fw-semibold">PRELOVED MARKET</span></a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column">
                @foreach ($menu as $item)
                    @continue(isset($item[4]) && ! in_array($user->role, $item[4]))
                    @php([$route, $pattern, $icon, $label] = $item)
                    <li class="nav-item">
                        <a href="{{ route($route) }}" @class(['nav-link', 'active' => request()->routeIs($pattern)])>
                            <i class="nav-icon bi bi-{{ $icon }}" aria-hidden="true"></i>
                            <p>{{ $label }} @if ($item[5] ?? 0)<span class="badge text-bg-warning ms-1">{{ $item[5] }}<span class="visually-hidden"> baru</span></span>@endif</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
