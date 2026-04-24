@extends('layouts.admin')

@section('content')
<div class="space-y-7 pb-10">
    {{-- Header --}}
    <div class="flex justify-between items-center px-2">
        <div>
            <h2 class="text-4xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Data Pengembalian</h2>
            <p class="text-indigo-400 font-bold text-sm mt-2">Daftar buku yang sudah dikembalikan secara real-time.</p>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-[3rem] shadow-xl shadow-indigo-100/50 border border-indigo-50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-indigo-50/30 text-indigo-300 font-black text-[10px] uppercase tracking-[0.2em]">
                    <th class="px-10 py-7">Peminjam</th>
                    <th class="px-6 py-7">Informasi Buku</th>
                    <th class="px-6 py-7">Tgl Pinjam</th>
                    <th class="px-6 py-7">Tgl Kembali</th>
                    <th class="px-6 py-7">Status</th>
                    <th class="px-10 py-7 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                @forelse($transaksis as $t)
                <tr class="group hover:bg-indigo-50/20 transition-all">
                    <td class="px-10 py-8">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-400 font-black text-lg">
                                {{ substr($t->anggota->nama ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-indigo-900 font-black leading-tight">{{ $t->anggota->nama ?? 'Anggota Terhapus' }}</p>
                                <p class="text-indigo-300 text-[10px] font-bold tracking-widest mt-1">{{ $t->anggota->nim ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-8">
                        <p class="text-indigo-900 font-black leading-tight uppercase">{{ $t->buku->judul ?? 'Buku Terhapus' }}</p>
                        <p class="text-indigo-400 text-[10px] font-bold italic mt-1">{{ $t->buku->penulis ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-8">
                        <span class="text-indigo-500 font-black text-xs uppercase">{{ \Carbon\Carbon::parse($t->tgl_pinjam)->format('d M Y') }}</span>
                    </td>
                    <td class="px-6 py-8 text-emerald-500 font-black text-xs uppercase">
                        {{ $t->tgl_kembali ? \Carbon\Carbon::parse($t->tgl_kembali)->format('d M Y') : '-' }}
                    </td>
                    <td class="px-6 py-8">
                        <span class="px-4 py-2 bg-emerald-50 text-emerald-500 rounded-full font-black text-[9px] uppercase tracking-widest border border-emerald-100 flex items-center w-fit gap-2">
                            <i class="fas fa-check-circle"></i> Selesai
                        </span>
                    </td>
                    <td class="px-10 py-8">
                        <div class="flex justify-end">
                            <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus permanen riwayat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-3 bg-rose-50 text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm active:scale-95">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-10 py-20 text-center">
                        <p class="text-indigo-200 font-bold italic text-sm">Belum ada data pengembalian.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection