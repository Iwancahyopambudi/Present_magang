@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Work <span class="text-[#374bfe]">Report</span>
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest opacity-70">Monitoring Daily Internship Activity</p>
        </div>

        <div class="flex items-center gap-4 bg-white p-3 pr-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-gradient-to-tr from-[#374bfe] to-indigo-400 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Total Submission</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <p class="text-2xl font-black text-slate-800 leading-none">{{ $works->total() }}</p>
                    <p class="text-[10px] font-bold text-emerald-500 uppercase">Reports</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-500 text-white rounded-2xl flex items-center justify-between shadow-xl shadow-emerald-100 animate-bounce-subtle">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-bold">✓</div>
                <p class="font-black text-xs uppercase tracking-widest">{{ session('success') }}</p>
            </div>
            <button class="opacity-50 hover:opacity-100 transition-opacity">✕</button>
        </div>
    @endif

    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden group/card transition-all duration-500 hover:shadow-2xl hover:shadow-indigo-900/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] pl-12">Internship Identity</th>
                        <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Activity Brief</th>
                        <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Assigned Mentor</th>
                        <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Timeline</th>
                        <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right pr-12">Action Control</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($works as $work)
                    <tr class="group hover:bg-[#374bfe]/[0.02] transition-all duration-300">
                        <td class="p-8 pl-12">
                            <div class="flex items-center gap-5">
                                <div class="relative flex-shrink-0">
                                    <div class="w-14 h-14 bg-gradient-to-br from-slate-50 to-slate-200 rounded-[1.25rem] overflow-hidden flex items-center justify-center border-2 border-white shadow-sm transition-all duration-500 group-hover/user:rotate-3 group-hover/user:scale-105">
                                        @if($work->user->foto_user)
                                            <img src="{{ asset('storage/' . $work->user->foto_user) }}" 
                                                alt="{{ $work->user->name }}" 
                                                class="w-full h-full object-cover">
                                        @else
                                            <span class="text-slate-400 font-black text-sm uppercase tracking-tighter">
                                                {{ strtoupper(substr($work->user->name, 0, 2)) }}
                                            </span>
                                        @endif
                                        <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white shadow-sm"></span>
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 leading-none tracking-tight group-hover:text-[#374bfe] transition-colors">{{ $work->user->name }}</p>
                                    <p class="text-[9px] font-black text-slate-400 uppercase mt-2 tracking-widest flex items-center gap-2">
                                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                        Intern ID: #{{ str_pad($work->user->id, 4, '0', STR_PAD_LEFT) }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="p-8">
                            <div class="max-w-[280px] space-y-2">
                                <p class="text-sm font-bold text-slate-600 line-clamp-1 group-hover:text-slate-900 transition-colors tracking-tight">
                                    {{ $work->title }}
                                </p>
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-0.5 bg-indigo-50 text-[#374bfe] text-[9px] font-black uppercase tracking-tighter rounded-md border border-indigo-100">
                                        {{ $work->category ?? 'Task' }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="p-8">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600 border border-amber-100 group-hover:bg-amber-500 group-hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-slate-700 leading-none tracking-tight uppercase">{{ $work->mentor ?? 'Unassigned' }}</p>
                                    <p class="text-[9px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">Technical Supervisor</p>
                                </div>
                            </div>
                        </td>

                        <td class="p-8 text-center">
                            <div class="inline-flex flex-col items-center">
                                <span class="text-[11px] font-black text-slate-700 bg-slate-100 px-4 py-1.5 rounded-full group-hover:bg-[#374bfe] group-hover:text-white transition-all duration-300">
                                    {{ $work->created_at->format('d M, Y') }}
                                </span>
                                <span class="text-[9px] font-bold text-slate-400 mt-2 uppercase tracking-widest">{{ $work->created_at->diffForHumans() }}</span>
                            </div>
                        </td>

                        <td class="p-8 text-right pr-12">
                            <div class="flex justify-end items-center gap-3">
                                <a href="{{ route('admin.work.show', $work->id) }}" 
                                   class="group/btn relative flex items-center justify-center w-11 h-11 bg-slate-50 text-slate-400 rounded-2xl hover:bg-[#374bfe] hover:text-white transition-all duration-300 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span class="absolute -top-10 scale-0 group-hover/btn:scale-100 bg-slate-800 text-white text-[9px] font-black px-2 py-1 rounded-md transition-all">VIEW</span>
                                </a>

                                <form action="{{ route('admin.work.destroy', $work->id) }}" method="POST" class="inline" onsubmit="return confirm('Archive this record permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-11 h-11 flex items-center justify-center text-slate-300 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-20 text-center">
                            <div class="flex flex-col items-center opacity-30">
                                <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-xs font-black uppercase tracking-[0.3em]">No Intelligence Collected Yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-10 px-6">
        {{ $works->links() }}
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    .animate-fade-in { animation: fade-in 0.8s ease-out forwards; }
    .animate-bounce-subtle { animation: bounce-subtle 3s ease-in-out infinite; }
</style>
@endsection