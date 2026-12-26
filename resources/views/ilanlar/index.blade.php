@extends('layout')

@section('title', 'İşBul - Hayalindeki İşi Bul')

@section('nav-actions')
    <div class="d-flex align-items-center gap-2">
        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-warning text-dark fw-semibold px-3 rounded-pill shadow-sm">
                    <i class="bi bi-speedometer2 me-1"></i> Admin Paneli
                </a>
                <a href="{{ route('ilanlar.create') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Yeni İlan Ekle
                </a>
            @elseif(Auth::user()->role === 'isveren')
                <a href="{{ route('isveren.dashboard') }}" class="btn btn-success fw-semibold px-3 rounded-pill shadow-sm">
                    <i class="bi bi-building me-1"></i> İşveren Paneli
                </a>
                <a href="{{ route('ilanlar.create') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> İlan Ver
                </a>
            @else
                <a href="{{ route('ilanlar.basvurularim') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
                    <i class="bi bi-file-earmark-check me-1"></i> Başvurularım
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light fw-semibold px-3 rounded-pill">
                    <i class="bi bi-box-arrow-right me-1"></i> Çıkış Yap
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold px-3 rounded-pill">
                <i class="bi bi-box-arrow-in-right me-1"></i> Giriş Yap
            </a>
            <a href="{{ route('register') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
                <i class="bi bi-person-plus me-1"></i> Kayıt Ol
            </a>
        @endauth
    </div>
@endsection

@section('content')
<div class="container py-4">
    @if(session('basarili'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('basarili') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Hero & Arama Alanı -->
    <div class="bg-primary text-white rounded-4 p-4 p-md-5 mb-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-10 mx-auto text-center">
                <h1 class="fw-bold mb-2">Kariyerinde Yeni Bir Sayfa Aç</h1>
                <p class="opacity-75 mb-4">Güncel iş ilanlarını incele, şehrini seç ve tek tıkla başvurunu gönder.</p>

                <form action="{{ route('ilanlar.index') }}" method="GET" class="bg-white p-2 rounded-4 shadow-sm">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" name="q" class="form-control border-0" placeholder="Pozisyon veya şirket ara..." value="{{ request('q') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="sehir" class="form-select border-0">
                                <option value="">Tüm Şehirler</option>
                                @foreach($sehirler as $sehir)
                                    <option value="{{ $sehir }}" {{ request('sehir') === $sehir ? 'selected' : '' }}>
                                        {{ $sehir }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="calisma_tipi" class="form-select border-0">
                                <option value="">Çalışma Tipi</option>
                                <option value="Tam Zamanlı" {{ request('calisma_tipi') === 'Tam Zamanlı' ? 'selected' : '' }}>Tam Zamanlı</option>
                                <option value="Yarı Zamanlı" {{ request('calisma_tipi') === 'Yarı Zamanlı' ? 'selected' : '' }}>Yarı Zamanlı</option>
                                <option value="Uzaktan" {{ request('calisma_tipi') === 'Uzaktan' ? 'selected' : '' }}>Uzaktan</option>
                                <option value="Hibrit" {{ request('calisma_tipi') === 'Hibrit' ? 'selected' : '' }}>Hibrit</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-3">
                                <i class="bi bi-search me-1"></i> Ara
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- İstatistik Kartları -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-4">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div>
                    <div class="text-muted small">Toplam İlan</div>
                    <div class="fw-bold fs-4">{{ $toplamIlan }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 bg-success-subtle text-success p-3 fs-4">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="text-muted small">Toplam Başvuru</div>
                    <div class="fw-bold fs-4">{{ $toplamBasvuru }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 bg-info-subtle text-info p-3 fs-4">
                    <i class="bi bi-laptop"></i>
                </div>
                <div>
                    <div class="text-muted small">Uzaktan / Hibrit</div>
                    <div class="fw-bold fs-4">{{ $uzaktanSayisi }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- İlan Listesi -->
    <div class="row g-4">
    @forelse ($ilanlar as $ilan)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-2">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3 gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary fw-bold rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 48px; height: 48px; font-size: 1.25rem;">
                            {{ mb_strtoupper(mb_substr($ilan->sirket, 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <h6 class="card-title fw-bold mb-1 text-truncate"
                                title="{{ $ilan->baslik }}"
                                style="font-size: 1rem;">
                                {{ $ilan->baslik }}
                            </h6>
                            <p class="text-muted small mb-0 text-truncate" title="{{ $ilan->sirket }}">
                                {{ $ilan->sirket }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-light text-dark border fw-normal">
                            <i class="bi bi-geo-alt me-1 text-primary"></i>{{ $ilan->sehir }}
                        </span>
                        <span class="badge bg-light text-dark border fw-normal">
                            <i class="bi bi-clock me-1 text-primary"></i>{{ $ilan->calisma_tipi }}
                        </span>
                    </div>

                    <p class="card-text text-secondary small mb-4 flex-grow-1">
                        {{ Str::limit($ilan->aciklama, 110) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success bg-opacity-10 text-success fw-semibold">
                                {{ $ilan->basvurular_count ?? $ilan->basvurular()->count() }} Başvuru
                            </span>
                            <small class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-clock-history me-1"></i>{{ $ilan->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <a href="{{ route('ilanlar.show', $ilan->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                            İncele &amp; Başvur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <p class="text-muted mb-0">Aradığınız kriterlere uygun ilan bulunamadı.</p>
            </div>
        </div>
    @endforelse
</div>
    <!-- Türkçe Sayfalama -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $ilanlar->links('vendor.pagination.bootstrap-5-tr') }}
    </div>
</div>
@endsection