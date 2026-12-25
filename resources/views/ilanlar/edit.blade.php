@extends('layout')

@section('title', 'İlan Düzenle - İşBul')

@section('nav-actions')
    <a href="{{ route('ilanlar.index') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> İlanlara Dön
    </a>
@endsection

@section('content')
    <div class="container mt-4" style="max-width: 720px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
            <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-primary me-2"></i>İlanı Düzenle</h4>
            <p class="text-muted small mb-4">Mevcut iş ilanı bilgilerini güncelleyip kaydedebilirsiniz.</p>

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ilanlar.update', $ilan) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">İlan Başlığı</label>
                    <input type="text" name="baslik" class="form-control" value="{{ old('baslik', $ilan->baslik) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Şirket Adı</label>
                    <input type="text" name="sirket" class="form-control" value="{{ old('sirket', $ilan->sirket) }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Şehir</label>
                        <input type="text" name="sehir" class="form-control" value="{{ old('sehir', $ilan->sehir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Çalışma Tipi</label>
                        <select name="calisma_tipi" class="form-select">
                            <option value="Tam Zamanlı" {{ old('calisma_tipi', $ilan->calisma_tipi) == 'Tam Zamanlı' ? 'selected' : '' }}>Tam Zamanlı</option>
                            <option value="Yarı Zamanlı" {{ old('calisma_tipi', $ilan->calisma_tipi) == 'Yarı Zamanlı' ? 'selected' : '' }}>Yarı Zamanlı</option>
                            <option value="Uzaktan" {{ old('calisma_tipi', $ilan->calisma_tipi) == 'Uzaktan' ? 'selected' : '' }}>Uzaktan</option>
                            <option value="Staj" {{ old('calisma_tipi', $ilan->calisma_tipi) == 'Staj' ? 'selected' : '' }}>Staj</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">İlan Açıklaması</label>
                    <textarea name="aciklama" class="form-control" rows="5" required>{{ old('aciklama', $ilan->aciklama) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Değişiklikleri Kaydet
                </button>
            </form>
        </div>
    </div>
@endsection