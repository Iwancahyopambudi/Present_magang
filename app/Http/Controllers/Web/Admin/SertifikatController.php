<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    /**
     * Tampilkan semua sertifikat
     */
    public function index()
    {
        $sertifikats = Sertifikat::with('user')
            ->latest()
            ->paginate(10);

        $users = User::where('role', 'user')->get();

        return view('admin.sertifikat.index', compact('sertifikats', 'users'));
    }

    /**
     * Upload sertifikat oleh admin
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'file_path' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = $request->file('file_path')
            ->store('sertifikats', 'public');

        Sertifikat::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'file_path' => $filePath,
        ]);

        return back()->with('success', 'Sertifikat berhasil diupload');
    }

    /**
     * Hapus sertifikat
     */
    public function destroy($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);

        if ($sertifikat->file_path &&
            Storage::disk('public')->exists($sertifikat->file_path)) {
            Storage::disk('public')->delete($sertifikat->file_path);
        }

        $sertifikat->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus');
    }
}