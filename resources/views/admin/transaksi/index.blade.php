@extends('layouts.admin')

@section('content')
{{-- max-w-6xl memberikan lebar yang pas, tidak kekecilan tapi tidak meluber --}}
<div class="max-w-6xl mx-auto space-y-7">
    {{-- Header Section --}}
    <div class="flex justify-between items-end px-2">
        <div>
            <h2 class="text-4xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Riwayat Transaksi</h2>
            <p class="text-indigo-400 font-bold text-sm mt-2">Monitoring peminjaman & pengembalian buku secara real-time.</p>
        </div>
        <a href="{{ route('transaksi.create') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all active:scale-95">
            + Tambah Peminjaman
        </a>
    </div>

    {{-- Main Table Card --}}
    <div class="bg-white rounded-[3rem] shadow-sm border border-indigo-50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-indigo-50/50">
                    {{-- Padding px-10 membuat kolom terasa luas --}}
                    <th class="px-10 py-6 text-xs font-black text-indigo-300 uppercase tracking-widest">Peminjam</th>
                    <th class="px-6 py-6 text-xs font-black text-indigo-300 uppercase tracking-widest">Informasi Buku</th>
                    <th class="px-6 py-6 text-xs font-black text-indigo-300 uppercase tracking-widest text-center">Tanggal</th>
                    <th class="px-6 py-6 text-xs font-black text-indigo-300 uppercase tracking-widest text-center">Status</th>
                    <th class="px-10 py-6 text-right text-xs font-black text-indigo-300 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                @forelse($transaksis as $t)
                <tr class="hover:bg-indigo-50/20 transition-all group">
                    {{-- Peminjam --}}
                    <td class="px-10 py-8">
                        <div class="flex items-center">
                            <div class="w-14 h-14 bg-indigo-100/50 rounded-2xl flex items-center justify-center mr-5 group-hover:bg-indigo-600 transition-all shadow-sm">
                                <span class="text-indigo-600 group-hover:text-white font-black text-lg uppercase">{{ substr($t->anggota->nama, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-black text-indigo-950 text-base italic leading-none">{{ $t->anggota->nama }}</p>
                                <p class="text-xs text-indigo-300 font-bold uppercase mt-1.5 tracking-wider">{{ $t->anggota->nim }}</p>
                            </div>
                        </div>
                    </td>
                    {{-- Buku --}}
                    <td class="px-6 py-8">
                        <p class="font-black text-indigo-900 text-sm uppercase leading-tight">{{ $t->buku->judul }}</p>
                        <p class="text-xs text-indigo-300 font-bold italic mt-1">{{ $t->buku->penulis }}</p>
                    </td>
                    {{-- Tanggal --}}
                    <td class="px-6 py-8 text-center text-indigo-800">
                        <span class="text-sm font-black uppercase tracking-tighter">{{ \Carbon\Carbon::parse($t->tgl_pinjam)->translatedFormat('d M Y') }}</span>
                    </td>
                    {{-- Status --}}
                    <td class="px-6 py-8 text-center">
                        @if($t->status == 'pinjam')
                            <span class="px-5 py-2 bg-amber-50 text-amber-500 rounded-xl font-black text-[10px] uppercase italic border border-amber-100 shadow-sm">Sedang Dipinjam</span>
                        @else
                            <span class="px-5 py-2 bg-emerald-50 text-emerald-500 rounded-xl font-black text-[10px] uppercase italic border border-emerald-100 shadow-sm">Sudah Kembali</span>
                        @endif
                    </td>
                    {{-- Aksi --}}
                    <td class="px-10 py-8">
                        <div class="flex justify-end items-center gap-3">
                            @if($t->status == 'pinjam')
                            <form action="{{ route('transaksi.kembali', $t->id) }}" method="POST">
                                @csrf @method('PUT')
                                <button class="px-6 py-2.5 bg-emerald-500 text-white rounded-xl font-black text-[10px] uppercase hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                    Kembalikan
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="p-3 bg-rose-50 text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-24 text-center">
                        <div class="flex flex-col items-center justify-center space-y-3 opacity-20">
                            <i class="fas fa-folder-open text-5xl text-indigo-300"></i>
                            <p class="text-sm font-black text-indigo-900 uppercase tracking-[0.2em]">Belum Ada Riwayat</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection