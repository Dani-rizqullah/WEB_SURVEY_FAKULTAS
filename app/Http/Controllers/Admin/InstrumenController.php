<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instrumen;
use App\Models\Survey; // Import model Survey
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstrumenController extends Controller
{
    /**
     * Tampilkan daftar instrumen.
     */
    public function index()
    {
        $instrumens = Instrumen::latest()->with('survey')->paginate(10); // Eager load survey
        return view('admin.instrumen.index', compact('instrumens'));
    }

    /**
     * Tampilkan form untuk membuat instrumen baru.
     */
    public function create()
    {
        $categories = ['Mahasiswa', 'Dosen', 'Staf', 'Alumni', 'Stakeholder', 'Mitra Kerjasama', 'Pakar/Ahli']; // Daftar kategori
        $surveys = Survey::all(); // Ambil semua survey

        return view('admin.instrumen.create', compact('categories', 'surveys'));
    }

    /**
     * Simpan instrumen baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'survey_id' => 'required|exists:surveys,id', // Validasi survey_id
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'upload_method' => 'required|in:upload,drive',
            'link_drive' => 'nullable|url',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,xls,xlsx',
        ]);

        if ($validated['upload_method'] === 'upload' && $request->hasFile('file')) {
            $path = $request->file('file')->store('instrumens', 'public');
            $validated['file_path'] = $path;
        }

        Instrumen::create($validated);

        return redirect()->route('admin.instrumen.index')->with('success', 'Instrumen berhasil dibuat.');
    }

    /**
     * Tampilkan detail instrumen dan increment view count.
     */
    public function show(Instrumen $instrumen)
    {
        $instrumen->increment('views');
        return view('admin.instrumen.show', compact('instrumen'));
    }

    /**
     * Tampilkan form untuk mengedit instrumen.
     */
    public function edit(Instrumen $instrumen)
    {
        
        $surveys = Survey::all(); // Ambil semua survey untuk dropdown
        $categories = ['Mahasiswa', 'Dosen', 'Staf', 'Alumni', 'Stakeholder', 'Mitra Kerjasama', 'Pakar/Ahli']; // Daftar kategori
        return view('admin.instrumen.edit', compact('instrumen', 'surveys', 'categories'));
    }

    /**
     * Perbarui data instrumen.
     */
    public function update(Request $request, Instrumen $instrumen)
    {
        $validated = $request->validate([
            'survey_id' => 'required|exists:surveys,id', // Validasi survey_id
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'upload_method' => 'required|in:upload,drive',
            'link_drive' => 'nullable|url',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt',
        ]);

        if ($validated['upload_method'] === 'upload' && $request->hasFile('file')) {
            if ($instrumen->file_path) {
                Storage::disk('public')->delete($instrumen->file_path);
            }
            $path = $request->file('file')->store('instrumens', 'public');
            $validated['file_path'] = $path;
        }

        $instrumen->update($validated);

        return redirect()->route('admin.instrumen.index')->with('success', 'Instrumen berhasil diperbarui.');
    }

    /**
     * Hapus instrumen.
     */
    public function destroy(Instrumen $instrumen)
    {
        if ($instrumen->file_path) {
            Storage::disk('public')->delete($instrumen->file_path);
        }
        $instrumen->delete();

        return redirect()->route('admin.instrumen.index')->with('success', 'Instrumen berhasil dihapus.');
    }
}