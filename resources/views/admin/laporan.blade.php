@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 px-4">
    
    {{-- HEADER & ACTION --}}
    <div class="flex justify-between items-end px-2 print:hidden">
        <div>
            <h1 class="text-3xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Laporan Sistem</h1>
            <p class="text-rose-500 font-bold text-xs mt-1 tracking-wide">Rekapitulasi data perpustakaan digital</p>
        </div>
        <button onclick="window.print()" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-2">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
    </div>

    {{-- RINGKASAN LAPORAN (STATISTIK) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-indigo-50 shadow-sm">
            <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest">Total Koleksi</p>
            <h3 class="text-3xl font-black text-indigo-900 mt-1">{{ $totalBuku }} <span class="text-xs opacity-50">Buku</span></h3>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-indigo-50 shadow-sm">
            <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest">Total Anggota</p>
            <h3 class="text-3xl font-black text-indigo-900 mt-1">{{ $totalAnggota }} <span class="text-xs opacity-50">Siswa</span></h3>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-indigo-50 shadow-sm border-l-4 border-l-rose-500">
            <p class="text-[9px] font-black text-rose-300 uppercase tracking-widest">Peminjaman Aktif</p>
            <h3 class="text-3xl font-black text-rose-500 mt-1">{{ $pinjamAktif }} <span class="text-xs opacity-50">Transaksi</span></h3>
        </div>
    </div>

    {{-- TABEL RINCIAN --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-indigo-50 overflow-hidden">
        <div class="bg-indigo-50/30 px-8 py-4 border-b border-indigo-50 flex justify-between items-center">
            <span class="text-[11px] font-black text-indigo-900 uppercase tracking-widest">Log Transaksi Terakhir</span>
            <span class="text-[10px] font-bold text-indigo-400 italic">Per Tanggal: {{ date('d M Y') }}</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-indigo-300 text-[10px] font-black uppercase tracking-widest border-b border-indigo-50">
                        <th class="px-8 py-6">Peminjam</th>
                        <th class="px-8 py-6">Buku</th>
                        <th class="px-8 py-6">Tanggal Pinjam</th>
                        <th class="px-8 py-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-50">
                    @forelse($transaksi as $t)
                    <tr class="group hover:bg-indigo-50/30 transition-colors">
                        <td class="px-8 py-5">
                            {{-- Relasi ke Anggota (via user() di Model) --}}
                            <p class="text-sm font-black text-indigo-950 uppercase italic leading-none">
                                {{ $t->user->nama ?? 'Nama Tidak Ada' }}
                            </p>
                            <p class="text-[10px] text-indigo-400 font-bold mt-1 tracking-tight">
                                ID: {{ $t->anggota_id }}
                            </p>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-sm font-black text-indigo-900 leading-none uppercase">
                                {{ $t->buku->judul ?? 'Buku Terhapus' }}
                            </p>
                            <p class="text-[10px] text-indigo-400 font-bold mt-1 italic">
                                {{ $t->buku->penulis ?? '-' }}
                            </p>
                        </td>
                        <td class="px-8 py-5 text-sm font-bold text-indigo-900">
                            {{-- Sesuaikan dengan nama kolom tgl_pinjam --}}
                            {{ $t->tgl_pinjam ? date('d M Y', strtotime($t->tgl_pinjam)) : '-' }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $t->status == 'pinjam' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                                {{ $t->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-indigo-300 font-bold italic text-sm">
                            Belum ada data transaksi untuk ditampilkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS KHUSUS PRINT --}}
<style>
    @media print {
        /* Sembunyikan elemen yang tidak perlu saat diprint */
        nav, .sidebar, button, .print\:hidden { display: none !important; }
        
        /* Reset background dan layout agar hemat tinta */
        .bg-indigo-600, .bg-rose-500, .bg-indigo-50\/30 { 
            background-color: transparent !important; 
            color: black !important; 
        }
        
        .max-w-5xl { max-width: 100% !important; margin: 0 !important; width: 100% !important; }
        .shadow-sm { box-shadow: none !important; border: 1px solid #ddd !important; }
        
        /* Pastikan tabel terlihat jelas */
        table { width: 100% !important; border-collapse: collapse !important; }
        th, td { border-bottom: 1px solid #eee !important; }
    }
</style>
@endsection