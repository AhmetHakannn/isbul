@extends('layout')

@section('title', 'Giriş Yap - İşBul')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex p-3 mb-2 fs-3">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Giriş Yap</h3>
                    <p class="text-muted small">Hesabınıza erişmek için bilgilerinizi girin.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-medium">E-posta Adresi</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="ornek@mail.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Şifre</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Beni Hatırla</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Giriş Yap</button>
                </form>

                <div class="text-center mt-4 small text-muted">
                    Hesabınız yok mu?
                    <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Hemen Kayıt Ol</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection