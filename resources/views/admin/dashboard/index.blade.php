@extends('layouts.admin')

@section('content')
<div class="space-y-8 pb-20 animate-fade-in">
    
    <div class="relative overflow-hidden bg-gradient-to-br from-[#3f3bc2] to-[#5a56e0] rounded-[2.5rem] p-1 shadow-xl shadow-indigo-100">
        <div class="bg-white/10 backdrop-blur-md rounded-[2.4rem] p-6 md:p-8">
            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-8">
                
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="relative group">
                        <div class="absolute -top-2 -left-2 w-12 h-12 bg-yellow-300 rounded-full blur-2xl opacity-40 animate-pulse"></div>
                        <div class="relative bg-white p-5 rounded-[2rem] shadow-xl border border-slate-50">
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-[#374bfe] rounded-lg mb-3 border border-indigo-100/50">
                                <div class="w-1.5 h-1.5 bg-[#374bfe] rounded-full animate-pulse"></div>
                                <span class="text-[9px] font-black uppercase tracking-widest">Administrator</span>
                            </div>
                            <h1 class="text-3xl font-black tracking-tight text-slate-800 leading-none">
                                Hai, <span class="relative inline-block text-[#374bfe]">
                                    {{ explode(' ', auth()->user()->name)[0] }}!
                                    <svg class="absolute -bottom-1 left-0 w-full h-1" viewBox="0 0 100 10" preserveAspectRatio="none">
                                        <path d="M0 5 Q 25 0 50 5 T 100 5" stroke="#FFD60A" stroke-width="8" fill="transparent" stroke-linecap="round"/>
                                    </svg>
                                </span> ✨
                            </h1>
                            <p class="mt-3 text-slate-500 text-xs font-medium italic">
                                "Kerja keras hari ini adalah jembatan sukses masa depan!" 🚀
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <div class="bg-white/20 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/20 flex items-center gap-4 text-white hover:bg-white/30 transition-all">
                            <div class="w-10 h-10 bg-emerald-400 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-indigo-100 uppercase tracking-tighter opacity-80">Sudah Absen</p>
                                <p class="text-xl font-black leading-none">{{ $totalUser - $belumHadir }} Peserta</p>
                            </div>
                        </div>
                        <p class="text-[10px] text-indigo-100 font-bold px-2">
                             🔔 <span class="underline decoration-rose-400 decoration-2">{{ $belumHadir }} orang</span> belum absen pagi ini.
                        </p>
                    </div>
                </div>
                
                <div class="bg-black/20 backdrop-blur-xl px-10 py-6 rounded-[2.5rem] border border-white/10 text-center min-w-[240px] shadow-2xl">
                    <p class="text-[10px] font-black text-indigo-200 uppercase tracking-[0.3em] mb-2 opacity-80">Real-time Clock</p>
                    <h2 id="heroClock" class="text-5xl font-black tracking-tighter tabular-nums text-white leading-none">00:00</h2>
                    <div id="heroDate" class="inline-block px-4 py-1.5 bg-white/10 rounded-full text-[10px] font-bold text-indigo-100 mt-4 uppercase tracking-widest border border-white/5">
                        --:--
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20 blur-3xl"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $cards = [
                ['title' => 'Total Users', 'value' => $totalUser, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'indigo'],
                ['title' => 'Present Today', 'value' => $hadirHariIni, 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'color' => 'emerald'],
                ['title' => 'Not Checked In', 'value' => $belumHadir, 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'rose'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex justify-between items-center">
                <div class="w-14 h-14 bg-{{ $card['color'] }}-50 rounded-2xl flex items-center justify-center text-{{ $card['color'] }}-500 group-hover:bg-{{ $card['color'] }}-500 group-hover:text-white transition-all">
                    <svg class="w-7 h-7 {{ $card['color'] == 'emerald' ? 'animate-pulse' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ $card['title'] }}</span>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter leading-none mt-2 italic group-hover:text-{{ $card['color'] }}-600 transition-colors">{{ $card['value'] }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden transition-all">
        <div class="p-8 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-1.5 h-8 bg-[#374bfe] rounded-full"></div>
                <div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Real-time Attendance</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.25em] mt-1">Live Activity Monitoring</p>
                </div>
            </div>
            <button class="flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-[#374bfe] hover:shadow-lg hover:shadow-blue-200 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2 px-6 pb-6">
                <thead>
                    <tr class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">
                        <th class="px-6 py-4">Participant Identity</th>
                        <th class="px-6 py-4 text-center">Log Time</th>
                        <th class="px-6 py-4 text-center">Duration</th>
                        <th class="px-6 py-4 text-right">Activity Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($attendanceHariIni as $row)
                    <tr class="hover:bg-indigo-50/50 transition-all duration-300 group rounded-2xl">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center font-black text-slate-500 text-xs shadow-sm group-hover:from-[#374bfe] group-hover:to-indigo-400 group-hover:text-white transition-all">
                                    {{ substr($row->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="font-black text-slate-700 text-sm tracking-tight group-hover:text-indigo-600 transition-colors">{{ $row->user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">ID: #{{ str_pad($row->user->id, 4, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center justify-center gap-2">
                                <div class="flex flex-col items-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100 group-hover:bg-white transition-all">
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-tighter mb-0.5">In</span>
                                    <span class="text-xs font-black text-[#374bfe]">{{ \Carbon\Carbon::parse($row->check_in)->format('H:i') }}</span>
                                </div>
                                <div class="w-2 h-px bg-slate-200"></div>
                                <div class="flex flex-col items-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100 group-hover:bg-white transition-all">
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-tighter mb-0.5">Out</span>
                                    <span class="text-xs font-black text-slate-600 italic italic">{{ $row->check_out ? \Carbon\Carbon::parse($row->check_out)->format('H:i') : '--:--' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-900 text-white rounded-lg font-mono font-bold text-[10px] tracking-widest group-hover:bg-indigo-600 transition-colors">
                                {{ $row->durasi ?? '00:00:00' }}
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl {{ $row->check_out ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} font-black text-[9px] uppercase tracking-[0.2em]">
                                <span class="w-1.5 h-1.5 rounded-full {{ $row->check_out ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                                {{ $row->check_out ? 'Completed' : 'Working' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center">
                            <p class="text-xs font-black text-slate-300 uppercase tracking-widest">No activity recorded today</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
</style>

<script>
    function updateDashboardClocks() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        
        if(document.getElementById('heroClock')) document.getElementById('heroClock').textContent = `${h}:${m}`;
        
        const options = { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' };
        if(document.getElementById('heroDate')) document.getElementById('heroDate').textContent = now.toLocaleDateString('en-GB', options);
    }
    setInterval(updateDashboardClocks, 1000);
    updateDashboardClocks();
</script>
@endsection