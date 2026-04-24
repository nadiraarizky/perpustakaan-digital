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
            <input type="text" name="cari" placeholder="Cari judul buku atau penulis..." 
                class="flex-1 rounded-xl border-indigo-100 focus:ring-indigo-500 focus:border-indigo-500"
                value="{{ request('cari') }}">
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold uppercase text-xs hover:bg-indigo-700 transition-all shadow-md">
                Cari <i class="fas fa-search ml-2"></i>
            </button>
        </form>

        {{-- Grid Daftar Buku --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($buku as $item)
                <div class="border-2 border-indigo-50 rounded-2xl p-6 hover:shadow-lg transition-all group flex flex-col justify-between">
                    <div>
                        <div class="w-full h-48 bg-indigo-50 rounded-xl mb-4 flex items-center justify-center">
                            <i class="fas fa-book text-5xl text-indigo-200 group-hover:scale-110 transition-transform"></i>
                        </div>
                        <h3 class="font-black text-indigo-950 uppercase text-lg leading-tight mb-1">{{ $item->judul }}</h3>
                        {{-- Menggunakan 'penulis' agar sesuai dengan struktur database Anda --}}
                        <p class="text-sm text-gray-500 font-bold mb-4 italic">{{ $item->penulis }}</p>
                    </div>
                    
                    {{-- Form Aksi Pinjam --}}
                    <form action="{{ route('user.pinjam.store', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-indigo-700 hover:shadow-lg transition-all">
                            Pinjam Buku Sekarang
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-3 text-center py-20">
                    <p class="text-gray-400 font-bold italic">Maaf, buku yang kamu cari tidak ditemukan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Alert Sukses/Error (Opsional) --}}
@if(session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
@endsection