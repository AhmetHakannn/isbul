<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('ilanlar.index') }}">
            <i class="bi bi-briefcase-fill"></i> İşBul
        </a>
        <div class="ms-auto">
            @yield('nav-actions')
        </div>
    </div>
</nav>