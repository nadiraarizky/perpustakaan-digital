@extends('layouts.admin')

@section('content')
{{-- Kontainer tetap dikunci di max-w-5xl agar proporsional --}}
<div class="max-w-5xl mx-auto space-y-6 px-4">
    
    {{-- HEADER --}}
    <div class="px-2">
        <h1 class="text-3xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Dashboard Admin</h1>
        <p class="text-rose-500 font-bold text-xs mt-1 tracking-wide">Selamat Datang, <span class="uppercase">{{ auth()->user()->name }}</span>!</p>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- KARTU TOTAL BUKU --}}
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-[2.5rem] p-8 text-white shadow-xl shadow-indigo-100 relative overflow-hidden h-44 flex items-center group transition-all hover:scale-[1.02]">
            <div class="relative z-10 space-y-1">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-70">Total Buku Terdaftar</p>
                <h3 class="text-5xl font-black italic tracking-tighter">
                    {{ $totalBuku ?? '0' }} <span class="text-xs not-italic opacity-50 ml-1 tracking-widest">UNIT</span>
                </h3>
                <div class="pt-3">
                    <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-2 px-5 py-2 bg-white/20 backdrop-blur-md rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-white hover:text-indigo-600 transition-all">
                        Cek Katalog <i class="fas fa-arrow-right text-[8px]"></i>
                    </a>
                </div>
            </div>
            <i class="fas fa-book absolute right-4 bottom-2 text-8xl opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>

        {{-- KARTU PEMINJAMAN AKTIF (DIUBAH) --}}
        <div class="bg-gradient-to-br from-rose-500 to-pink-600 rounded-[2.5rem] p-8 text-white shadow-xl shadow-rose-100 relative overflow-hidden h-44 flex items-center group transition-all hover:scale-[1.02]">
            <div class="relative z-10 space-y-1">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-70">Peminjaman Aktif</p>
                <h3 class="text-5xl font-black italic tracking-tighter">
                    {{ $pinjamAktif ?? '0' }} <span class="text-xs not-italic opacity-50 ml-1 tracking-widest">SISWA</span>
                </h3>
                <div class="pt-3">
                    {{-- Perbaikan: Teks diganti jadi 'Data Peminjaman' dan href diarahkan ke transaksi.index --}}
                    <a href="{{ route('transaksi.index') }}" class="inline-flex items-center gap-2 px-5 py-2 bg-white/20 backdrop-blur-md rounded-full text-[9px] font-black uppercase tracking-widest hover:bg-white hover:text-rose-600 transition-all">
                        Data Peminjaman <i class="fas fa-arrow-right text-[8px]"></i>
                    </a>
                </div>
            </div>
            <i class="fas fa-exchange-alt absolute right-4 bottom-2 text-8xl opacity-10 group-hover:scale-110 transition-transform"></i>
        </div>
    </div>

    {{-- INFORMASI SISTEM --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-indigo-50 overflow-hidden">
        <div class="bg-indigo-50/30 px-8 py-4 border-b border-indigo-50 flex items-center gap-2">
            <i class="fas fa-info-circle text-indigo-500 text-xs"></i>
            <span class="text-[11px] font-black text-indigo-900 uppercase tracking-widest">Informasi Kendali Sistem</span>
        </div>
        
        <div class="p-8">
            {{-- Sapaan User --}}
            <div class="flex items-center gap-6 p-7 bg-slate-50 rounded-[2rem] border border-slate-100">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center text-indigo-600 text-xl">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-indigo-950 leading-tight">
                        Halo <span class="text-rose-500 font-black italic uppercase">{{ auth()->user()->name }}</span>,
                    </p>
                    <p class="text-indigo-400 text-sm font-medium">Anda sedang mengelola sistem sebagai <span class="text-indigo-600 font-black uppercase tracking-tighter">Administrator</span>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection