@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <h3 class="font-bold text-gray-800 text-xl">File Manager</h3>
        
        <form method="POST" action="/dokumen" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            @csrf
            <div class="flex-1">
                <input type="text" name="name" placeholder="Nama Dokumen (Contoh: Laporan Mingguan)" required
                    class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-medium focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition">
            </div>
            <div class="flex items-center gap-2">
                <input type="file" name="file" required
                    class="text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-lg shadow-blue-100 transition-all active:scale-95">
                    Upload
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-6 bg-slate-50/30">
        @forelse($dokumens as $doc)
        <div class="bg-white border border-gray-100 p-5 rounded-2xl hover:shadow-md hover:border-blue-200 transition group relative">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <p class="font-bold text-gray-800 truncate text-sm mb-1" title="{{ $doc->name }}">{{ $doc->name }}</p>
            <p class="text-[10px] text-gray-400 font-medium mb-4 uppercase tracking-tighter">Format: PDF / DOCX</p>
            
            <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" 
               class="flex items-center justify-center w-full py-2 bg-slate-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-colors border border-transparent hover:border-blue-600">
                LIHAT DOKUMEN
            </a>
        </div>
        @empty
        <div class="col-span-full py-12 text-center">
            <p class="text-gray-400 font-medium italic">Belum ada dokumen yang diunggah.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection