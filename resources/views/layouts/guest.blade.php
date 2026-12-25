<!doctype html>
<html lang="id">
<head>
    @include('layouts.components.head')
</head>
<body class="bg-body-tertiary">
    <main class="container py-5" style="max-width: 30rem">
        <p class="fs-4 fw-semibold mb-1"><a href="{{ url('/') }}" class="text-decoration-none">PRELOVED MARKET</a></p>
        <h1 class="fs-5 fw-normal text-body-secondary mb-4">@yield('title')</h1>
        @yield('content')
    </main>
    @include('layouts.components.scripts')
</body>
</html>
