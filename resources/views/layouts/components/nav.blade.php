<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup menu"><i class="bi bi-list"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <button type="button" class="nav-link" id="theme-toggle" aria-label="Ganti tema terang atau gelap"><i class="bi bi-circle-half"></i></button>
            </li>
            <li class="nav-item dropdown">
                <button type="button" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">{{ auth()->user()->name }}</button>
                <div class="dropdown-menu dropdown-menu-end">
                    <span class="dropdown-item-text text-body-secondary">{{ Format::label(auth()->user()->role) }}</span>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Keluar</button></form>
                </div>
            </li>
        </ul>
    </div>
</nav>
