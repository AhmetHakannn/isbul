@extends('layout')

@section('title', 'Admin Paneli - İşBul')

@section('nav-actions')
    <a href="{{ route('ilanlar.create') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Yeni İlan Ekle
    </a>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Admin Yönetim Paneli</h2>
            <p class="text-muted mb-0">İlanları, başvuruları ve kayıtlı kullanıcıları buradan yönetebilirsiniz.</p>
        </div>
        <a href="{{ route('ilanlar.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Siteye Dön
        </a>
    </div>

    @if(session('basarili'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm">
            {{ session('basarili') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Özet Kartlar -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Toplam İlan</div>
                <div class="fw-bold fs-3 text-primary">{{ $ilanlar->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Toplam Başvuru</div>
                <div class="fw-bold fs-3 text-success">{{ $basvurular->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Kayıtlı Kullanıcı</div>
                <div class="fw-bold fs-3 text-info">{{ \App\Models\User::count() }}</div>
            </div>
        </div>
    </div>

    <!-- Gelen Başvurular -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-envelope-paper me-2 text-success"></i>Gelen Başvurular</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Aday</th>
                        <th>İlan</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Tarih</th>
                        <th class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($basvurular as $basvuru)
                        <tr>
                            <td class="fw-medium">{{ $basvuru->ad_soyad }}</td>
                            <td>{{ $basvuru->ilan->baslik ?? '-' }}</td>
                            <td>{{ $basvuru->eposta }}</td>
                            <td>{{ $basvuru->telefon }}</td>
                            <td class="text-muted small">{{ $basvuru->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <a href="mailto:{{ $basvuru->eposta }}?subject={{ rawurlencode('İşBul Başvurunuz Hakkında: ' . ($basvuru->ilan->baslik ?? 'İlan')) }}&body={{ rawurlencode('Merhaba ' . $basvuru->ad_soyad . ",\n\n" . ($basvuru->ilan->baslik ?? 'İlgili') . ' pozisyonuna yaptığınız başvurunun güncel durumu: ' . ($basvuru->durum ?? 'Değerlendiriliyor') . ".\n\nİyi çalışmalar dileriz.") }}"
                                   class="btn btn-sm btn-primary rounded-pill px-3">
                                    <i class="bi bi-reply-fill me-1"></i> E-posta Gönder
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Henüz başvuru yok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- İlan Yönetimi -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>İlan Yönetimi</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th>Şirket</th>
                        <th>Şehir</th>
                        <th>Başvuru</th>
                        <th class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ilanlar as $ilan)
                        <tr>
                            <td class="fw-medium">{{ $ilan->baslik }}</td>
                            <td>{{ $ilan->sirket }}</td>
                            <td>{{ $ilan->sehir }}</td>
                            <td><span class="badge bg-success-subtle text-success">{{ $ilan->basvurular_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('ilanlar.edit', $ilan) }}" class="btn btn-sm btn-outline-secondary">Düzenle</a>
                                <form action="{{ route('ilanlar.destroy', $ilan) }}" method="POST" class="d-inline" onsubmit="return confirm('Silmek istediğine emin misin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Henüz ilan yok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection