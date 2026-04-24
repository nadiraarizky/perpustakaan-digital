@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-indigo-950 uppercase italic tracking-tighter leading-tight">
            PERPUSTAKAAN DIGITAL
        </h1>
        <p class="text-sm font-bold text-indigo-500 uppercase tracking-[0.3em] mt-2">
            Selamat Datang Kembali, <span class="text-indigo-700 underline decoration-pink-500">{{ Auth::user()->name }}</span>!
        </p>
    </div>

    {{-- Grid Kartu --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
        {{-- Kartu Ungu (Status Pinjam) --}}
        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-[2rem] p-10 text-white shadow-2xl relative overflow-hidden h-52 flex flex-col justify-between">
            <div class="relative z-10">
                <p class="text-xs font-black uppercase tracking-widest opacity-90 mb-2">Buku Sedang Dipinjam</p>
                <div class="flex items-baseline gap-3">
                    {{-- Angka 0 ini nantinya bisa kamu ganti dengan variabel dari controller --}}
                    <span class="text-7xl font-black italic tracking-tighter leading-none">0</span>
                    <span class="text-xl font-bold uppercase tracking-widest">Item</span>
                </div>
            </div>
            <div class="relative z-10">
                {{-- PERBAIKAN: Route diganti ke user.pengembalian --}}
                <a href="{{ route('user.pengembalian') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white text-indigo-700 rounded-full text-xs font-black uppercase tracking-widest shadow-lg hover:scale-105 transition-transform">
                    Cek Riwayat <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-book-open absolute -right-6 -bottom-6 text-9xl opacity-10 -rotate-12"></i>
        </div>

        {{-- Kartu Putih (Akses Katalog) --}}
        <div class="bg-white rounded-[2rem] p-10 border-2 border-indigo-50 shadow-xl relative overflow-hidden h-52 flex flex-col justify-between group">
            <div class="relative z-10">
                <p class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-2">Koleksi Tersedia</p>
                <h3 class="text-3xl font-black text-indigo-950 italic uppercase leading-[0.9]">
                    Cari & Pinjam<br><span class="text-indigo-600">Buku Baru</span>
                </h3>
            </div>
            <div class="relative z-10">
                {{-- PERBAIKAN: Route diganti ke user.peminjaman --}}
                <a href="{{ route('user.peminjaman') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-200 transition-all active:scale-95">
                    Buka Katalog <i class="fas fa-search"></i>
                </a>
            </div>
            <i class="fas fa-layer-group absolute -right-4 -bottom-4 text-9xl text-indigo-50 opacity-60 -rotate-12 group-hover:rotate-0 transition-transform duration-500"></i>
        </div>
    </div>

    {{-- Info Panel --}}
    <div class="bg-white rounded-[2rem] border-2 border-indigo-50 shadow-lg overflow-hidden">
        <div class="px-8 py-4 border-b-2 border-indigo-50 bg-indigo-50/30 flex justify-between items-center">
            <h2 class="text-indigo-700 font-black text-xs uppercase tracking-widest text-[11px]">Informasi Peminjam</h2>
            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-[10px] font-black uppercase">Role: Siswa</span>
        </div>
        <div class="p-8">
            <div class="flex items-center gap-6 p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100/50">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center text-indigo-600 text-2xl shrink-0 border border-indigo-50">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="space-y-1">
                    <p class="text-sm font-bold text-indigo-950 uppercase">Pemberitahuan Penting:</p>
                    <p class="text-sm text-gray-600 font-medium leading-relaxed">
                        Gunakan fitur <span class="font-black text-indigo-600 uppercase underline decoration-indigo-200">Peminjaman</span> untuk mencari buku. Jangan lupa kembalikan buku tepat waktu!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection