<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;

class SertifikatController extends Controller
{
    /**
     * List sertifikat milik user yang login
     */
    public function index()
    {
        $sertifikats = Sertifikat::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('sertifikat.index', compact('sertifikats'));
    }

    /**
     * Preview sertifikat (hanya miliknya)
     */
    public function preview(Sertifikat $sertifikat)
    {
        if ($sertifikat->user_id !== Auth::id()) {
            abort(403);
        }

        $path = storage_path('app/public/' . $sertifikat->file_path);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }

    /**
     * Download sertifikat
     */
    public function download(Sertifikat $sertifikat)
    {
        if ($sertifikat->user_id !== Auth::id()) {
            abort(403);
        }

        $path = storage_path('app/public/' . $sertifikat->file_path);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path);
    }
}