@extends('layouts.admin')

@section('content')
<div class="p-6 md:p-10 animate-fade-in">

    <div class="mb-10">
        <nav class="flex items-center text-[10px] font-black uppercase tracking-[0.25em] text-slate-400 mb-3">
            <a href="{{ route('admin.work.index') }}" class="hover:text-[#374bfe] transition-all">Laporan Kerja</a>
            <span class="mx-2 text-slate-300">/</span>
            <span class="text-slate-600 tracking-widest">Detail Submission</span>
        </nav>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-2 h-10 bg-[#374bfe] rounded-full"></div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic">
                    Work <span class="text-[#374bfe]">Analysis</span>
                </h2>
            </div>
            <a href="{{ route('admin.work.index') }}" 
               class="group flex items-center gap-3 px-6 py-3 bg-white border border-slate-100 text-slate-600 rounded-2xl text-[10px] font-black tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                KEMBALI KE DAFTAR
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[3rem] border border-slate-50 shadow-xl shadow-slate-200/50 overflow-hidden transition-all">
                <div class="p-8 md:p-12">
                    
                    <div class="flex flex-wrap items-center justify-between gap-6 mb-12 pb-8 border-b border-slate-50">
                        <div class="flex items-center gap-8">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-[#374bfe] to-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-lg shadow-blue-100">
                                    {{ substr($work->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-[#374bfe] uppercase tracking-[0.2em] mb-1">Personnel</p>
                                    <h4 class="text-xl font-black text-slate-800 tracking-tight">{{ $work->user->name }}</h4>
                                </div>
                            </div>
                            
                            <div class="hidden md:block w-[1px] h-10 bg-slate-100"></div>

                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 border border-amber-100">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-amber-600 uppercase tracking-[0.2em] mb-1">Mentor In Charge</p>
                                    <h4 class="text-lg font-black text-slate-700 tracking-tight uppercase italic">{{ $work->mentor ?? 'Unassigned' }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Submission Date</p>
                            <span class="px-4 py-2 bg-slate-50 text-slate-600 rounded-xl font-black text-xs border border-slate-100">
                                {{ $work->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-4">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Project / Task Title</label>
                            <span class="px-2 py-0.5 bg-indigo-50 text-[#374bfe] text-[8px] font-black uppercase rounded border border-indigo-100">
                                {{ $work->category ?? 'Task' }}
                            </span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-800 leading-tight italic tracking-tighter">
                            "{{ $work->title }}"
                        </h1>
                    </div>

                    <div class="mb-4">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] block mb-4">Work Description (Keterangan)</label>
                        <div class="bg-slate-50/50 rounded-[2rem] p-8 text-slate-600 leading-[1.8] font-medium text-base border border-slate-50">
                            {!! nl2br(e($work->keterangan)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 px-8 py-6 bg-indigo-50/50 border border-indigo-100/50 rounded-[2rem]">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-indigo-500 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-[11px] font-bold text-indigo-900 uppercase tracking-widest">Laporan ini diawasi oleh <strong>{{ $work->mentor ?? 'Mentor Terkait' }}</strong> dan telah terenkripsi dalam sistem.</p>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="sticky top-10 space-y-6">
                <div class="bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl shadow-blue-900/20">
                    <div class="p-8 border-b border-white/5 bg-white/[0.02]">
                        <div class="flex items-center justify-between">
                            <h3 class="text-white font-black text-[10px] uppercase tracking-[0.3em] flex items-center gap-3">
                                <span class="w-2 h-2 bg-[#374bfe] rounded-full animate-pulse"></span>
                                Digital Attachment
                            </h3>
                            <span class="text-white/30 text-[10px] font-black uppercase">Verified</span>
                        </div>
                    </div>
                    
                    <div class="p-10">
                        @if($work->file_path)
                            @php
                                $extension = pathinfo($work->file_path, PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                            @endphp

                            <div class="group relative rounded-[2rem] overflow-hidden bg-white/5 border border-white/10 transition-all hover:border-[#374bfe]/50 mb-8">
                                @if($isImage)
                                    <img src="{{ asset('storage/' . $work->file_path) }}" 
                                         class="w-full h-64 object-cover opacity-60 group-hover:opacity-100 transition-all duration-700 group-hover:scale-105" 
                                         alt="Evidence Preview">
                                @else
                                    <div class="w-full h-64 flex flex-col items-center justify-center bg-white/[0.03]">
                                        <div class="w-20 h-20 bg-white/5 rounded-3xl flex items-center justify-center text-white/20 mb-4">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <span class="text-[10px] font-black text-white/40 uppercase tracking-[0.2em]">{{ $extension }} Document</span>
                                    </div>
                                @endif
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60 group-hover:opacity-0 transition-opacity"></div>
                            </div>

                            <div class="space-y-4">
                                <a href="{{ route('admin.work.view', $work->id) }}" 
                                target="_blank" 
                                class="flex items-center justify-center gap-3 w-full py-5 bg-[#374bfe] text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-blue-900/40 hover:bg-blue-600 hover:scale-[1.02] active:scale-95 transition-all group">
                                    <svg class="w-4 h-4 text-blue-200 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Dokumen
                                </a>

                                <a href="{{ asset('storage/' . $work->file_path) }}" download
                                class="flex items-center justify-center gap-3 w-full py-5 bg-white/5 text-white border border-white/10 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-white/10 hover:scale-[1.02] active:scale-95 transition-all group">
                                    <svg class="w-4 h-4 text-indigo-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download Berkas
                                </a>
                            </div>
                        @else
                            <div class="py-20 flex flex-col items-center justify-center border border-dashed border-white/10 rounded-[2rem] opacity-40">
                                <p class="text-[10px] font-black text-white uppercase tracking-widest">No Attachment Provided</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-[#374bfe] rounded-[2rem] p-8 text-white shadow-xl shadow-blue-200/50 relative overflow-hidden group">
                    <div class="relative z-10">
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-2 text-white">Reviewer Note</p>
                        <p class="text-xs font-bold leading-relaxed">Pastikan mentor <strong>{{ $work->mentor ?? 'terkait' }}</strong> telah meninjau laporan ini secara digital.</p>
                    </div>
                    <svg class="absolute -right-4 -bottom-4 w-24 h-24 text-white/10 group-hover:scale-110 transition-transform duration-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45l8.27 14.3H3.73L12 5.45z"/></svg>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>
@endsection