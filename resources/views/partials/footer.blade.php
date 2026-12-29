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