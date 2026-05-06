<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSurveyController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('user')->user();

        // Query untuk mengambil data survei
        $query = Survey::query();

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Ambil laporan dengan paginasi, misalnya 9 per halaman
        $surveys = $query->latest()->paginate(6);

        // Ambil kategori untuk filter
        $categories = ['Mahasiswa', 'Dosen', 'Staf', 'Alumni', 'Stakeholder', 'Mitra Kerjasama', 'Pakar/Ahli'];

        return view('user.survey', compact('surveys', 'categories'));
    }
}