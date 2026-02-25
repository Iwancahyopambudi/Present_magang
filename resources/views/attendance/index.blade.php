@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 px-2">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                Absensi Kehadiran
            </h1>
            <p class="text-slate-500" id="current-date-display">Memuat tanggal...</p>
        </div>

        <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-200 flex flex-col items-center md:items-end">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">
                Waktu Saat Ini
            </span>
            <span id="digital-clock-display"
                  class="text-3xl font-mono font-bold text-[#3f3bc2] leading-none">
                00:00:00
            </span>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success') || session('error'))
        <div id="flash-message" 
            class="fixed top-5 right-5 z-[100] transform transition-all duration-500 ease-in-out translate-y-0 opacity-100 mb-6 min-w-[320px] p-4 
            {{ session('success') 
                ? 'bg-white border-emerald-500 text-emerald-700 shadow-[0_10px_30px_rgba(16,185,129,0.1)]' 
                : 'bg-white border-rose-500 text-rose-700 shadow-[0_10px_30px_rgba(244,63,94,0.1)]' }} 
            border-l-4 rounded-xl flex items-center gap-3">
            
            <div class="{{ session('success') ? 'text-emerald-500' : 'text-rose-500' }}">
                @if(session('success'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @endif
            </div>

            <div class="flex-1">
                <p class="font-bold text-xs uppercase tracking-widest opacity-60 mb-0.5">
                    {{ session('success') ? 'Berhasil' : 'Peringatan' }}
                </p>
                <p class="font-bold text-sm leading-tight">
                    {{ session('success') ?? session('error') }}
                </p>
            </div>

            <div class="absolute bottom-0 left-0 h-1 bg-current opacity-20 transition-all duration-[3000ms] ease-linear w-full" id="flash-progress"></div>
        </div>
    @endif


    {{-- STATUS HARI INI --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">

        <div class="bg-white rounded-3xl shadow-lg border p-8">
            <h3 class="font-bold mb-6">Status Hari Ini</h3>

            <div class="space-y-4">

                <div class="flex justify-between bg-slate-50 p-4 rounded-xl">
                    <span class="text-sm font-bold">Check in</span>
                    <span>
                        {{ $attendanceToday?->check_in ?? '--:--' }}
                    </span>
                </div>

                <div class="flex justify-between bg-slate-50 p-4 rounded-xl">
                    <span class="text-sm font-bold">Check out</span>
                    <span>
                        {{ $attendanceToday?->check_out ?? '--:--' }}
                    </span>
                </div>

                <div class="flex justify-between bg-indigo-50 p-4 rounded-xl">
                    <span class="text-sm font-bold text-indigo-700">
                        Total Durasi
                    </span>
                    <span class="font-bold text-indigo-700">
                        {{ $attendanceToday?->durasi ?? '00:00:00' }}
                    </span>
                </div>

            </div>
        </div>


        {{-- BUTTON CHECKIN / CHECKOUT --}}
        <div class="bg-white rounded-3xl shadow-lg border p-8 flex items-center justify-center">

            @if(!$attendanceToday)
                <form method="POST" action="{{ route('attendance.checkin') }}">
                    @csrf
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-2xl transition">
                        CHECK IN
                    </button>
                </form>

            @elseif(!$attendanceToday->check_out)
                <form method="POST" action="{{ route('attendance.checkout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-slate-900 hover:bg-rose-600 text-white font-bold py-4 px-10 rounded-2xl transition">
                        CHECK OUT
                    </button>
                </form>

            @else
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-100 animate-bounce">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    
                    <h4 class="text-xl font-black text-slate-800 mb-2 uppercase tracking-tight">Luar Biasa!</h4>
                    
                    <div class="max-w-[250px] mx-auto">
                        <p class="text-sm text-slate-500 leading-relaxed italic">
                            "Kerja keras hari ini adalah kunci sukses masa depan. Istirahatlah, esok kita jemput keberhasilan yang lebih besar!"
                        </p>
                    </div>

                    <div class="mt-4 inline-block px-4 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase rounded-full border border-emerald-100">
                        Presensi Hari Ini Lengkap
                    </div>
                </div>
            @endif

        </div>

    </div>


    {{-- RIWAYAT --}}
    <div class="bg-white rounded-3xl shadow-lg border p-8">

        <h3 class="font-bold mb-6">Riwayat Presensi</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 text-xs uppercase text-slate-400">
                        <th class="p-4">Tanggal</th>
                        <th class="p-4 text-center">Masuk</th>
                        <th class="p-4 text-center">Keluar</th>
                        <th class="p-4 text-center">Durasi</th>
                        <th class="p-4 text-right">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                @forelse($attendances ?? [] as $row)
                    <tr>

                        <!-- TANGGAL (ambil dari check_in biar konsisten) -->
                        <td class="p-4">
                            {{ \Carbon\Carbon::parse($row->check_in)->format('d M Y') }}
                        </td>

                        <!-- JAM MASUK -->
                        <td class="p-4 text-center">
                            {{ $row->check_in 
                                ? \Carbon\Carbon::parse($row->check_in)->format('H:i') 
                                : '--:--' }}
                        </td>

                        <!-- JAM KELUAR -->
                        <td class="p-4 text-center">
                            {{ $row->check_out 
                                ? \Carbon\Carbon::parse($row->check_out)->format('H:i') 
                                : '--:--' }}
                        </td>

                        <!-- DURASI -->
                        <td class="p-4 text-center">
                            {{ $row->durasi ?? '00:00:00' }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-4 text-right">
                            @if($row->check_out)
                                <span class="text-emerald-500 font-bold">
                                    Success
                                </span>
                            @else
                                <span class="text-orange-500 font-bold">
                                    Proses
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400">
                            Belum ada data presensi.
                        </td>
                    </tr>
                @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

{{-- notifikasi Check in & Check Out --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const flash = document.getElementById('flash-message');
        const progress = document.getElementById('flash-progress');

        if (flash) {
            // Jalankan animasi progress bar
            setTimeout(() => {
                if(progress) progress.style.width = '0%';
            }, 100);

            // Sembunyikan setelah 3 detik
            setTimeout(() => {
                // Efek keluar: geser ke kanan dan menghilang
                flash.classList.add('translate-x-full', 'opacity-0');
                
                // Hapus elemen dari DOM setelah animasi selesai
                setTimeout(() => {
                    flash.remove();
                }, 500);
            }, 3000);
        }
    });
</script>

{{-- JAM DIGITAL --}}
<script>
function updateDigitalClock() {
    const now = new Date();
    const clock = document.getElementById('digital-clock-display');
    const date = document.getElementById('current-date-display');

    if(clock && date) {
        clock.innerText = now.toLocaleTimeString('id-ID', { hour12:false });
        date.innerText = now.toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    }
}
setInterval(updateDigitalClock, 1000);
updateDigitalClock();
</script>

@endsection