<?php

namespace App\Http\Controllers;

use App\Models\Basvuru;
use App\Models\Ilan;
use Illuminate\Http\Request;

class IlanController extends Controller
{
    public function index(Request $request)
    {
        $query = Ilan::withCount('basvurular');

        if ($request->filled('q')) {
            $arama = $request->q;
            $query->where(function ($q) use ($arama) {
                $q->where('baslik', 'like', "%{$arama}%")
                    ->orWhere('sirket', 'like', "%{$arama}%")
                    ->orWhere('sehir', 'like', "%{$arama}%");
            });
        }

        if ($request->filled('sehir')) {
            $query->where('sehir', 'like', "%{$request->sehir}%");
        }

        if ($request->filled('calisma_tipi')) {
            $query->where('calisma_tipi', $request->calisma_tipi);
        }

        $ilanlar = $query->latest()->paginate(9)->withQueryString();
        $sehirler = Ilan::select('sehir')->distinct()->orderBy('sehir')->pluck('sehir');

        $toplamIlan = Ilan::count();
        $toplamBasvuru = Basvuru::count();
        $uzaktanSayisi = Ilan::whereIn('calisma_tipi', ['Uzaktan', 'Hibrit'])->count();

        return view('ilanlar.index', compact(
            'ilanlar',
            'sehirler',
            'toplamIlan',
            'toplamBasvuru',
            'uzaktanSayisi'
        ));
    }

    public function create()
    {
        return view('ilanlar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'baslik' => 'required|string|max:255',
            'sirket' => 'required|string|max:255',
            'sehir' => 'required|string|max:255',
            'calisma_tipi' => 'required|string|max:100',
            'aciklama' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();
        Ilan::create($validated);

        return redirect()->route('ilanlar.index')->with('basarili', 'İlan başarıyla eklendi!');
    }

    public function show(Ilan $ilan)
    {
        $ilan->load('basvurular');

        return view('ilanlar.show', compact('ilan'));
    }

    public function edit(Ilan $ilan)
    {
        if (auth()->user()->role !== 'admin' && $ilan->user_id !== auth()->id()) {
            abort(403, 'Bu ilanı düzenleme yetkiniz yok.');
        }

        return view('ilanlar.edit', compact('ilan'));
    }

    public function update(Request $request, Ilan $ilan)
    {
        if (auth()->user()->role !== 'admin' && $ilan->user_id !== auth()->id()) {
            abort(403, 'Bu ilanı güncelleme yetkiniz yok.');
        }

        $validated = $request->validate([
            'baslik' => 'required|string|max:255',
            'sirket' => 'required|string|max:255',
            'sehir' => 'required|string|max:255',
            'calisma_tipi' => 'required|string|max:100',
            'aciklama' => 'required|string',
        ]);

        $ilan->update($validated);

        return redirect()->route('ilanlar.index')->with('basarili', 'İlan başarıyla güncellendi!');
    }

    public function destroy(Ilan $ilan)
    {
        if (auth()->user()->role !== 'admin' && $ilan->user_id !== auth()->id()) {
            abort(403, 'Bu ilanı silme yetkiniz yok.');
        }

        $ilan->delete();

        return redirect()->route('ilanlar.index')->with('basarili', 'İlan silindi.');
    }

    public function basvur(Request $request, Ilan $ilan)
    {
        $zatenBasvurdu = Basvuru::where('ilan_id', $ilan->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($zatenBasvurdu) {
            return redirect()->route('ilanlar.show', $ilan)
                ->withErrors(['genel' => 'Bu ilana zaten başvurdunuz. Başvurunuzu Başvurularım sayfasından takip edebilirsiniz.']);
        }

        $validated = $request->validate([
            'ad_soyad' => 'required|string|max:255',
            'eposta'   => 'required|email|max:255',
            'telefon'  => 'required|string|max:30',
            'on_yazi'  => 'nullable|string',
            'cv'       => 'nullable|file|mimes:pdf|max:4096',
        ], [
            'cv.mimes' => 'Özgeçmiş sadece PDF formatında olmalıdır.',
            'cv.max'   => 'Özgeçmiş dosyası en fazla 4 MB olabilir.',
        ]);

        $cvYolu = null;
        if ($request->hasFile('cv')) {
            $cvYolu = $request->file('cv')->store('cvler', 'public');
        }

        $ilan->basvurular()->create([
            'user_id'  => auth()->id(),
            'ad_soyad' => $validated['ad_soyad'],
            'eposta'   => $validated['eposta'],
            'telefon'  => $validated['telefon'],
            'on_yazi'  => $validated['on_yazi'] ?? null,
            'cv_yolu'  => $cvYolu,
        ]);

        return redirect()->route('ilanlar.show', $ilan)->with('basarili', 'Başvurunuz başarıyla gönderildi!');
    }

    public function basvurularim()
    {
        $basvurular = Basvuru::where('user_id', auth()->id())
            ->with('ilan')
            ->latest()
            ->get();

        return view('ilanlar.basvurularim', compact('basvurular'));
    }
}