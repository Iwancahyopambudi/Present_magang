@extends('layouts.admin')

@section('content')
<div class="p-6 md:p-10 animate-fade-in">

    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <nav class="flex items-center text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-3">
                <a href="{{ route('admin.user.index') }}" class="hover:text-[#374bfe] transition-colors">Directory</a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-600">User Identity</span>
            </nav>
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Profile <span class="text-[#374bfe]">Peserta</span>
            </h2>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('admin.user.index') }}" 
               class="px-6 py-3 bg-white border border-slate-100 text-slate-600 rounded-2xl text-[10px] font-black tracking-widest hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                BACK
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-[3rem] p-10 border border-slate-100 shadow-xl shadow-slate-200/50 text-center relative overflow-hidden">
                <div class="absolute top-6 right-6">
                    <span class="px-4 py-1.5 bg-indigo-50 text-[#374bfe] text-[9px] font-black uppercase tracking-widest rounded-full border border-indigo-100 shadow-sm">
                        {{ $user->role }}
                    </span>
                </div>

                <div class="relative inline-block mb-6 mt-4">
                    <div class="w-40 h-40 bg-slate-100 rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl mx-auto">
                        @if($user->foto_user)
                            <img src="{{ asset('storage/'.$user->foto_user) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-5xl">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                </div>

                <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase italic leading-tight">{{ $user->name }}</h3>
                <p class="text-xs font-bold text-slate-400 mt-2">{{ $user->email }}</p>
                
                <div class="mt-8 pt-8 border-t border-slate-50 grid grid-cols-2 gap-4 text-left">
                    <div>
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">User ID</p>
                        <p class="text-[11px] font-black text-slate-700 uppercase">#USR-{{ $user->id }}</p>
                    </div>
                    <div>
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Registered</p>
                        <p class="text-[11px] font-black text-slate-700 uppercase">{{ $user->created_at->format('d/m/y') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-blue-900/20">
                <div class="relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-50 mb-3 italic">Account Action</p>
                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user secara permanen?')">
                        @csrf @method('DELETE')
                        <button class="w-full py-4 bg-rose-500 hover:bg-rose-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all shadow-lg shadow-rose-900/40">
                            TERMINATE ACCESS
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-[3rem] p-8 md:p-12 border border-slate-100 shadow-xl shadow-slate-200/50">
                
                <div class="mb-12">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-slate-50 text-[#374bfe] rounded-xl flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                        <h4 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-800">Academic Background</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                        <div class="space-y-1 border-b border-slate-50 pb-4">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Asal Sekolah / Kampus</label>
                            <p class="text-sm font-bold text-slate-700 italic uppercase">{{ $user->sekolah ?? '—' }}</p>
                        </div>
                        <div class="space-y-1 border-b border-slate-50 pb-4">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Jurusan</label>
                            <p class="text-sm font-bold text-slate-700 italic uppercase">{{ $user->jurusan ?? '—' }}</p>
                        </div>
                        <div class="space-y-1 border-b border-slate-50 pb-4">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Program Studi (Prodi)</label>
                            <p class="text-sm font-bold text-slate-700 italic uppercase">{{ $user->prodi ?? '—' }}</p>
                        </div>
                        <div class="space-y-1 border-b border-slate-50 pb-4">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Semester Aktif</label>
                            <span class="text-sm font-medium text-slate-700">
                                {{ $user->semester ?? '0' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-slate-50 text-slate-500 rounded-xl flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h4 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-800">Primary Residence</h4>
                    </div>
                    <div class="bg-slate-50 rounded-[2rem] p-8 border border-slate-100 relative overflow-hidden group">
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-4">Alamat Lengkap</label>
                        <p class="text-slate-600 font-bold leading-relaxed italic relative z-10">
                            "{{ $user->alamat ?? 'Alamat belum dilengkapi dalam sistem database.' }}"
                        </p>
                        <svg class="absolute -right-6 -bottom-6 w-32 h-32 text-slate-200/50 rotate-12 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    </div>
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