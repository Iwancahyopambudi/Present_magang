<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Portal Magang - Balai Pelatihan SDM Komunikasi dan Digital</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif

        <style>
            body { font-family: 'Instrument Sans', sans-serif; }
            .glass-nav { @apply bg-white/70 backdrop-blur-lg border-b border-gray-100; }
            .btn-primary { @apply relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-300 bg-blue-600 rounded-2xl hover:bg-blue-700 shadow-xl shadow-blue-100 hover:shadow-blue-200 active:scale-[0.98] overflow-hidden; }
            .btn-secondary { @apply inline-flex items-center justify-center px-8 py-4 font-bold text-gray-700 transition-all duration-300 bg-white border border-gray-200 rounded-2xl hover:bg-gray-50 hover:border-gray-300 active:scale-[0.98]; }
            .card-info { @apply p-10 bg-white rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 h-full; }
        </style>
    </head>
    <body class="antialiased bg-white text-gray-900 selection:bg-blue-100 selection:text-blue-700">

        <nav class="flex items-center justify-between px-6 md:px-12 py-5 glass-nav sticky top-0 z-50">
            <div class="flex items-center gap-4">
                <img src="{{ asset('storage/image/logo.png') }}" alt="Logo KOMDIGI" class="w-12 h-12 object-contain">

                <div class="flex flex-col">
                    <span class="font-extrabold text-blue-950 leading-none text-base tracking-tighter uppercase">Balai Pelatihan SDM</span>
                    <span class="text-[10px] font-bold text-blue-500 uppercase tracking-[0.2em] mt-1.5 leading-none">Komunikasi dan Digital</span>
                </div>
            </div>
            
            <ul class="hidden lg:flex gap-10 text-[11px] font-bold text-gray-400 uppercase tracking-[0.15em]">
                <li><a href="#sejarah" class="hover:text-blue-600 transition-colors">Sejarah</a></li>
                <li><a href="#struktur" class="hover:text-blue-600 transition-colors">Struktur</a></li>
                <li><a href="#tugas" class="hover:text-blue-600 transition-colors">Tugas</a></li>
                <li><a href="#kontak" class="hover:text-blue-600 transition-colors">Kontak</a></li>
            </ul>

            <div class="flex items-center gap-4 md:gap-8">
                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-blue-600 transition-colors">Masuk</a>
                
                <a href="{{ route('register') }}" 
                   class="group relative inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold text-white transition-all duration-300 bg-blue-600 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-100 transform hover:-translate-y-0.5 active:scale-95">
                    <span>Daftar</span>
                    <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </nav>

        <main>
            <section class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between px-6 py-16 lg:py-24 gap-16">
                <div class="flex-1 space-y-10 text-center lg:text-left">
                    <div class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-full border border-blue-100 shadow-sm">
                        <span class="relative flex h-2 w-2 mr-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-[0.15em]">Sesuai Nomenklatur Baru 2024</span>
                    </div>

                    <h1 class="text-5xl md:text-7xl font-extrabold text-blue-950 leading-[1.05] tracking-tight">
                        Transformasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Talenta Digital</span> Indonesia.
                    </h1>

                    <p class="text-gray-500 text-lg md:text-xl leading-relaxed max-w-2xl mx-auto lg:mx-0 font-medium">
                        Bergabunglah dalam program pengembangan kompetensi SDM di bawah naungan Badan Pengembangan SDM Komunikasi dan Digital.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-5 justify-center lg:justify-start pt-4">
                        <a href="{{ route('register') }}" class="btn-primary group">
                            <span>Daftar Sekarang</span>
                        </a>
                        <a href="#sejarah" class="btn-secondary group">
                            <span>Eksplorasi Profil</span>
                        </a>
                    </div>
                </div>

                <div class="flex-1 w-full relative group">
                    <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] h-[110%] bg-blue-50 rounded-full blur-3xl opacity-60 transition-opacity duration-700"></div>
                    <div class="relative overflow-hidden rounded-[2.5rem] shadow-2xl border-[12px] border-white transform transition-transform duration-500 group-hover:scale-[1.01]">
                        <img id="heroImage" 
                            src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=2070&auto=format&fit=crop" 
                            alt="Digital Talent" 
                            class="w-full h-[400px] object-cover transition-opacity duration-1000">
                            
                        <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-md p-6 rounded-2xl shadow-xl border border-white/50">
                            <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1"></p>
                            <p id="heroCaption" class="text-sm font-bold text-blue-950 tracking-tight">Menyiapkan 9 Juta Talenta Digital Nasional</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-24 bg-slate-50/50 border-y border-slate-100">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid md:grid-cols-3 gap-8">
                        
                        <div id="sejarah" class="card-info">
                            <div class="w-14 h-14 bg-blue-600 rounded-2xl mb-8 flex items-center justify-center text-white font-black italic shadow-lg shadow-blue-100">S</div>
                            <h3 class="text-xl font-bold mb-5 text-blue-950">Sejarah Singkat</h3>
                            <div class="text-sm text-gray-500 space-y-4 leading-relaxed font-medium">
                                <p>Cikal bakal BPSDM Komdigi bermula dari terbentuknya <span class="text-blue-600 font-bold">Lembaga Pers dan Pendapat Umum (LPPU)</span> pada tahun 1952 di bawah Kementerian Penerangan.</p>
                                <p>Melalui berbagai transformasi organisasi hingga tahun 2024, kini fokus utama kami adalah menjadi motor penggerak transformasi digital nasional melalui standarisasi dan pengembangan kompetensi SDM.</p>
                            </div>
                        </div>

                        <div id="struktur" class="card-info">
                            <div class="w-14 h-14 bg-indigo-600 rounded-2xl mb-8 flex items-center justify-center text-white font-black italic shadow-lg shadow-indigo-100">St</div>
                            <h3 class="text-xl font-bold mb-5 text-blue-950">Struktur Organisasi</h3>
                            <div class="text-sm text-gray-500 space-y-4 leading-relaxed font-medium">
                                <p>BPSDM Komdigi dipimpin oleh <span class="text-indigo-600 font-bold">Kepala Badan</span> yang membawahi Sekretariat Badan dan beberapa Pusat Pengembangan, diantaranya:</p>
                                <ul class="list-disc ml-5 space-y-2">
                                    <li>Pusat Pengembangan Profesi & Sertifikasi</li>
                                    <li>Pusat Pengembangan Talenta Digital</li>
                                    <li>Unit Pelaksana Teknis (Balai Pelatihan) di seluruh wilayah Indonesia</li>
                                </ul>
                            </div>
                        </div>

                        <div id="tugas" class="card-info">
                            <div class="w-14 h-14 bg-emerald-600 rounded-2xl mb-8 flex items-center justify-center text-white font-black italic shadow-lg shadow-emerald-100">T</div>
                            <h3 class="text-xl font-bold mb-5 text-blue-950">Tugas & Fungsi</h3>
                            <div class="text-sm text-gray-500 space-y-4 leading-relaxed font-medium">
                                <p>Sesuai mandat peraturan terbaru, kami memiliki tugas melaksanakan:</p>
                                <p class="bg-emerald-50 p-4 rounded-xl italic border-l-4 border-emerald-500">"Penyelenggaraan pengembangan sumber daya manusia, penelitian dan pengembangan bidang komunikasi, informatika, dan digital."</p>
                                <p>Hal ini mencakup pelaksanaan sertifikasi kompetensi, pelatihan literasi digital, hingga fasilitasi program beasiswa talenta digital.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section id="kontak" class="py-20 bg-white">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid lg:grid-cols-2 gap-12 items-stretch">
                        
                        <div class="bg-gradient-to-br from-blue-900 via-blue-950 to-slate-900 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl relative overflow-hidden flex flex-col justify-center">
                            <div class="relative z-10">
                                <span class="text-blue-400 text-[10px] font-black uppercase tracking-[0.3em] mb-4 block">Hubungi Kami</span>
                                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-6">Informasi Kontak</h2>
                                <p class="text-blue-100/70 mb-10 font-medium leading-relaxed italic">
                                    "Akselerasi Kompetensi, Bangun Negeri."
                                </p>
                                
                                <div class="space-y-6">
                                    <div class="flex items-start gap-5">
                                        <div class="w-11 h-11 bg-white/10 backdrop-blur-md rounded-xl flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-blue-400 font-black uppercase tracking-widest mb-1">Email Resmi</p>
                                            <p class="text-base font-bold">info@bpsdm-komdigi.go.id</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-5">
                                        <div class="w-11 h-11 bg-white/10 backdrop-blur-md rounded-xl flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-blue-400 font-black uppercase tracking-widest mb-1">Hotline</p>
                                            <p class="text-base font-bold">+62 21 381 0678</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-12">
                                    <a href="mailto:info@bpsdm-komdigi.go.id" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl font-bold text-sm transition-all shadow-lg shadow-blue-900/50 active:scale-95 group">
                                        Kirim Pesan Sekarang
                                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-[2.5rem] p-4 border border-slate-100 flex flex-col shadow-sm">
                            <div class="flex-1 rounded-[2rem] overflow-hidden relative min-h-[350px] bg-slate-200">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.473873420847!2d106.8418041!3d-6.1993172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4178496173f%3A0xc622634e3846e34e!2sJl.%20Pegangsaan%20Timur%20No.19B%2C%20RT.1%2FRW.1%2C%20Pegangsaan%2C%20Kec.%20Menteng%2C%20Kota%20Jakarta%20Pusat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2010320!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                                    class="absolute inset-0 w-full h-full border-0" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <p class="text-xs font-black text-slate-800 uppercase tracking-widest">Lokasi Kantor</p>
                                </div>
                                <p class="text-sm text-slate-600 font-medium leading-relaxed">
                                    Jl. Pegangsaan Timur No. 19B, Cikini, Menteng, <br>
                                    RT.1/RW.1, Pegangsaan, Kota Jakarta Pusat, <br>
                                    Daerah Khusus Ibukota Jakarta 10320.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-6 pt-16 pb-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                    
                    <div class="md:col-span-2 space-y-6 text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-4">
                        <img src="{{ asset('storage/image/logo.png') }}" alt="Logo KOMDIGI" class="w-12 h-12 object-contain">
                            <div class="flex flex-col text-left">
                                <span class="font-extrabold text-blue-950 leading-none text-base uppercase tracking-tight">BPSDM KOMDIGI</span>
                                <span class="text-[10px] font-bold text-blue-500 uppercase tracking-widest mt-1">Republik Indonesia</span>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed max-w-sm mx-auto md:mx-0">
                            Pusat pengembangan talenta digital nasional untuk mendukung transformasi digital Indonesia yang berdaulat dan inklusif.
                        </p>
                    </div>

                    <div class="text-center md:text-left">
                        <h4 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em] mb-6">Navigasi</h4>
                        <ul class="space-y-4 text-sm font-bold text-slate-500">
                            <li><a href="#sejarah" class="hover:text-blue-600 transition-colors">Sejarah</a></li>
                            <li><a href="#struktur" class="hover:text-blue-600 transition-colors">Struktur Organisasi</a></li>
                            <li><a href="#tugas" class="hover:text-blue-600 transition-colors">Tugas Utama</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-blue-600 transition-colors">Daftar Magang</a></li>
                        </ul>
                    </div>

                    <div class="text-center md:text-left">
                        <h4 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em] mb-6">Layanan</h4>
                        <ul class="space-y-4 text-sm font-bold text-slate-500">
                            <li><a href="#" class="hover:text-blue-600 transition-colors">Bantuan</a></li>
                            <li><a href="#" class="hover:text-blue-600 transition-colors">Kebijakan Privasi</a></li>
                            <li><a href="#" class="hover:text-blue-600 transition-colors">Sertifikasi</a></li>
                        </ul>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center md:text-left">
                        © {{ date('Y') }} Balai Pelatihan SDM Komunikasi dan Digital. All rights reserved.
                    </p>
                    <div class="flex items-center gap-6">
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Digital Talent Indonesia</span>
                    </div>
                </div>
            </div>
        </footer>
        <script>
        const images = [
            {
                url: "https://bpsdm.komdigi.go.id/upt/banjarmasin/uploads/pages/20260202134444-Balai-Logo-TETRIS---Copy.png",
                caption: "BPSDM Komdigi: Mewujudkan Ekosistem Digital Unggul"
            },
            {
                url: "https://bucket.sdmdigital.id/dts-publikasi/imagetron/0ddb8a2d-68ad-42c7-9c48-f433ad345a19.png",
                caption: "Digital Talent Scholarship untuk Indonesia Maju"
            },
            {
                url: "https://images.unsplash.com/photo-1573161158332-540bc059ffbd?q=80&w=2070&auto=format&fit=crop",
                caption: "Membangun SDM Komunikasi yang Unggul"
            }
        ];

        let currentIndex = 0;
        const imgElement = document.getElementById('heroImage');
        const captionElement = document.getElementById('heroCaption');

        function changeImage() {
            // Efek fade out (opsional)
            imgElement.style.opacity = '0.7';
            
            setTimeout(() => {
                currentIndex = (currentIndex + 1) % images.length;
                
                // Ganti Source & Caption
                imgElement.src = images[currentIndex].url;
                captionElement.innerText = images[currentIndex].caption;
                
                // Efek fade in kembali
                imgElement.style.opacity = '1';
            }, 600); // Setengah detik untuk transisi warna
        }

        // Jalankan setiap 2000ms (2 detik)
        setInterval(changeImage, 3000);
    </script>
    </body>
</html>