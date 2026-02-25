@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fade-in">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                User <span class="text-[#374bfe]">Management</span>
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest opacity-70 italic">Control and monitoring system access</p>
        </div>

        <div class="flex items-center gap-4 bg-white p-3 pr-6 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 bg-gradient-to-tr from-[#374bfe] to-indigo-400 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Registered Members</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <p class="text-2xl font-black text-slate-800 leading-none">{{ $users->total() }}</p>
                    <p class="text-[10px] font-bold text-[#374bfe] uppercase">Accounts</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-500 text-white rounded-2xl flex items-center justify-between shadow-xl shadow-emerald-100 animate-bounce-subtle">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-bold text-xs">✓</div>
                <p class="font-black text-[10px] uppercase tracking-[0.2em]">{{ session('success') }}</p>
            </div>
            <button class="opacity-50 hover:opacity-100 transition-opacity" onclick="this.parentElement.remove()">✕</button>
        </div>
    @endif

    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden group/card transition-all duration-500 hover:shadow-2xl hover:shadow-indigo-900/10">
        <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/50">
                <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] pl-12">Identification</th>
                <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Email Address</th>
                <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Institution</th>
                <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">System Role</th>
                <th class="p-8 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right pr-12">Control</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($users as $user)
            <tr class="group hover:bg-[#374bfe]/[0.02] transition-all duration-300">
                <td class="p-8 pl-12">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-gradient-to-br from-slate-100 to-slate-200 rounded-[1.25rem] overflow-hidden flex items-center justify-center border-2 border-white shadow-sm group-hover:rotate-6 transition-all duration-500">
                            @if($user->foto_user)
                                <img src="{{ asset('storage/' . $user->foto_user) }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-slate-600 font-black text-sm uppercase">{{ substr($user->name, 0, 2) }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-800 leading-none tracking-tight group-hover:text-[#374bfe] transition-colors uppercase">{{ $user->name }}</p>
                            <p class="text-[9px] font-black text-slate-400 uppercase mt-2 tracking-widest flex items-center gap-2">
                                <span class="w-1 h-1 bg-emerald-500 rounded-full"></span>
                                ID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                    </div>
                </td>

                <td class="p-8">
                    <span class="text-[13px] font-bold text-slate-600 tracking-tight group-hover:text-slate-900 transition-colors">
                        {{ $user->email }}
                    </span>
                </td>

                <td class="p-8">
                    <p class="text-[11px] font-black text-slate-700 uppercase italic tracking-tight">
                        {{ $user->sekolah ?? 'No Institution' }}
                    </p>
                </td>

                <td class="p-8 text-center">
                    @php
                        $roleClasses = [
                            'admin' => 'bg-rose-50 text-rose-600 border-rose-100',
                            'mentor' => 'bg-amber-50 text-amber-600 border-amber-100',
                            'user' => 'bg-indigo-50 text-[#374bfe] border-indigo-100',
                        ];
                        $currentClass = $roleClasses[strtolower($user->role)] ?? 'bg-slate-50 text-slate-600 border-slate-100';
                    @endphp
                    <span class="px-4 py-1.5 {{ $currentClass }} text-[9px] font-black uppercase tracking-[0.15em] rounded-full border shadow-sm">
                        {{ $user->role }}
                    </span>
                </td>

                <td class="p-8 text-right pr-12">
                    <div class="flex justify-end items-center gap-3">
                        <a href="{{ route('admin.user.show', $user->id) }}" 
                        class="group/btn relative flex items-center justify-center w-11 h-11 bg-slate-50 text-slate-400 rounded-2xl hover:bg-[#374bfe] hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="absolute -top-10 scale-0 group-hover/btn:scale-100 bg-slate-800 text-white text-[9px] font-black px-2 py-1 rounded-md transition-all">VIEW PROFILE</span>
                        </a>

                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Terminate this account permanently?')">
                            @csrf
                            @method('DELETE')
                            <button class="w-11 h-11 flex items-center justify-center text-slate-200 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all duration-300 group/del">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-20 text-center">
                    <div class="flex flex-col items-center opacity-30">
                        <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em]">No personnel detected</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
        </div>
    </div>

    <div class="mt-10 px-6">
        {{ $users->links() }}
    </div>

</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .animate-bounce-subtle { animation: bounce-subtle 3s ease-in-out infinite; }
</style>
@endsection