<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Perpustakaan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #4c1d95; border-radius: 10px; }

        #sidebar { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Custom Scrollbar for Sidebar Navigation */
        .custom-scrollbar::-webkit-scrollbar { width: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }
    </style>
</head>
<body class="bg-gray-50 antialiased text-gray-800">
    
    {{-- Overlay Mobile --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-[#0f172a]/60 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity duration-300 md:hidden"></div>

    <div class="flex min-h-screen relative">
        
        {{-- SIDEBAR --}}
        <aside id="sidebar" class="w-72 bg-[#4c1d95] text-white shadow-2xl flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 h-screen overflow-hidden">
            {{-- Logo Section --}}
            <div class="p-8 flex justify-between items-center shrink-0">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight uppercase italic text-white leading-none">Admin Perpus</h1>
                    <div class="h-1 w-10 bg-pink-500 mt-2 rounded-full shadow-lg shadow-pink-500/50"></div>
                </div>
                <button onclick="toggleSidebar()" class="md:hidden text-white/60 hover:text-white transition active:scale-90">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            {{-- Navigation --}}
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto custom-scrollbar pb-10">
                <p class="text-[10px] font-black text-indigo-300 uppercase px-4 py-4 tracking-[0.2em] opacity-50">Core Menu</p>
                
                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center p-4 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1">
                    <i class="fas fa-th-large mr-4 text-lg {{ request()->routeIs('admin.dashboard') ? 'text-pink-400' : 'text-indigo-300 group-hover:text-pink-400' }}"></i> 
                    <span class="font-bold text-sm">Dashboard</span>
                </a>

                <div class="pt-6">
                    <p class="text-[10px] font-black text-indigo-300 uppercase px-4 mb-4 tracking-[0.2em] opacity-50">Main Menu</p>
                    
                    {{-- Data Buku --}}
                    <a href="{{ route('buku.index') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('buku.*') ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1 text-white">
                        <i class="fas fa-book mr-4 text-lg {{ request()->routeIs('buku.*') ? 'text-pink-400' : 'text-indigo-300 group-hover:text-white' }}"></i> 
                        <span class="font-bold text-sm">Data Buku</span>
                    </a>

                    {{-- Data Anggota --}}
                    <a href="{{ route('anggota.index') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('anggota.*') ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1 text-white">
                        <i class="fas fa-users mr-4 text-lg {{ request()->routeIs('anggota.*') ? 'text-pink-400' : 'text-indigo-300 group-hover:text-white' }}"></i> 
                        <span class="font-bold text-sm">Data Anggota</span>
                    </a>

                    {{-- Data Peminjaman --}}
                    <a href="{{ route('transaksi.index') }}" 
                       class="flex items-center p-4 {{ (request()->routeIs('transaksi.index') || request()->routeIs('transaksi.create') || request()->routeIs('transaksi.edit')) ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1 text-white">
                        <i class="fas fa-exchange-alt mr-4 text-lg {{ (request()->routeIs('transaksi.index') || request()->routeIs('transaksi.create') || request()->routeIs('transaksi.edit')) ? 'text-pink-400' : 'text-indigo-300 group-hover:text-white' }}"></i> 
                        <span class="font-bold text-sm">Data Peminjaman</span>
                    </a>

                    {{-- Data Pengembalian --}}
                    <a href="{{ route('transaksi.pengembalian') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('transaksi.pengembalian') ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1 text-white">
                        <i class="fas fa-check-double mr-4 text-lg {{ request()->routeIs('transaksi.pengembalian') ? 'text-pink-400' : 'text-indigo-300 group-hover:text-white' }}"></i> 
                        <span class="font-bold text-sm">Data Pengembalian</span>
                    </a>

                    {{-- Fitur Laporan --}}
                    <a href="{{ route('laporan.index') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('laporan.*') ? 'bg-white/10 shadow-lg border border-white/10 ring-1 ring-white/20' : 'hover:bg-white/5 opacity-70 hover:opacity-100' }} rounded-2xl transition-all group mb-1 text-white">
                        <i class="fas fa-file-alt mr-4 text-lg {{ request()->routeIs('laporan.*') ? 'text-pink-400' : 'text-indigo-300 group-hover:text-white' }}"></i> 
                        <span class="font-bold text-sm">Laporan</span>
                    </a>
                </div>
            </nav>

            {{-- USER PROFILE --}}
            <div class="p-6 bg-[#31115e] mt-auto shrink-0 border-t border-white/5">
                <div class="flex items-center p-3 bg-indigo-900/40 rounded-2xl border border-indigo-700/50 mb-3 text-white">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center font-black shadow-lg mr-3 shrink-0 uppercase">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-[9px] text-indigo-300 uppercase font-black tracking-widest leading-none mb-1">Admin Active</p>
                        <p class="text-xs font-black truncate">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center py-3 text-[10px] font-black text-rose-400 hover:bg-rose-500/10 rounded-xl transition-all uppercase tracking-widest border border-rose-500/20 hover:border-rose-400 active:scale-95">
                        Sign Out <i class="fas fa-sign-out-alt ml-2"></i>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT AREA --}}
        <main class="flex-1 flex flex-col min-w-0">
            
            {{-- NAVBAR MOBILE --}}
            <div class="md:hidden flex items-center justify-between bg-white p-4 border-b border-gray-100 sticky top-0 z-40 shadow-sm">
                <div class="flex items-center">
                    <button onclick="toggleSidebar()" class="bg-indigo-50 text-indigo-600 w-10 h-10 flex items-center justify-center rounded-xl shadow-sm active:scale-90 transition">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="ml-4 font-black text-indigo-900 uppercase italic text-sm tracking-widest leading-none">Admin Perpus</span>
                </div>
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-[10px] font-black">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>

            {{-- CONTENT CONTAINER --}}
            <div class="p-6 md:p-10 flex-1 overflow-x-hidden">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.add('opacity-100', 'active'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-100', 'active');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#4c1d95',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-10 py-3 font-black text-xs uppercase'
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: "{{ session('error') }}",
                confirmButtonColor: '#4c1d95',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-10 py-3 font-black text-xs uppercase'
                }
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>