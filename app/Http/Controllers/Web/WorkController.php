<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index()
    {
        $works = auth()->user()->works()->latest()->get();
        return view('work.index', compact('works'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'mentor'     => 'required|string|max:255',
            'category'   => 'required|string|max:255',
            'keterangan' => 'required|string',
            'file'       => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048'
        ]);

        $filePath = null;

        // Jika ada file diupload
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('works', 'public');
        }

        auth()->user()->works()->create([
            'title'      => $request->title,
            'mentor'     => $request->mentor,
            'category'   => $request->category,
            'keterangan' => $request->keterangan,
            'file_path'  => $filePath
        ]);

        return back()->with('success', 'Work berhasil ditambahkan');
    }
}