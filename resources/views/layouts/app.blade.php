<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Perpustakaan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #4c1d95; border-radius: 10px; }
        #sidebar { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 md:hidden hidden"></div>

    <div class="flex min-h-screen relative">
        
        {{-- SIDEBAR --}}
        <aside id="sidebar" class="w-72 bg-[#4c1d95] text-white shadow-2xl flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 h-screen overflow-hidden">
            <div class="p-8 flex justify-between items-center shrink-0">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight uppercase italic">User Perpus</h1>
                    <div class="h-1 w-12 bg-pink-500 mt-2 rounded-full"></div>
                </div>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                <p class="text-[10px] font-bold text-indigo-300 uppercase px-4 mb-4 tracking-[0.2em] opacity-60">Siswa Menu</p>
                
                {{-- 1. Login/Dashboard (Sudah Login) --}}
                <a href="{{ route('user.dashboard') }}" 
                   class="flex items-center p-4 {{ request()->routeIs('user.dashboard') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition group">
                    <i class="fas fa-th-large mr-4 text-lg {{ request()->routeIs('user.dashboard') ? 'text-pink-400' : 'text-indigo-400' }}"></i> 
                    <span class="font-bold text-sm">Dashboard</span>
                </a>

                <div class="pt-6">
                    <p class="text-[10px] font-bold text-indigo-300 uppercase px-4 mb-4 tracking-[0.2em] opacity-60">Transaksi Utama</p>
                    
                    {{-- 2. Melakukan Peminjaman Buku (Juga mencakup Pencarian) --}}
                    <a href="{{ route('user.peminjaman') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('user.peminjaman') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition">
                        <i class="fas fa-book-reader mr-4 text-lg text-indigo-400"></i> 
                        <span class="font-medium text-sm text-white">Peminjaman Buku</span>
                    </a>

                    {{-- 3. Melakukan Pengembalian Buku --}}
                    <a href="{{ route('user.pengembalian') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('user.pengembalian') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition">
                        <i class="fas fa-exchange-alt mr-4 text-lg text-indigo-400"></i> 
                        <span class="font-medium text-sm text-white">Pengembalian Buku</span>
                    </a>
                </div>
            </nav>

            {{-- PROFILE AREA --}}
            <div class="p-6 bg-[#31115e] mt-auto shrink-0">
                <div class="flex items-center p-3 bg-indigo-900/50 rounded-2xl border border-indigo-700/50 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-pink-600 flex items-center justify-center font-bold shadow-lg mr-3 shrink-0">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-[10px] text-indigo-300 uppercase font-bold tracking-tighter">Status: Siswa</p>
                        <p class="text-sm font-black truncate text-white uppercase">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center py-3 text-xs font-bold text-red-400 hover:bg-red-500/10 rounded-xl transition uppercase tracking-widest border border-red-500/20">
                        Sign Out <i class="fas fa-sign-out-alt ml-2"></i>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 flex flex-col min-w-0 text-indigo-950">
            {{-- NAVBAR MOBILE --}}
            <div class="md:hidden flex items-center bg-white p-4 border-b border-gray-100 sticky top-0 z-40 shadow-sm">
                <button onclick="toggleSidebar()" class="bg-indigo-50 text-indigo-600 p-2 rounded-lg">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="ml-4 font-black text-indigo-900 uppercase italic text-sm tracking-widest">User Perpus</span>
            </div>

            <div class="p-6 md:p-10 flex-1 overflow-x-hidden">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>