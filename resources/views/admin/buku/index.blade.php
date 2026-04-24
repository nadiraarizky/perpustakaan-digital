@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    {{-- BAGIAN HEADER & PENCARIAN --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-indigo-950 tracking-tight italic uppercase">Katalog Buku</h1>
            <p class="text-indigo-400 font-medium">Daftar lengkap koleksi perpustakaan digital.</p>
        </div>
        
        <div class="flex items-center gap-3">
            {{-- FITUR PENCARIAN --}}
            <form action="{{ route('buku.index') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul atau penerbit..." 
                    class="pl-12 pr-4 py-3 bg-white border border-gray-100 rounded-2xl w-64 lg:w-80 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all group-hover:shadow-md">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-indigo-300 transition-colors group-focus-within:text-indigo-500"></i>
            </form>

            <a href="{{ route('buku.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    {{-- TABEL DATA BUKU --}}
    <div class="bg-white rounded-[3rem] shadow-xl shadow-indigo-100/50 border border-indigo-50/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-indigo-50/30 text-indigo-300 text-[10px] uppercase tracking-[0.2em] font-black">
                        <th class="px-8 py-6">Informasi Buku</th>
                        <th class="px-8 py-6 text-center">Penerbit</th>
                        <th class="px-8 py-6 text-center">Stok</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($buku as $item)
                    <tr class="group hover:bg-indigo-50/20 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold mr-4 shadow-inner group-hover:scale-110 transition-transform">
                                    {{ substr($item->judul, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-black text-indigo-950 capitalize">{{ $item->judul }}</p>
                                    <p class="text-xs text-indigo-400 italic">{{ $item->penulis }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <p class="text-[10px] font-bold text-indigo-900 uppercase">{{ $item->penerbit }}</p>
                            <p class="text-[10px] text-indigo-300 italic">Tahun: {{ $item->tahun }}</p>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-black border border-emerald-100">
                                {{ $item->stok }} UNIT
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('buku.edit', $item->id) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('buku.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-search text-4xl text-indigo-100 mb-4"></i>
                                <p class="text-indigo-400 font-medium">Buku tidak ditemukan...</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection