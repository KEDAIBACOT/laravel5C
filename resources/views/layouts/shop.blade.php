<!doctype html>
<html lang="id">
<head>
    @include('layouts.components.head')
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">
    <nav class="shop-nav navbar" data-bs-theme="dark" aria-label="Menu katalog">
        <div class="container gap-2">
            <a class="navbar-brand fw-semibold" href="{{ route('catalog.index') }}">PRELOVED MARKET</a>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <button type="button" class="btn btn-sm text-white" id="theme-toggle" aria-label="Ganti tema terang atau gelap"><i class="bi bi-circle-half"></i></button>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-light">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container py-4 flex-grow-1">
        @include('layouts.components.alerts')
        @yield('content')
    </main>
    <footer class="container py-3 border-top text-body-secondary">PRELOVED MARKET · Muhammad Ridho Jan Muhani · 2410010567</footer>
    @include('layouts.components.scripts')
</body>
</html>
