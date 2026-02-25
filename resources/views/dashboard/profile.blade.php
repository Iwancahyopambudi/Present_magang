@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 animate-fade-in">

    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">
                Edit <span class="text-[#374bfe]">Profile</span>
            </h2>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] opacity-80">Perbarui identitas dan informasi akademik Anda</p>
        </div>
        <a href="{{ route('dashboard.profile') }}" class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-[#374bfe] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Batal & Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-500 text-white rounded-[2rem] flex items-center gap-3 shadow-xl shadow-emerald-200/50">
            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-bold">✓</div>
            <p class="font-black text-[10px] uppercase tracking-widest">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        @csrf

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-[3rem] p-10 border border-slate-100 shadow-xl shadow-slate-200/50 text-center">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] block mb-8">Pas Foto Profil</label>
                
                <div class="relative inline-block group">
                    <div class="w-40 h-40 bg-slate-100 rounded-[2.5rem] overflow-hidden border-4 border-white shadow-2xl transition-transform group-hover:scale-[1.02] duration-500">
                        @if($user->foto_user)
                            <img id="preview" src="{{ asset('storage/' . $user->foto_user) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300 font-black text-4xl uppercase">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <label for="foto_user" class="absolute -bottom-2 -right-2 w-12 h-12 bg-[#374bfe] text-white rounded-2xl flex items-center justify-center cursor-pointer hover:bg-slate-800 transition-all shadow-xl shadow-blue-200 group-hover:rotate-12">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </label>
                    <input type="file" name="foto_user" id="foto_user" class="hidden" onchange="previewImage(event)">
                </div>

                <p class="mt-8 text-[9px] font-bold text-slate-400 leading-relaxed uppercase tracking-widest px-4">
                    Gunakan foto formal. Format JPG, PNG max 2MB.
                </p>
            </div>

            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group shadow-2xl shadow-blue-900/20">
                <div class="relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-50 mb-2">Keamanan Data</p>
                    <p class="text-xs font-bold leading-relaxed opacity-90 italic">Seluruh perubahan data akan divalidasi oleh sistem admin secara berkala.</p>
                </div>
                <svg class="absolute -right-6 -bottom-6 w-24 h-24 text-white/5 rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45l8.27 14.3H3.73L12 5.45z"/></svg>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-[3rem] p-8 md:p-12 border border-slate-100 shadow-xl shadow-slate-200/50">
                
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-8">
                        <span class="w-8 h-1 bg-[#374bfe] rounded-full"></span>
                        <h3 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-800">Informasi Pribadi</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>

                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-8">
                        <span class="w-8 h-1 bg-[#374bfe] rounded-full"></span>
                        <h3 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-800">Instansi & Akademik</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Asal Sekolah/Kampus</label>
                            <input type="text" name="sekolah" value="{{ old('sekolah', $user->sekolah) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan', $user->jurusan) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Program Studi</label>
                            <input type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Semester Aktif</label>
                            <input type="text" name="semester" value="{{ old('semester', $user->semester) }}" 
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700">
                        </div>
                    </div>
                </div>

                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-8">
                        <span class="w-8 h-1 bg-[#374bfe] rounded-full"></span>
                        <h3 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-800">Alamat Lengkap</h3>
                    </div>
                    <div class="space-y-2">
                        <textarea name="alamat" rows="3"
                            class="w-full px-6 py-4 bg-slate-50 border-none rounded-[2rem] focus:ring-2 focus:ring-[#374bfe]/20 focus:bg-white transition-all font-bold text-slate-700 leading-relaxed">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-50">
                    <button type="submit"
                        class="w-full md:w-auto px-10 py-5 bg-[#374bfe] text-white rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-blue-200 hover:bg-slate-800 hover:scale-[1.02] active:scale-95 transition-all">
                        Simpan Perubahan Data
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview');
            output.src = reader.result;
            output.classList.remove('hidden');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    input, textarea { border: 1px solid rgba(241, 245, 249, 1); }
</style>
@endsection