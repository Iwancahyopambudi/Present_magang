@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fade-in">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Dokumen <span class="text-[#374bfe]">Report</span>
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest opacity-70">Monitoring Daily Internship Activity</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm flex items-center gap-2">
                <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">{{ $dokumens->total() }} Total Berkas</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-5">Pemilik Dokumen</th>
                        <th class="px-6 py-5">Informasi Judul</th>
                        <th class="px-6 py-5 text-center">Tanggal Unggah</th>
                        <th class="px-8 py-5 text-right">Manajemen Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($dokumens as $dokumen)
                    <tr class="group hover:bg-indigo-50/30 transition-all duration-300">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4 group/user">
                                <div class="relative">
                                    <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-200 rounded-[1.25rem] overflow-hidden flex items-center justify-center border-2 border-white shadow-sm transition-all duration-500 group-hover/user:rotate-3 group-hover/user:scale-105">
                                        @if($dokumen->user->foto_user)
                                            <img src="{{ asset('storage/' . $dokumen->user->foto_user) }}" 
                                                alt="{{ $dokumen->user->name }}" 
                                                class="w-full h-full object-cover">
                                        @else
                                            <span class="text-slate-400 font-black text-sm uppercase tracking-tighter">
                                                {{ strtoupper(substr($dokumen->user->name, 0, 2)) }}
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                        <div class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col">
                                    <p class="font-black text-slate-800 text-[13px] tracking-tight leading-none mb-1.5 group-hover/user:text-[#374bfe] transition-colors uppercase">
                                        {{ $dokumen->user->name }}
                                    </p>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.15em] bg-slate-100/80 px-2 py-0.5 rounded-md border border-slate-200/50">
                                            {{ $dokumen->user->role ?? 'PESERTA' }}
                                        </span>
                                        <span class="text-[9px] font-bold text-emerald-500 uppercase tracking-tighter italic">
                                            Verified
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-5">
                            <div class="flex items-center gap-2">
                                <div class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2-2z"/></svg>
                                </div>
                                <p class="font-bold text-slate-600 text-xs tracking-tight group-hover:text-indigo-600 transition-colors">{{ $dokumen->name }}</p>
                            </div>
                        </td>

                        <td class="px-6 py-5 text-center">
                            <div class="inline-flex flex-col px-3 py-1 bg-slate-50 rounded-xl border border-slate-100 group-hover:bg-white transition-all">
                                <span class="text-xs font-black text-slate-700 leading-none mb-1">{{ $dokumen->created_at->format('d M') }}</span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $dokumen->created_at->format('Y') }}</span>
                            </div>
                        </td>

                        <td class="px-8 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.dokumen.preview', $dokumen->id) }}" 
                                   target="_blank"
                                   class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-300 shadow-sm border border-indigo-100" 
                                   title="Preview Berkas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                <a href="{{ route('admin.dokumen.download', $dokumen->id) }}" 
                                   class="p-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all duration-300 shadow-sm border border-emerald-100"
                                   title="Download Berkas">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                </a>

                                <form action="{{ route('admin.dokumen.destroy', $dokumen->id) }}" 
                                      method="POST" 
                                      class="inline" 
                                      onsubmit="return confirm('Hapus dokumen ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white transition-all duration-300 shadow-sm border border-rose-100"
                                            title="Hapus Berkas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="text-xs font-black text-slate-300 uppercase tracking-widest">Belum ada dokumen yang diunggah</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-8 bg-slate-50/50 border-t border-slate-50">
            {{ $dokumens->links() }}
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
    
    /* Customizing Laravel Pagination Style to be cleaner */
    .pagination { display: flex; gap: 0.5rem; }
    .page-item .page-link { border-radius: 0.75rem; border: none; padding: 0.5rem 1rem; font-weight: 800; font-size: 0.75rem; color: #64748b; }
    .page-item.active .page-link { background-color: #374bfe; color: white; shadow: 0 4px 12px rgba(55, 75, 254, 0.2); }
</style>
@endsection