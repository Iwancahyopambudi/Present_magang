@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div class="space-y-1">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Certificate <span class="text-[#374bfe]">Internship</span>
            </h2>
            <p class="text-xs text-slate-500 font-bold uppercase tracking-widest opacity-70">Monitoring Daily Internship Activity</p>
        </div>
        
        <button @click="showUpload = !showUpload" 
            class="flex items-center gap-2 px-6 py-3.5 bg-[#374bfe] text-white rounded-2xl text-xs font-black shadow-xl shadow-blue-200 hover:scale-105 active:scale-95 transition-all">
            <template x-if="!showUpload">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    TAMBAH SERTIFIKAT
                </div>
            </template>
            <template x-if="showUpload">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    BATALKAN
                </div>
            </template>
        </button>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-fade-in shadow-sm">
            <span class="flex-shrink-0 w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center text-sm font-bold">✓</span>
            <p class="font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-8 p-5 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <span class="flex-shrink-0 w-6 h-6 bg-rose-500 text-white rounded-md flex items-center justify-center text-xs font-bold">!</span>
                <p class="font-black text-xs uppercase tracking-widest">Terjadi Kesalahan</p>
            </div>
            <ul class="list-disc list-inside text-sm font-medium opacity-80 pl-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div x-show="showUpload" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-2xl shadow-blue-900/5 mb-10 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 p-8 opacity-5">
            <svg class="w-32 h-32 text-[#374bfe]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45l8.27 14.3H3.73L12 5.45z"/></svg>
        </div>

        <form method="POST" action="{{ route('admin.sertifikat.store') }}" enctype="multipart/form-data" class="relative z-10">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Pilih Peserta Magang</label>
                    <div class="relative">
                        <select name="user_id" required class="w-full bg-slate-50 border-2 border-transparent focus:border-[#374bfe] focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none transition-all appearance-none">
                            <option value="">-- Cari Nama Peserta --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Judul Sertifikat</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Contoh: Excellence in Web Development"
                           class="w-full bg-slate-50 border-2 border-transparent focus:border-[#374bfe] focus:bg-white rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none transition-all">
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Berkas Sertifikat</label>
                    <div class="relative group">
                        <input type="file" name="file_path" required 
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 group-hover:border-[#374bfe] group-hover:bg-blue-50/50 rounded-[1.5rem] py-10 flex flex-col items-center justify-center transition-all">
                            <div class="w-12 h-12 bg-white shadow-sm rounded-xl flex items-center justify-center text-[#374bfe] mb-3 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-600">Klik atau seret file ke sini</p>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-tighter">PDF, JPG, PNG (Max 2MB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-[#374bfe] text-white rounded-2xl text-xs font-black shadow-lg shadow-blue-200 hover:shadow-2xl transition-all">
                    UNGGAH SEKARANG
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest pl-10">Penerima Sertifikat</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Detail Dokumen</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Tgl Upload</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right pr-10">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($sertifikats as $sertifikat)
                    <tr class="group hover:bg-slate-50/80 transition-all">
                        <td class="p-6 pl-10">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-slate-100 to-slate-200 rounded-[1.25rem] overflow-hidden flex items-center justify-center border-2 border-white shadow-sm group-hover:rotate-6 transition-all duration-500">
                                    @if($user->foto_user)
                                        <img src="{{ asset('storage/' . $user->foto_user) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-slate-600 font-black text-sm uppercase">{{ substr($user->name, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-700 leading-none group-hover:text-[#374bfe] transition-colors">{{ $sertifikat->user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 tracking-tighter">Peserta Magang</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-600 truncate max-w-[200px]">{{ $sertifikat->title }}</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] font-black text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded uppercase tracking-tighter">Verified</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-center">
                            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">{{ $sertifikat->created_at->format('d/m/Y') }}</span>
                        </td>
                        <td class="p-6 text-right pr-10">
                            <div class="flex justify-end items-center gap-3">
                                <a href="{{ asset('storage/'.$sertifikat->file_path) }}" target="_blank" 
                                   class="p-2.5 bg-slate-100 text-slate-500 rounded-xl hover:bg-[#374bfe] hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                
                                <form action="{{ route('admin.sertifikat.destroy', $sertifikat->id) }}" method="POST" onsubmit="return confirm('Hapus sertifikat ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2.5 bg-rose-50 text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center text-slate-200 mb-4">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest">Belum Ada Data Sertifikat</h3>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        {{ $sertifikats->links() }}
    </div>

</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.5s ease-out forwards;
    }
</style>
@endsection