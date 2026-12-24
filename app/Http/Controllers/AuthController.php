<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\KategoriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman masuk
    public function formLogin()
    {
        return view('auth.login');
    }

    // Tampilkan halaman daftar
    public function formRegister()
    {
        return view('auth.register');
    }

    // Buat akun baru, langsung masuk, lalu isi kategori bawaan
    public function register(Request $request, KategoriService $kategoriService)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Password otomatis di-hash oleh model User
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();
        $kategoriService->seedDefault();

        return redirect()->route('dashboard');
    }

    // Cocokkan email dan password
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // Keluar dan hapus sesi
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
