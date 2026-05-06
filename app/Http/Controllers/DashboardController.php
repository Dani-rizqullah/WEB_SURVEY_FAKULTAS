<?php

// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();
        // Ambil data survei, misalnya dengan paginasi
        $surveys = Survey::paginate(5);

        return view('user.dashboard', compact('surveys'));
    }
}
