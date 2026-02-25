@extends('layouts.admin')

@section('content')

<div class="space-y-6 animate-fade-in">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Present <span class="text-[#374bfe]">Report</span>
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest opacity-70">Monitoring Daily Internship Activity</p>
        </div>
        {{-- EXPORT BUTTON --}}
        <a href="{{ route('admin.attendance.export', ['date' => request('date')]) }}"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-xl font-bold text-[11px] uppercase tracking-[0.2em] shadow-lg shadow-emerald-200 hover:shadow-emerald-300 hover:-translate-y-0.5 transition-all duration-300 active:scale-95 group">
            
            <svg class="w-4 h-4 group-hover:bounce transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>

            <span>Export Data</span>
        </a>
    </div>

    {{-- FILTER --}}
    <form method="GET" class="mb-6 flex gap-3 items-center">
        <input type="date" name="date" value="{{ request('date') }}"
            class="border rounded-lg px-3 py-2">

        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
            Filter
        </button>

        @if(request('date'))
            <a href="{{ route('admin.attendance.index') }}"
               class="text-sm text-gray-500 hover:underline">
                Reset
            </a>
        @endif
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-xl shadow border overflow-x-auto">
        <table class="w-full text-left">

            <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center">Check In</th>
                    <th class="p-4 text-center">Check Out</th>
                    <th class="p-4 text-center">Durasi</th>
                    <th class="p-4 text-right">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y">

            @forelse($attendances as $row)
                <tr>
                    <td class="p-4">
                        {{ $row->user->name }}
                    </td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($row->check_in)->format('d M Y') }}
                    </td>

                    <td class="p-4 text-center">
                        {{ \Carbon\Carbon::parse($row->check_in)->format('H:i') }}
                    </td>

                    <td class="p-4 text-center">
                        {{ $row->check_out 
                            ? \Carbon\Carbon::parse($row->check_out)->format('H:i') 
                            : '--:--' }}
                    </td>

                    <td class="p-4 text-center">
                        <div class="inline-flex items-center group/duration">
                            <span class="text-sm font-black text-slate-800 tracking-tighter group-hover:text-[#374bfe] transition-colors">
                                {{ (int)$row->durasi ?? 0 }}
                            </span>
                            <span class="ml-1 text-[9px] font-black text-slate-400 uppercase tracking-widest group-hover:text-indigo-300 transition-colors">
                                 /Jam
                            </span>
                        </div>
                    </td>

                    <td class="p-4 text-right">
                        @if($row->check_out)
                            <span class="text-emerald-600 font-bold">Done</span>
                        @else
                            <span class="text-orange-500 font-bold">In Proces</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-slate-400">
                        Tidak ada data attendance
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $attendances->withQueryString()->links() }}
    </div>

</div>

@endsection