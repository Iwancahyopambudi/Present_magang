<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLSDM KOMDIGI - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Warna Ungu Custom sesuai gambar */
        .bg-indigo-custom { bg-color: #374bfe; } 
    </style>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden">

    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#374bfe] text-white transform -translate-x-full transition-transform duration-300 ease-in-out md:relative md:translate-x-0 md:flex flex-col flex-shrink-0 shadow-xl">
        
        <div class="p-6 mb-2">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-black tracking-tighter italic uppercase">Magang</h1>
            </div>
            <p class="text-[10px] text-indigo-200 font-medium leading-tight mt-2 opacity-80 uppercase tracking-wider">
                BPSDM Komunikasi & Digital
            </p>
        </div>
        
        <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto custom-scrollbar">
            <a href="/dashboard" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('dashboard*') ? 'bg-white text-[#374bfe] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->is('dashboard*') ? 'text-[#374bfe]' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="font-semibold text-sm">Dashboard</span>
            </a>

            <a href="/attendance" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('attendance*') ? 'bg-white text-[#374bfe] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->is('attendance*') ? 'text-[#374bfe]' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold text-sm">Presensi</span>
            </a>

            <a href="/work" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('work*') ? 'bg-white text-[#374bfe] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->is('work*') ? 'text-[#374bfe]' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span class="font-semibold text-sm">Laporan Kerja</span>
            </a>

            <a href="/dokumen" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('dokumen*') ? 'bg-white text-[#374bfe] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->is('dokumen*') ? 'text-[#374bfe]' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                <span class="font-semibold text-sm">Dokumen</span>
            </a>

            <a href="/sertifikat" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is('sertifikat*') ? 'bg-white text-[#374bfe] shadow-lg shadow-blue-900/20' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->is('sertifikat*') ? 'text-[#374bfe]' : 'text-indigo-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <span class="font-semibold text-sm">Sertifikat</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full flex items-center px-4 py-3 text-indigo-100 hover:bg-rose-500 hover:text-rose-200 rounded-xl transition-all duration-200 group">
                    <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-rose-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="text-sm font-bold">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-8 flex-shrink-0 z-30 shadow-sm">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="md:hidden p-2 mr-3 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('storage/image/logo.png') }}" alt="Logo KOMDIGI" class="w-12 h-12 object-contain">
                    <div class="hidden sm:block">
                        <h2 class="text-lg font-bold text-slate-800 leading-none">BLSDM KOMDIGI</h2>
                    </div>
                </div>
            </div>

            <div class="relative" id="userDropdownContainer">
                <button onclick="toggleDropdown()" class="flex items-center space-x-3 bg-slate-50 py-1.5 pl-1.5 pr-4 rounded-full border border-slate-200 hover:bg-slate-100 transition-all duration-200 focus:outline-none group">
                    <div class="flex items-center gap-3 py-1.5 px-3 hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 rounded-full transition-all duration-300 cursor-pointer group border border-transparent hover:border-slate-100">
                        <div class="relative">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#3f3bc2] to-[#5a56e0] flex items-center justify-center text-white text-[11px] font-black shadow-lg overflow-hidden border-2 border-white group-hover:scale-105 transition-transform">
                                @if(auth()->user()->foto_user)
                                    <img src="{{ asset('storage/' . auth()->user()->foto_user) }}" 
                                        alt="Profile" 
                                        class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                @endif
                            </div>
                            
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-white rounded-full flex items-center justify-center shadow-sm">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                            </div>
                        </div>

                        <div class="flex flex-col text-left hidden sm:flex">
                            <span class="text-[12px] font-black text-slate-800 leading-tight tracking-tight group-hover:text-[#3f3bc2] transition-colors">
                                {{ auth()->user()->name }}
                            </span>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[9px] text-emerald-500 font-bold uppercase tracking-widest italic">Online</span>
                                <span class="text-[9px] text-slate-300 font-black">•</span>
                                <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ auth()->user()->role }}</span>
                            </div>
                        </div>
                    </div>
                    <svg id="dropdownArrow" class="w-3 h-3 text-slate-400 ml-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div id="userDropdownMenu" class="hidden absolute right-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 transform origin-top-right transition-all">
                    <div class="px-4 py-2 border-b border-gray-50 mb-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Manajemen Akun</p>
                    </div>
                    
                    <a href="{{ route('dashboard.profile') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-[#3f3bc2] transition group">
                        <svg class="w-4 h-4 mr-3 text-slate-400 group-hover:text-[#3f3bc2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profil
                    </a>

                    <a href="/settings" class="flex items-center px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-[#3f3bc2] transition group">
                        <svg class="w-4 h-4 mr-3 text-slate-400 group-hover:text-[#3f3bc2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        Settings
                    </a>

                    <div class="h-px bg-gray-100 my-1 mx-4"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition group">
                            <svg class="w-4 h-4 mr-3 text-red-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 md:p-10 bg-[#f8fafc]">
            @yield('content')
        </main>
    </div>

    <script>
        // FUNGSI TOGGLE SIDEBAR (Sudah Ada)
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // FUNGSI DROPDOWN USER
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdownMenu');
            const arrow = document.getElementById('dropdownArrow');
            
            // Toggle Hidden Class
            dropdown.classList.toggle('hidden');
            // Rotate Arrow Animation
            arrow.classList.toggle('rotate-180');
        }

        // Menutup dropdown otomatis jika klik di luar area dropdown
        window.addEventListener('click', function(e) {
            const container = document.getElementById('userDropdownContainer');
            const dropdown = document.getElementById('userDropdownMenu');
            const arrow = document.getElementById('dropdownArrow');

            if (!container.contains(e.target)) {
                dropdown.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        });
    </script>
</body>
</html>