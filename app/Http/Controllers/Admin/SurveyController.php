<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    /**
     * Tampilkan daftar survei dengan pencarian dan filter.
     */
    public function index()
    {
        $surveys = Survey::latest()->paginate(10);
        return view('admin.survey.index', compact('surveys'));
    }

    // Metode lainnya...


    /**
     * Tampilkan form untuk membuat survei baru.
     */
    public function create()
    {
        return view('admin.survey.create');
    }

    /**
     * Simpan survei baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Mahasiswa,Dosen,Staf,Alumni,Stakeholder,Mitra Kerjasama,Pakar/Ahli',  // Misalnya: ["mahasiswa", "dosen"]
            'deskripsi' => 'nullable|string',
            'link_google_form' => 'required|url',
            'status' => 'required|in:OnGoing,Done,Expired',
        ]);

        // Simpan data survei
        Survey::create($validatedData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.survey.index')->with('success', 'Survei berhasil dibuat.');
    }

    /**
     * Tampilkan form untuk mengedit survei.
     */
    public function edit(Survey $survey)
    {
        return view('admin.survey.edit', compact('survey'));
    }

    /**
     * Perbarui data survei yang sudah ada.
     */
    public function update(Request $request, Survey $survey)
    {
        // Validasi input
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Mahasiswa,Dosen,Staf,Alumni,Stakeholder,Mitra Kerjasama,Pakar/Ahli',
            'deskripsi' => 'nullable|string',
            'link_google_form' => 'required|url',
            'status' => 'required|in:OnGoing,Done,Expired',
        ]);

        // Update data survei
        $survey->update($validatedData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.survey.index')->with('success', 'Survei berhasil diperbarui.');
    }

    /**
     * Hapus survei.
     */
    public function destroy(Survey $survey)
    {
        $survey->delete();
        return redirect()->route('admin.survey.index')->with('success', 'Survei berhasil dihapus.');
    }
}
