<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Support\Facades\Storage;

class WorkController extends Controller
{
    /**
     * Tampilkan semua work
     */
    public function index()
    {
        $works = Work::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.work.index', compact('works'));
    }

    /**
     * Detail work
     */
    public function show(Work $work)
    {
        $work->load('user');

        return view('admin.work.show', compact('work'));
    }

    /**
     * Preview File (BUKAN DOWNLOAD)
     */
    public function viewFile(Work $work)
    {
        if (!$work->file_path) {
            abort(404);
        }

        if (!Storage::disk('public')->exists($work->file_path)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($work->file_path);
        $mimeType = Storage::disk('public')->mimeType($work->file_path);
        $fileName = basename($work->file_path);

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Hapus work
     */
    public function destroy(Work $work)
    {
        if ($work->file_path && Storage::disk('public')->exists($work->file_path)) {
            Storage::disk('public')->delete($work->file_path);
        }

        $work->delete();

        return back()->with('success', 'Work berhasil dihapus');
    }
}