@extends('layout')

@section('title', 'İşveren Paneli - İşBul')

@section('nav-actions')
    <a href="{{ route('ilanlar.create') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Yeni İlan Ekle
    </a>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">İşveren Paneli</h2>
            <p class="text-muted mb-0">Kendi ilanlarınızı ve ilanlarınıza gelen başvuruları buradan yönetebilirsiniz.</p>
        </div>
        <a href="{{ route('ilanlar.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Siteye Dön
        </a>
    </div>

    @if(session('basarili'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('basarili') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Özet Kartlar -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-4">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div>
                    <div class="text-muted small">Aktif İlanlarım</div>
                    <div class="fw-bold fs-3 text-primary lh-1">{{ $ilanlar->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                <div class="rounded-3 bg-success-subtle text-success p-3 fs-4">
                    <i class="bi bi-envelope-paper"></i>
                </div>
                <div>
                    <div class="text-muted small">İlanlarıma Gelen Başvurular</div>
                    <div class="fw-bold fs-3 text-success lh-1">{{ $basvurular->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gelen Başvurular -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-envelope-paper me-2 text-success"></i>İlanlarıma Gelen Başvurular</h5>
            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                {{ $basvurular->count() }} Başvuru
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Aday</th>
                        <th>İlan</th>
                        <th>İletişim</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th class="text-end pe-4">Detay</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($basvurular as $basvuru)
                        @php
                            $renk = match($basvuru->durum) {
                                'Mülakata Çağrıldı' => 'bg-info-subtle text-info',
                                'Olumlu' => 'bg-success-subtle text-success',
                                'Olumsuz' => 'bg-danger-subtle text-danger',
                                default => 'bg-warning-subtle text-warning-emphasis',
                            };
                            $gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . urlencode($basvuru->eposta)
                                . '&su=' . rawurlencode('İşBul Başvurunuz Hakkında: ' . ($basvuru->ilan->baslik ?? 'İlan'))
                                . '&body=' . rawurlencode('Merhaba ' . $basvuru->ad_soyad . ",\n\n" . ($basvuru->ilan->baslik ?? 'İlgili') . ' pozisyonuna yaptığınız başvurunun güncel durumu: ' . ($basvuru->durum ?? 'İnceleniyor') . ".\n\nİyi çalışmalar dileriz.");
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        {{ mb_strtoupper(mb_substr($basvuru->ad_soyad, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $basvuru->ad_soyad }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium">
                                    {{ $basvuru->ilan->baslik ?? '-' }}
                                </span>
                            </td>
                            <td class="small">
                                <div><i class="bi bi-envelope text-muted me-1"></i>{{ $basvuru->eposta }}</div>
                                <div><i class="bi bi-telephone text-muted me-1"></i>{{ $basvuru->telefon }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $renk }} rounded-pill px-3 py-2 fw-medium">
                                    {{ $basvuru->durum ?? 'İnceleniyor' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $basvuru->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <button type="button"
                                        class="btn btn-sm btn-primary rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#basvuruModal{{ $basvuru->id }}">
                                    <i class="bi bi-eye me-1"></i> İncele
                                </button>
                            </td>
                        </tr>

                        <!-- Başvuru Detay & Ön Yazı Modal -->
                        <div class="modal fade" id="basvuruModal{{ $basvuru->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-5 d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                {{ mb_strtoupper(mb_substr($basvuru->ad_soyad, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h5 class="modal-title fw-bold mb-0">{{ $basvuru->ad_soyad }}</h5>
                                                <small class="text-muted">{{ $basvuru->ilan->baslik ?? 'Silinmiş İlan' }}</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                                    </div>
                                    <div class="modal-body px-4 py-3">
                                        <div class="bg-light rounded-3 p-3 mb-3 small">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted"><i class="bi bi-envelope me-1"></i> E-posta</span>
                                                <a href="{{ $gmailUrl }}" target="_blank" rel="noopener" class="fw-medium text-decoration-none">{{ $basvuru->eposta }}</a>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted"><i class="bi bi-telephone me-1"></i> Telefon</span>
                                                <a href="tel:{{ $basvuru->telefon }}" class="fw-medium text-decoration-none text-dark">{{ $basvuru->telefon }}</a>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted"><i class="bi bi-calendar-event me-1"></i> Başvuru Tarihi</span>
                                                <span class="fw-medium">{{ $basvuru->created_at->format('d.m.Y H:i') }}</span>
                                            </div>
                                        </div>

                                        <h6 class="fw-bold mb-2">
                                            <i class="bi bi-file-text text-primary me-1"></i> Adayın Ön Yazısı
                                        </h6>
                                        <div class="border rounded-3 p-3 bg-white text-secondary lh-lg small">
                                            @if($basvuru->on_yazi)
                                                {!! nl2br(e($basvuru->on_yazi)) !!}
                                            @else
                                                <span class="text-muted fst-italic">Bu aday başvurusunda ön yazı paylaşmamıştır.</span>
                                            @endif
                                        </div>

                                        @if($basvuru->cv_yolu)
                                            <div class="mt-3">
                                                <a href="{{ asset('storage/' . $basvuru->cv_yolu) }}" target="_blank" class="btn btn-outline-danger w-100 rounded-3">
                                                    <i class="bi bi-file-earmark-pdf me-1"></i> Adayın CV'sini (PDF) Görüntüle / İndir
                                                </a>
                                            </div>
                                        @endif

                                        <hr class="my-3">
                                        <form action="{{ route('isveren.basvuru.durum', $basvuru) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <label class="form-label fw-bold small mb-2">
                                                <i class="bi bi-flag text-primary me-1"></i> Başvuru Durumu
                                            </label>
                                            <div class="input-group">
                                                <select name="durum" class="form-select">
                                                    @foreach(['İnceleniyor', 'Mülakata Çağrıldı', 'Olumlu', 'Olumsuz'] as $secenek)
                                                        <option value="{{ $secenek }}" {{ ($basvuru->durum ?? 'İnceleniyor') === $secenek ? 'selected' : '' }}>
                                                            {{ $secenek }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-success">Kaydet</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                                        <a href="{{ $gmailUrl }}" target="_blank" rel="noopener" class="btn btn-primary rounded-pill px-4">
                                            <i class="bi bi-reply me-1"></i> E-posta Gönder
                                        </a>
                                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Kapat</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                İlanlarınıza henüz başvuru gelmedi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- İlanlarım -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-header bg-white border-0 py-3 px-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>İlanlarım</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Başlık</th>
                        <th>Şirket</th>
                        <th>Şehir</th>
                        <th>Başvuru</th>
                        <th class="text-end pe-4">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ilanlar as $ilan)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $ilan->baslik }}</td>
                            <td>{{ $ilan->sirket }}</td>
                            <td>{{ $ilan->sehir }}</td>
                            <td><span class="badge bg-success-subtle text-success rounded-pill px-3">{{ $ilan->basvurular_count }}</span></td>
                            <td class="text-end pe-4">
                                <a href="{{ route('ilanlar.edit', $ilan) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Düzenle</a>
                                <form action="{{ route('ilanlar.destroy', $ilan) }}" method="POST" class="d-inline" onsubmit="return confirm('Silmek istediğine emin misin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Henüz ilan eklemediniz. Sağ üstten ilk ilanınızı ekleyebilirsiniz.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection