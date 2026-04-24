<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Perpustakaan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    {{-- Animate.css untuk efek pop-up yang halus --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    {{-- SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #4c1d95; border-radius: 10px; }
        #sidebar { transition: transform 0.3s ease-in-out; }
        
        /* Reset padding default swal agar lebih rapi */
        .swal2-popup {
            padding: 1.5rem !important;
        }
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
                
                <a href="{{ route('user.dashboard') }}" 
                   class="flex items-center p-4 {{ request()->routeIs('user.dashboard') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition group text-white">
                    <i class="fas fa-th-large mr-4 text-lg {{ request()->routeIs('user.dashboard') ? 'text-pink-400' : 'text-indigo-400' }}"></i> 
                    <span class="font-bold text-sm">Dashboard</span>
                </a>

                <div class="pt-6">
                    <p class="text-[10px] font-bold text-indigo-300 uppercase px-4 mb-4 tracking-[0.2em] opacity-60">Transaksi Utama</p>
                    
                    <a href="{{ route('user.peminjaman') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('user.peminjaman') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition text-white">
                        <i class="fas fa-book-reader mr-4 text-lg {{ request()->routeIs('user.peminjaman') ? 'text-pink-400' : 'text-indigo-400' }}"></i> 
                        <span class="font-medium text-sm">Peminjaman Buku</span>
                    </a>

                    <a href="{{ route('user.pengembalian') }}" 
                       class="flex items-center p-4 {{ request()->routeIs('user.pengembalian') ? 'bg-indigo-800 shadow-lg border border-indigo-400/30' : 'hover:bg-indigo-800/30' }} rounded-2xl transition text-white">
                        <i class="fas fa-exchange-alt mr-4 text-lg {{ request()->routeIs('user.pengembalian') ? 'text-pink-400' : 'text-indigo-400' }}"></i> 
                        <span class="font-medium text-sm">Pengembalian Buku</span>
                    </a>
                </div>
            </nav>

            <div class="p-6 bg-[#31115e] mt-auto shrink-0">
                <div class="flex items-center p-3 bg-indigo-900/50 rounded-2xl border border-indigo-700/50 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-pink-600 flex items-center justify-center font-bold shadow-lg mr-3 shrink-0 uppercase text-white">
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

        <main class="flex-1 flex flex-col min-w-0 text-indigo-950">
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

        // 1. Konfirmasi Pinjam
        function konfirmasiPinjam(id, judul) {
            Swal.fire({
                title: '<span class="font-black uppercase italic tracking-tighter">PINJAM BUKU?</span>',
                text: `Apakah kamu yakin ingin meminjam buku "${judul}"?`,
                icon: 'question',
                iconColor: '#4c1d95',
                showCancelButton: true,
                confirmButtonColor: '#4c1d95',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'YA, PINJAM!',
                cancelButtonText: 'BATAL',
                borderRadius: '2rem',
                customClass: {
                    popup: 'rounded-[2.5rem] border-4 border-indigo-50 shadow-2xl',
                    confirmButton: 'rounded-xl font-bold uppercase text-xs tracking-widest px-6 py-3',
                    cancelButton: 'rounded-xl font-bold uppercase text-xs tracking-widest px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-pinjam-' + id).submit();
                }
            })
        }

        // 2. Konfirmasi Kembali (Fungsi Baru agar tombol di pengembalian bekerja)
        function konfirmasiKembali(id, judul) {
            Swal.fire({
                title: '<span class="font-black uppercase italic tracking-tighter">KEMBALIKAN BUKU?</span>',
                text: `Yakin ingin mengembalikan buku "${judul}" sekarang?`,
                icon: 'warning',
                iconColor: '#4c1d95',
                showCancelButton: true,
                confirmButtonColor: '#4c1d95',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'YA, KEMBALIKAN!',
                cancelButtonText: 'BATAL',
                borderRadius: '2rem',
                customClass: {
                    popup: 'rounded-[2.5rem] border-4 border-indigo-50 shadow-2xl',
                    confirmButton: 'rounded-xl font-bold uppercase text-xs tracking-widest px-6 py-3',
                    cancelButton: 'rounded-xl font-bold uppercase text-xs tracking-widest px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-kembali-' + id).submit();
                }
            })
        }

        // 3. Alert BERHASIL
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                iconColor: '#4c1d95',
                title: '<span class="text-2xl font-black uppercase italic tracking-tighter text-indigo-950">BERHASIL!</span>',
                text: "{{ session('success') }}",
                confirmButtonColor: '#4c1d95',
                confirmButtonText: 'SIAP, OKE!',
                borderRadius: '2.5rem',
                showClass: { popup: 'animate__animated animate__zoomIn animate__faster' },
                hideClass: { popup: 'animate__animated animate__fadeOut animate__faster' },
                customClass: {
                    popup: 'rounded-[3rem] border-4 border-indigo-50 shadow-2xl',
                    confirmButton: 'px-12 py-3 rounded-xl font-bold uppercase tracking-widest text-xs'
                }
            });
        @endif

        // 4. Alert ERROR
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '<span class="font-black uppercase italic text-indigo-950">WADUH!</span>',
                text: "{{ session('error') }}",
                confirmButtonColor: '#4c1d95',
                confirmButtonText: 'MENGERTI',
                borderRadius: '2.5rem',
                customClass: {
                    popup: 'rounded-[3rem] border-4 border-indigo-50 shadow-2xl',
                    confirmButton: 'px-10 py-3 rounded-xl font-bold uppercase text-xs'
                }
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>