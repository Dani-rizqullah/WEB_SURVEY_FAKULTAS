<?php

namespace App\Http\Controllers;

use App\Models\Instrumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserInstrumenController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('user')->user();

        // Query untuk mengambil data instrumen
        $query = Instrumen::query();

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori dari relasi survey
        if ($request->filled('kategori')) {
            $query->whereHas('survey', function ($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        // Ambil instrumen dengan paginasi, misalnya 6 per halaman
        $instrumens = $query->latest()->paginate(6);

        return view('user.instrumen', compact('instrumens'));
    }
}