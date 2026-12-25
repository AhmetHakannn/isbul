@extends('layout')

@section('title', 'Başvurularım - İşBul')

@section('nav-actions')
    <a href="{{ route('ilanlar.index') }}" class="btn btn-outline-light fw-semibold px-3 rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> İlanlara Dön
    </a>
@endsection

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Başvurularım</h2>
        <p class="text-muted mb-0">Bugüne kadar başvurduğunuz tüm iş ilanlarını ve güncel durumlarını buradan takip edebilirsiniz.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">İlan / Pozisyon</th>
                        <th>Şirket</th>
                        <th>Şehir</th>
                        <th>CV</th>
                        <th>Durum</th>
                        <th>Başvuru Tarihi</th>
                        <th class="text-end pe-4">İşlem</th>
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
                        @endphp
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $basvuru->ilan->baslik ?? 'Silinmiş İlan' }}</td>
                            <td>{{ $basvuru->ilan->sirket ?? '-' }}</td>
                            <td>{{ $basvuru->ilan->sehir ?? '-' }}</td>
                            <td>
                                @if($basvuru->cv_yolu)
                                    <a href="{{ asset('storage/' . $basvuru->cv_yolu) }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> PDF Gör
                                    </a>
                                @else
                                    <span class="text-muted small fst-italic">Eklenmedi</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $renk }} rounded-pill px-3 py-2 fw-medium">
                                    {{ $basvuru->durum ?? 'İnceleniyor' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $basvuru->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end pe-4">
                                @if($basvuru->ilan)
                                    <a href="{{ route('ilanlar.show', $basvuru->ilan) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        İlana Git
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                Henüz hiçbir ilana başvurmadınız.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection