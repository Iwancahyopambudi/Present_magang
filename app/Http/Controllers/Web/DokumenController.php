<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = auth()->user()->dokumens;
        return view('dokumen.index', compact('dokumens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'file' => 'required|file|mimes:pdf'
        ]);

        $filePath = $request->file('file')->store('dokumen','public');

        auth()->user()->dokumens()->create([
            'name' => $request->name,
            'file_path' => $filePath
        ]);

        return back()->with('success','Dokumen berhasil diupload');
    }
}
