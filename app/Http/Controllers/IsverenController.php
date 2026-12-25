<?php

namespace App\Http\Controllers;

use App\Models\Basvuru;
use App\Models\Ilan;
use Illuminate\Http\Request;

class IsverenController extends Controller
{
    public function dashboard()
    {
        $ilanlar = Ilan::where('user_id', auth()->id())
            ->withCount('basvurular')
            ->latest()
            ->get();

        $basvurular = Basvuru::whereIn('ilan_id', $ilanlar->pluck('id'))
            ->with('ilan')
            ->latest()
            ->get();

        return view('isveren.dashboard', compact('ilanlar', 'basvurular'));
    }

    public function durumGuncelle(Request $request, Basvuru $basvuru)
    {
        $request->validate([
            'durum' => 'required|in:İnceleniyor,Mülakata Çağrıldı,Olumlu,Olumsuz',
        ]);

        if ($basvuru->ilan->user_id !== auth()->id()) {
            abort(403);
        }

        $basvuru->update(['durum' => $request->durum]);

        return back()->with('basarili', 'Başvuru durumu "' . $request->durum . '" olarak güncellendi.');
    }
}