<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    /**
     * Tampilkan semua dokumen milik user
     */
    public function index()
    {
        $dokumens = Dokumen::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.dokumen.index', compact('dokumens'));
    }

    /**
     * Preview dokumen (PDF / Image)
     */
    public function preview(Dokumen $dokumen)
    {
        if (!Storage::disk('public')->exists($dokumen->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->file(
            storage_path('app/public/' . $dokumen->file_path)
        );
    }

    /**
     * Download dokumen
     */
    public function download(Dokumen $dokumen)
    {
        if (!Storage::disk('public')->exists($dokumen->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->download(
            storage_path('app/public/' . $dokumen->file_path)
        );
    }

    /**
     * Hapus dokumen (optional)
     */
    public function destroy(Dokumen $dokumen)
    {
        if (Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return back()->with('success', 'Dokumen berhasil dihapus');
    }
}