@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-indigo-950 uppercase italic tracking-tighter">Riwayat & Pengembalian</h1>
        <p class="text-indigo-500 font-bold uppercase tracking-widest text-xs mt-1">Daftar buku yang sedang kamu pinjam</p>
    </div>

    <div class="bg-white rounded-[2rem] overflow-hidden shadow-xl border-2 border-indigo-50">
        <table class="w-full text-left">
            <thead class="bg-indigo-50">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Judul Buku</th>
                    <th class="px-8 py-5 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Tgl Pinjam</th>
                    <th class="px-8 py-5 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-indigo-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                @forelse($riwayat as $item)
                    <tr class="hover:bg-indigo-50/50 transition-all">
                        {{-- Menampilkan judul buku melalui relasi 'buku' di model Transaksi --}}
                        <td class="px-8 py-5">
                            <div class="font-black text-indigo-950 uppercase text-xs">{{ $item->buku->judul ?? 'Buku Tidak Ditemukan' }}</div>
                            <div class="text-[9px] text-indigo-400 font-bold uppercase">{{ $item->buku->penulis ?? '-' }}</div>
                        </td>
                        <td class="px-8 py-5 text-[10px] font-bold text-gray-500">
                            {{ $item->tgl_pinjam }}
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-[9px] font-black uppercase tracking-tighter">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            {{-- Tombol ini bisa diarahkan ke route pengembalian nantinya --}}
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-[9px] font-black uppercase hover:bg-indigo-700 transition-all shadow-md">
                                Kembalikan Buku
                            </button>
                        </td>
                    </tr>
                @empty
                    {{-- Tampilan jika tidak ada data sama sekali --}}
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center text-gray-400 italic font-bold">
                            Belum ada riwayat peminjaman buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Alert Sukses (Jika ada) --}}
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@endsection