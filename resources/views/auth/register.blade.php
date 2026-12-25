@extends('layout')

@section('title', 'Kayıt Ol - İşBul')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-3 mb-2 fs-3">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Kayıt Ol</h3>
                    <p class="text-muted small">Hesap türünüzü seçip ücretsiz kaydolun.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium">Hesap Türü</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="role_user" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 py-2" for="role_user">
                                    <i class="bi bi-person me-1"></i> İş Arıyorum
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="role_isveren" value="isveren" {{ old('role') === 'isveren' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success w-100 py-2" for="role_isveren">
                                    <i class="bi bi-building me-1"></i> İşverenim
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Ad Soyad / Şirket Adı</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Adınız veya Şirket Adınız">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">E-posta Adresi</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="ornek@mail.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Şifre</label>
                        <input type="password" name="password" class="form-control" required placeholder="En az 6 karakter">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium">Şifre Tekrar</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Şifrenizi tekrar girin">
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Kayıt Ol</button>
                </form>

                <div class="text-center mt-4 small text-muted">
                    Zaten hesabınız var mı?
                    <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Giriş Yap</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection