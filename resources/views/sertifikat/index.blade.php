@extends('layouts.app')

@section('content')
<div class="p-6 md:p-10">
    
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Sertifikat Saya</h2>
        <p class="text-sm text-slate-500 mt-1 font-medium">Apresiasi atas dedikasi dan kontribusi Anda selama masa magang.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($sertifikats as $sertifikat)
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden">
                <div class="h-3 bg-[#374bfe]"></div>
                <div class="p-8">
                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-[#374bfe] mb-6 group-hover:rotate-12 transition-transform">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>

                    <div class="mb-8">
                        <p class="text-[10px] font-black text-[#374bfe] uppercase tracking-[0.2em] mb-1">Official Certificate</p>
                        <h3 class="text-xl font-black text-slate-800 leading-tight group-hover:text-[#374bfe] transition-colors">
                            {{ $sertifikat->title }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-3 font-bold uppercase tracking-tighter">
                            Diterbitkan: {{ $sertifikat->created_at->format('d F Y') }}
                        </p>
                    </div>

                    <div class="h-px bg-slate-100 w-full mb-8"></div>

                    <div class="flex items-center gap-3">
                        <a href="{{ asset('storage/' . $sertifikat->file_path) }}" target="_blank" 
                           class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-slate-50 text-slate-600 rounded-2xl text-[11px] font-black uppercase tracking-widest hover:bg-slate-100 transition-all">
                            Lihat
                        </a>

                        <a href="{{ route('sertifikat.download', $sertifikat->id) }}" 
                           class="flex-1 flex items-center justify-center gap-2 py-3.5 bg-[#374bfe] text-white rounded-2xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-blue-100 hover:shadow-xl hover:scale-[1.03] active:scale-95 transition-all">
                            Unduh
                        </a>
                    </div>
                </div>
            </div>
        @empty
            {{-- TAMPILAN CARD SAAT KOSONG --}}
            <div class="relative bg-white rounded-[2.5rem] border border-dashed border-slate-200 overflow-hidden">
                <div class="h-3 bg-slate-100"></div>
                <div class="p-8 flex flex-col items-center justify-center text-center min-h-[300px]">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl mb-4 grayscale">
                        🏆
                    </div>
                    <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest leading-tight">
                        Certificate saat ini<br>belum tersedia
                    </h3>
                    <p class="text-[10px] text-slate-300 mt-4 font-bold uppercase tracking-tighter">
                        Hubungi Admin jika Anda telah menyelesaikan program
                    </p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection