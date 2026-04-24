@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-indigo-950 uppercase italic tracking-tighter">Katalog Peminjaman Buku</h1>
        <p class="text-indigo-500 font-bold uppercase tracking-widest text-xs mt-1">Cari dan pinjam buku favoritmu di sini</p>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-xl border-2 border-indigo-50">
        {{-- Form Pencarian --}}
        <form action="{{ route('user.peminjaman') }}" method="GET" class="mb-8 flex gap-4">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-indigo-300"></i>
                <input type="text" name="cari" placeholder="Cari judul buku atau penulis..." 
                    class="w-full pl-12 pr-4 py-3 rounded-xl border-2 border-indigo-50 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium text-indigo-950"
                    value="{{ request('cari') }}">
            </div>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold uppercase text-xs hover:bg-indigo-700 transition-all shadow-md active:scale-95">
                Cari Buku
            </button>
        </form>

        {{-- Grid Daftar Buku --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($buku as $item)
                <div class="bg-white border-2 border-indigo-50 rounded-[2rem] p-6 hover:shadow-2xl hover:-translate-y-1 transition-all group flex flex-col justify-between">
                    <div>
                        {{-- Cover Placeholder --}}
                        <div class="w-full h-52 bg-gradient-to-br from-indigo-50 to-white rounded-2xl mb-5 flex items-center justify-center relative overflow-hidden">
                            <i class="fas fa-book text-6xl text-indigo-100 group-hover:scale-110 group-hover:text-indigo-200 transition-all duration-500"></i>
                            <div class="absolute bottom-3 right-3 bg-white/80 backdrop-blur-sm px-3 py-1 rounded-lg text-[10px] font-bold text-indigo-400 uppercase tracking-tighter border border-indigo-50">
                                Tersedia
                            </div>
                        </div>

                        <h3 class="font-black text-indigo-950 uppercase text-lg leading-tight mb-1 group-hover:text-indigo-600 transition-colors">{{ $item->judul }}</h3>
                        <p class="text-sm text-gray-400 font-bold mb-6 italic tracking-tight">{{ $item->penulis }}</p>
                    </div>
                    
                    {{-- Tombol Aksi --}}
                    <div class="mt-auto">
                        {{-- Tombol ini memicu fungsi konfirmasiPinjam() yang ada di layouts.app --}}
                        <button type="button" 
                                onclick="konfirmasiPinjam('{{ $item->id }}', '{{ $item->judul }}')"
                                class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black uppercase text-[10px] tracking-[0.15em] hover:bg-indigo-700 hover:shadow-xl transition-all shadow-md active:scale-95">
                            Pinjam Buku Sekarang
                        </button>

                        {{-- Form Submit Rahasia --}}
                        <form id="form-pinjam-{{ $item->id }}" action="{{ route('user.pinjam.store', $item->id) }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            @empty
                {{-- Tampilan jika buku tidak ditemukan --}}
                <div class="col-span-full py-20 flex flex-col items-center">
                    <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-book-open text-3xl text-red-200"></i>
                    </div>
                    <p class="text-indigo-950 font-black uppercase italic tracking-tighter text-xl">Buku Tidak Ditemukan</p>
                    <p class="text-gray-400 font-bold mt-1">Coba gunakan kata kunci lain, ya!</p>
                    <a href="{{ route('user.peminjaman') }}" class="mt-6 text-indigo-600 font-black uppercase text-xs border-b-2 border-indigo-600 pb-1 hover:text-indigo-800 transition-all">Lihat Semua Katalog</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection