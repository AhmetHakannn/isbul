<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'İşBul - Kariyer Platformu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body>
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

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-top mt-5 py-4">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-4 text-center text-md-start">
                    <a href="{{ route('ilanlar.index') }}" class="text-decoration-none fw-bold fs-5 text-primary">
                        <i class="bi bi-briefcase-fill me-1"></i> İşBul
                    </a>
                    <p class="text-muted small mb-0 mt-1">Modern kariyer ve iş ilanları platformu.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="d-flex justify-content-center gap-3 small">
                        <a href="{{ route('ilanlar.index') }}" class="text-muted text-decoration-none">İlanlar</a>
                        <a href="{{ route('login') }}" class="text-muted text-decoration-none">Giriş Yap</a>
                        <a href="{{ route('register') }}" class="text-muted text-decoration-none">Kayıt Ol</a>
                    </div>
                </div>
                <div class="col-md-4 text-center text-md-end text-muted small">
                    &copy; {{ date('Y') }} İşBul. Tüm hakları saklıdır.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>