<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil data survei dengan paginasi (misalnya 10 per halaman)
        return view('admin.dashboard.index', ['title' => 'Dashboard']);
    }

    // login admin
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Tangani permintaan login
    public function login(Request $request)
{
    $credentials = $request->only('username', 'password');

    // Gunakan guard admin untuk autentikasi
    if (Auth::guard('admin')->attempt($credentials)) {
        // Jika autentikasi berhasil
        return redirect()->route('admin.dashboard.index');
    }

    return redirect()->back()->withErrors([
        'username' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
    ]);   
}
public function logout()
    {
        Auth::guard('admin')->logout(); // Logout admin
        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil logout.'); // Redirect ke halaman login
    } 
}
