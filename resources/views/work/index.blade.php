@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Laporan Pekerjaan</h1>
        <p class="text-sm text-slate-500">Catat progres magang dan tugas harian Anda di sini.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- FORM INPUT --}}
        <div class="lg:col-span-5">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                    <span class="w-2 h-6 bg-[#3f3bc2] rounded-full mr-3"></span>
                    Input Tugas Baru
                </h3>

                <form method="POST" action="{{ route('work.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 ml-1">
                            Nama Pekerjaan
                        </label>
                        <input type="text" name="title" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-[#3f3bc2] outline-none transition"
                            placeholder="Misal: Redesign UI Dashboard">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 ml-1">
                                Mentor
                            </label>
                            <input type="text" name="mentor" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-[#3f3bc2] outline-none transition"
                                placeholder="Nama Mentor">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 ml-1">
                                Kategori
                            </label>
                            <select name="category" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-[#3f3bc2] outline-none transition text-sm">
                                <option value="MicroSkill">MicroSkill</option>
                                <option value="Artikel">Artikel</option>
                                <option value="Arsip">Arsip</option>
                                <option value="Praktik">Praktik</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 ml-1">
                            Keterangan
                        </label>
                        <textarea name="keterangan" rows="3" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-[#3f3bc2] outline-none transition"
                            placeholder="Detail apa yang dikerjakan..."></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1 ml-1">
                            Lampiran File (Opsional)
                        </label>

                        <div class="relative group">
                            <input type="file" name="file" id="fileInput"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                onchange="showFileName(event)">

                            <div class="px-4 py-3 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl text-sm text-slate-500 group-hover:bg-indigo-50 group-hover:border-[#3f3bc2] transition flex flex-col items-center justify-center text-center">

                                <span class="text-lg mb-1">📁</span>
                                <span id="fileLabel">Pilih berkas atau drag di sini</span>
                                <span class="text-[11px] text-slate-400 mt-1">
                                    Format: PDF, DOC, DOCX, JPG, PNG (Max 2MB)
                                </span>

                            </div>
                        </div>

                        {{-- Preview Nama File --}}
                        <p id="fileNamePreview" class="text-xs text-emerald-600 mt-2 font-medium hidden"></p>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#3f3bc2] hover:bg-[#3330a3] text-white font-bold py-4 rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-95">
                        Simpan Laporan
                    </button>
                </form>
            </div>
        </div>

        {{-- LIST DATA --}}
        <div class="lg:col-span-7 space-y-4">
            @forelse($works as $work)
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 hover:shadow-xl hover:shadow-indigo-500/5 transition duration-300 group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="px-3 py-1 bg-indigo-50 text-[#3f3bc2] text-[10px] font-bold rounded-full uppercase tracking-wider">
                            {{ $work->category }}
                        </span>
                        <h4 class="font-bold text-slate-800 text-lg mt-2 group-hover:text-[#3f3bc2] transition">
                            {{ $work->title }}
                        </h4>
                    </div>

                    @if($work->file_path)
                    <a href="{{ asset('storage/'.$work->file_path) }}" target="_blank"
                        class="p-2 bg-slate-50 text-slate-400 hover:text-[#3f3bc2] rounded-xl transition">
                        📎
                    </a>
                    @endif
                </div>

                <p class="text-slate-500 text-sm leading-relaxed mb-6">
                    {{ $work->keterangan }}
                </p>

                <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs mr-2">
                            👤
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                Mentor
                            </span>
                            <span class="text-xs font-bold text-slate-700">
                                {{ $work->mentor }}
                            </span>
                        </div>
                    </div>

                    <span class="text-[10px] text-slate-400 font-medium">
                        {{ $work->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
            @empty
            <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] py-20 text-center">
                <p class="text-slate-400 font-medium italic text-sm">
                    Belum ada laporan pekerjaan.
                </p>
            </div>
            @endforelse
        </div>

    </div>
</div>

<script>
function showFileName(event) {
    const input = event.target;
    const preview = document.getElementById('fileNamePreview');
    const label = document.getElementById('fileLabel');

    if (input.files.length > 0) {
        const fileName = input.files[0].name;
        preview.textContent = "File dipilih: " + fileName;
        preview.classList.remove('hidden');
        label.textContent = fileName;
    }
}
</script>
@endsection