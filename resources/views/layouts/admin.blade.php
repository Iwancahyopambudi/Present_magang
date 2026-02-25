<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard System</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        [x-cloak] { display: none !important; }
        
        /* Smooth Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        /* Sidebar Active State */
        .nav-active {
            background-color: rgba(255, 255, 255, 0.12);
            color: white !important;
            border-left: 4px solid #ffffff;
            box-shadow: inset 10px 0 20px -10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body x-data="{ sidebarOpen: false }" class="overflow-hidden">

    <div x-show="sidebarOpen" 
         x-transition:opacity
         @click="sidebarOpen = false" 
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[60] md:hidden"></div>

    <div class="flex h-screen overflow-hidden">
        
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-[70] w-64 bg-[#0A49F7] text-white/70 transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col flex-shrink-0 shadow-2xl md:shadow-none">
            
            <div class="h-20 flex items-center px-6 gap-3">
                <div class="w-9 h-9 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center border border-white/30 shadow-inner group">
                    <svg class="w-5 h-5 text-white group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-xl font-extrabold tracking-tighter text-white uppercase italic">Magang<span class="text-indigo-300 not-italic uppercase tracking-normal ml-1">Hub</span></span>
            </div>

            <nav class="flex-1 px-3 space-y-1 mt-6 overflow-y-auto custom-scrollbar">
                <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-[0.2em] mb-4">Main Menu</p>
                
                @php
                    $navItems = [
                        ['url' => '/admin/dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', 'label' => 'Dashboard'],
                        ['url' => '/admin/attendance', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Presensi'],
                        ['url' => '/admin/work', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Laporan Kerja'],
                        ['url' => '/admin/dokumen', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z', 'label' => 'Dokumen'],
                        ['url' => '/admin/sertifikat', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'label' => 'Sertifikat'],
                        ['url' => '/admin/user', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Manajemen User'],
                    ];
                @endphp

                @foreach($navItems as $item)
                <a href="{{ $item['url'] }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->is(ltrim($item['url'], '/').'*') ? 'nav-active' : 'hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 opacity-60 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="text-sm font-semibold tracking-tight">{{ $item['label'] }}</span>
                </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 mt-auto">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-sm font-bold text-white/50 hover:text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all group">
                        <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-[#f8fafc]">
            
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-6 md:px-10 z-50 sticky top-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/image/logo.png') }}" alt="Logo" class="h-9 w-auto hover:scale-105 transition-transform">
                        <div class="hidden sm:block border-l border-slate-200 pl-3">
                            <p class="text-[10px] font-black text-[#0A49F7] uppercase tracking-wider leading-none">BPSDM Komdigi</p>
                            <p class="text-[11px] font-bold text-slate-400 mt-0.5 uppercase tracking-tighter">Portal Administrasi Magang</p>
                        </div>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false" 
                            class="flex items-center gap-3 p-1.5 pl-4 rounded-full border border-slate-200 bg-white hover:border-[#0A49F7]/30 hover:shadow-lg hover:shadow-indigo-500/5 transition-all duration-300 group active:scale-95">
                        
                        <div class="flex flex-col items-end hidden sm:flex">
                            <span class="text-[11px] font-black text-slate-700 leading-none group-hover:text-[#0A49F7] transition-colors">
                                {{ explode(' ', auth()->user()->name)[0] }}
                            </span>
                            <span class="text-[9px] font-bold text-emerald-500 mt-1 uppercase tracking-tighter">Administrator</span>
                        </div>

                        <div class="relative">
                            <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden ring-2 ring-transparent group-hover:ring-indigo-100 transition-all duration-300">
                                @if(auth()->user()->foto_user)
                                    <img src="{{ asset('storage/'.auth()->user()->foto_user) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs font-black text-indigo-500">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full animate-pulse"></div>
                        </div>

                        <svg class="w-4 h-4 mr-2 text-slate-300 transition-transform duration-300" 
                             :class="open ? 'rotate-180 text-[#0A49F7]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-slate-100 p-2 z-[100]">
                        
                        <p class="px-4 py-2 text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">Akun & Keamanan</p>

                        <a href="/admin/profile" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-indigo-50 hover:text-[#0A49F7] rounded-xl transition-all group">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-[#0A49F7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil
                        </a>

                        <a href="/admin/settings" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-indigo-50 hover:text-[#0A49F7] rounded-xl transition-all group">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-[#0A49F7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Setting
                        </a>

                        <div class="my-2 border-t border-slate-50"></div>

                        <form action="/logout" method="POST">
                            @csrf
                            <button class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition-all group">
                                <svg class="w-4 h-4 text-rose-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 md:p-10 custom-scrollbar">
                <div class="max-w-7xl mx-auto">
                    <div class="min-h-[400px]">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>