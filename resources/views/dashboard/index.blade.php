@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-800 italic">DASHBOARD</h1>
        <p class="text-slate-500 font-medium">Selamat datang kembali, <span class="text-[#3f3bc2] font-bold">{{ auth()->user()->name }}</span> 👋</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] text-6xl opacity-40 group-hover:scale-110 transition duration-500">🕒</div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Attendance</p>
            <h2 class="text-4xl font-black text-slate-800">{{ $totalAttendance }}</h2>
            <div class="mt-4 flex items-center text-[10px] font-bold text-emerald-500 bg-emerald-50 w-fit px-2 py-1 rounded-lg">
                <span>AKTIF</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] text-6xl opacity-40 group-hover:scale-110 transition duration-500">💼</div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Work</p>
            <h2 class="text-4xl font-black text-slate-800">{{ $totalWork }}</h2>
            <div class="mt-4 flex items-center text-[10px] font-bold text-blue-500 bg-blue-50 w-fit px-2 py-1 rounded-lg">
                <span>PROGRESS</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] text-6xl opacity-40 group-hover:scale-110 transition duration-500">📂</div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Dokumen</p>
            <h2 class="text-4xl font-black text-slate-800">{{ $totalDokumen }}</h2>
            <div class="mt-4 flex items-center text-[10px] font-bold text-orange-500 bg-orange-50 w-fit px-2 py-1 rounded-lg">
                <span>TERSIMPAN</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-[-10px] top-[-10px] text-6xl opacity-40 group-hover:scale-110 transition duration-500">🏆</div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Sertifikat</p>
            @if($totalSertifikat > 0)
                <h2 class="text-4xl font-black text-slate-800">{{ $totalSertifikat }}</h2>
                <div class="mt-4 flex items-center text-[10px] font-bold text-purple-500 bg-purple-50 w-fit px-2 py-1 rounded-lg">
                    <span>TERSEDIA</span>
                </div>
            @else
                <h2 class="text-xl font-bold text-slate-300 mt-2 italic">Belum Tersedia</h2>
                <div class="mt-4 flex items-center text-[10px] font-bold text-slate-400 bg-slate-100 w-fit px-2 py-1 rounded-lg">
                    <span>KOSONG</span>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-black text-slate-800 italic uppercase tracking-tighter">Statistik Pekerjaan</h3>
                <span class="text-[10px] font-bold text-[#3f3bc2] bg-indigo-50 px-3 py-1 rounded-full uppercase">7 Hari Terakhir</span>
            </div>
            <div class="h-[300px]">
                <canvas id="workChart"></canvas>
            </div>
        </div>

        <div class="bg-[#07C4F7] p-8 rounded-[2rem] shadow-xl shadow-indigo-200 text-white flex flex-col justify-between">
            <div>
                <h3 class="text-2xl font-black italic mb-4">MAGANG_KU</h3>
                <p class="text-indigo-100 text-sm leading-relaxed">Terus tingkatkan performa magang Anda. Pastikan setiap tugas tercatat dengan detail dan mentor memberikan feedback tepat waktu.</p>
            </div>
            <div class="mt-10">
                <div class="text-sm font-bold text-indigo-200 uppercase tracking-[0.2em] mb-1">Status Hari Ini</div>
                <div class="text-3xl font-black tracking-tighter">MENGHEBAT 🚀</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('workChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Jumlah Pekerjaan',
                data: [2, 5, 3, 8, 4, 0, 0], // Ganti dengan data asli dari controller jika ada
                borderColor: '#3f3bc2',
                backgroundColor: 'rgba(63, 59, 194, 0.1)',
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3f3bc2',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: { font: { weight: 'bold' } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: 'bold' } }
                }
            }
        }
    });
</script>
@endsection