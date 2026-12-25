<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('basarili', 'Admin paneline hoş geldiniz!');
            }

            if (Auth::user()->role === 'isveren') {
                return redirect()->route('isveren.dashboard')->with('basarili', 'İşveren paneline hoş geldiniz!');
            }

            return redirect()->route('ilanlar.index')->with('basarili', 'Giriş başarılı!');
        }

        return back()->withErrors([
            'email' => 'E-posta veya şifre hatalı.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:user,isveren',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        Auth::login($user);

        if ($user->role === 'isveren') {
            return redirect()->route('isveren.dashboard')->with('basarili', 'İşveren hesabınız oluşturuldu! İlk ilanınızı hemen ekleyebilirsiniz.');
        }

        return redirect()->route('ilanlar.index')->with('basarili', 'Kaydınız başarıyla oluşturuldu!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ilanlar.index')->with('basarili', 'Çıkış yapıldı.');
    }
}