<?php

// app/Http/Controllers/Auth/AuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('user.login.login'); // Pastikan ini mengarah ke view yang benar
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('user')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->route('user.login')->with('success', 'Login berhasil! Selamat datang.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->with('error', 'Login gagal! Periksa email dan password Anda.');
    }

    public function showRegisterForm()
    {
        return view('user.login.sign-in'); // Pastikan ini mengarah ke view yang benar
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8', // 'confirmed' akan memeriksa kesesuaian dengan password_confirmation
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('user.login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
    public function logout(Request $request)
    {
        Auth::guard('user')->logout(); // Logout pengguna

        $request->session()->invalidate(); // Menghapus session pengguna

        $request->session()->regenerateToken(); // Menghasilkan token CSRF baru

        return redirect()->route('user.login')->with('success', 'Anda telah berhasil logout.');
    }

    // ... method lainnya
}