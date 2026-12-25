@extends('layout')

@section('title', $ilan->baslik . ' - İşBul')

@section('nav-actions')
    <a href="{{ route('ilanlar.index') }}" class="btn btn-outline-light fw-semibold px-3 rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> İlanlara Dön
    </a>
@endsection

@section('content')
<div class="container py-4">
    @if(session('basarili'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('basarili') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Sol: İlan Detayı -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-3 bg-primary-subtle text-primary fw-bold fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                        {{ mb_strtoupper(mb_substr($ilan->sirket, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">{{ $ilan->baslik }}</h3>
                        <div class="text-muted"><i class="bi bi-building me-1"></i>{{ $ilan->sirket }}</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge bg-light text-dark border px-3 py-2 fw-medium">
                        <i class="bi bi-geo-alt text-primary me-1"></i>{{ $ilan->sehir }}
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2 fw-medium">
                        <i class="bi bi-clock text-primary me-1"></i>{{ $ilan->calisma_tipi }}
                    </span>
                    <span class="badge bg-success-subtle text-success px-3 py-2 fw-medium">
                        <i class="bi bi-people me-1"></i>{{ $ilan->basvurular->count() }} Başvuru
                    </span>
                </div>

                <hr class="my-3">

                <h5 class="fw-bold mb-3">İş Tanımı ve Aranan Nitelikler</h5>
                <p class="text-secondary lh-lg mb-0">{!! nl2br(e($ilan->aciklama)) !!}</p>
            </div>
        </div>

        <!-- Sağ: Başvuru Formu -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-send text-primary me-2"></i>Bu İlana Başvur
                </h5>

                @auth
                    <form action="{{ route('ilanlar.basvur', $ilan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Ad Soyad</label>
                            <input type="text" name="ad_soyad" class="form-control" value="{{ old('ad_soyad', Auth::user()->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">E-posta</label>
                            <input type="email" name="eposta" class="form-control" value="{{ old('eposta', Auth::user()->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Telefon</label>
                            <input type="text" name="telefon" class="form-control" value="{{ old('telefon') }}" placeholder="05XX XXX XX XX" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Ön Yazı <span class="text-muted fw-normal">(İsteğe bağlı)</span></label>
                            <textarea name="on_yazi" class="form-control" rows="3" placeholder="Kendinizden kısaca bahsedin...">{{ old('on_yazi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Özgeçmiş / CV <span class="text-muted fw-normal">(PDF, İsteğe bağlı)</span></label>
                            <input type="file" name="cv" class="form-control" accept=".pdf">
                            <div class="form-text">Maksimum 4 MB, sadece .pdf dosyası.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Başvuruyu Gönder</button>
                    </form>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted mb-3">Bu ilana başvurmak için lütfen giriş yapın veya ücretsiz hesap oluşturun.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">Giriş Yap</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">Kayıt Ol</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection