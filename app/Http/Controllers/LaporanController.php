<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::guard('user')->user();

        // Query untuk mengambil data laporan
        $query = Report::query();

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Ambil laporan dengan paginasi, misalnya 9 per halaman
        $reports = $query->latest()->paginate(6);

        return view('user.laporan', compact('reports'));
    }

}
