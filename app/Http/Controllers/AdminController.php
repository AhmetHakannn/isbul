<?php

namespace App\Http\Controllers;

use App\Models\Basvuru;
use App\Models\Ilan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Bu sayfaya sadece yöneticiler erişebilir.');
        }

        $ilanlar = Ilan::withCount('basvurular')->latest()->get();
        $basvurular = Basvuru::with('ilan')->latest()->get();
        $kullanicilar = User::latest()->get();

        return view('admin.dashboard', compact('ilanlar', 'basvurular', 'kullanicilar'));
    }
}