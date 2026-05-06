<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Tampilkan daftar laporan.
     */
    public function index()
    {
        $reports = Report::latest()->paginate(10);
        return view('admin.report.index', compact('reports'));
    }

    /**
     * Tampilkan form untuk membuat laporan baru.
     */
    public function create()
    {
        return view('admin.report.create');
    }

    /**
     * Simpan laporan baru ke database.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'judul'            => 'required|string|max:255',
        'deskripsi'        => 'nullable|string',
        'kategori'         => 'required|in:Survey,Monev,Akreditasi',
        'upload_method'    => 'required|in:upload,drive',
        'file'             => 'nullable|file|mimes:pdf,doc,docx,txt',
        'link_drive'       => 'nullable|url',
    ]);

    // Proses sesuai metode upload
    if ($validated['upload_method'] === 'upload' && $request->hasFile('file')) {
        $path = $request->file('file')->store('reports', 'public');
        $validated['file_path'] = $path;
    } elseif ($validated['upload_method'] === 'drive') {
        // Gunakan link drive dari input
        $validated['link_drive'] = $request->input('link_drive');
    }

    Report::create($validated);

    return redirect()->route('admin.report.index')->with('success', 'Laporan berhasil dibuat.');
}

    /**
     * Tampilkan laporan dan increment hitungan tampilan.
     */
    public function show(Report $report)
    {
        // Increment view count secara otomatis
        $report->increment('views');
        return view('admin.report.show', compact('report'));
    }

    /**
     * Tampilkan form untuk mengedit laporan.
     */
    public function edit(Report $report)
    {
        return view('admin.report.edit', compact('report'));
    }

    /**
     * Perbarui laporan.
     */
    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'kategori'         => 'required|in:Survey,Monev,Akreditasi',
            'upload_method'    => 'required|in:upload,drive',
            'file'             => 'nullable|file|mimes:pdf,doc,docx,txt',
            'link_drive'       => 'nullable|url',
        ]);

        if ($validated['upload_method'] === 'upload' && $request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($report->file_path) {
                Storage::disk('public')->delete($report->file_path);
            }
            $path = $request->file('file')->store('reports', 'public');
            $validated['file_path'] = $path;
            // Kosongkan link drive jika ada
            $validated['link_drive'] = null;
        } elseif ($validated['upload_method'] === 'drive') {
            // Jika beralih ke drive, hapus file yang pernah diupload
            if ($report->file_path) {
                Storage::disk('public')->delete($report->file_path);
            }
            $validated['link_drive'] = $request->input('link_drive');
            $validated['file_path'] = null;
        }

        $report->update($validated);

        return redirect()->route('admin.report.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Hapus laporan.
     */
    public function destroy(Report $report)
    {
        if ($report->file_path) {
            Storage::disk('public')->delete($report->file_path);
        }
        $report->delete();

        return redirect()->route('admin.report.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
