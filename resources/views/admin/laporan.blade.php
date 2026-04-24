@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 px-4 pb-10 main-content-laporan">
    
    {{-- HEADER & ACTION --}}
    <div class="flex justify-between items-end px-2 print:hidden">
        <div>
            <h1 class="text-3xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Laporan Sistem</h1>
            <p class="text-rose-500 font-bold text-xs mt-1 tracking-wide">Rekapitulasi data perpustakaan digital</p>
        </div>
        {{-- Tombol sekarang mengarah ke Route PDF untuk download otomatis --}}
        <a href="{{ route('laporan.download') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-2 active:scale-95">
            <i class="fas fa-file-pdf"></i> Cetak Laporan PDF
        </a>
    </div>

    {{-- KOP SURAT FORMAL (Hanya muncul saat PRINT) --}}
    <div class="hidden print:block text-center border-b-4 border-double border-indigo-900 pb-4 mb-6">
        <h1 class="text-2xl font-bold uppercase text-indigo-900">Laporan Peminjaman Buku</h1>
        <p class="text-sm font-medium text-gray-600">Sistem Informasi Perpustakaan Digital</p>
        <p class="text-xs text-gray-500 italic">Jl. Percetakan Negara No. 123, Indonesia | Tahun 2026</p>
        
        <div class="text-left mt-6 text-sm space-y-1">
            <p><strong>Perihal:</strong> Laporan Riwayat Peminjaman Alat & Buku</p>
            <p><strong>Tanggal Cetak:</strong> {{ date('d/m/Y') }}</p>
        </div>
    </div>

    {{-- RINGKASAN LAPORAN (STATISTIK) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stat-container">
        <div class="bg-white p-6 rounded-xl md:rounded-[2rem] border border-indigo-50 shadow-sm stat-card">
            <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest leading-none mb-2">Total Koleksi</p>
            <h3 class="text-3xl font-black text-indigo-900">{{ $totalBuku }} <span class="text-xs opacity-50 font-bold">Buku</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl md:rounded-[2rem] border border-indigo-50 shadow-sm stat-card">
            <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest leading-none mb-2">Total Anggota</p>
            <h3 class="text-3xl font-black text-indigo-900">{{ $totalAnggota }} <span class="text-xs opacity-50 font-bold">Siswa</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl md:rounded-[2rem] border border-indigo-50 shadow-sm border-l-4 border-l-rose-500 stat-card">
            <p class="text-[9px] font-black text-rose-300 uppercase tracking-widest leading-none mb-2">Peminjaman Aktif</p>
            <h3 class="text-3xl font-black text-rose-500">{{ $pinjamAktif }} <span class="text-xs opacity-50 font-bold">Transaksi</span></h3>
        </div>
    </div>

    {{-- TABEL RINCIAN --}}
    <div class="bg-white rounded-xl md:rounded-[2.5rem] shadow-sm border border-indigo-50 overflow-hidden table-container">
        <div class="bg-indigo-50/30 px-8 py-5 border-b border-indigo-50 flex justify-between items-center table-header-print">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse print:hidden"></div>
                <span class="text-[11px] font-black text-indigo-900 uppercase tracking-widest">Log Transaksi Terakhir</span>
            </div>
            <span class="text-[10px] font-bold text-indigo-400 italic bg-white px-3 py-1 rounded-full border border-indigo-50 shadow-sm">
                Per Tanggal: {{ date('d M Y') }}
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-white text-[10px] font-black uppercase tracking-[0.2em] bg-indigo-600 print:bg-indigo-600">
                        <th class="px-8 py-4 border border-indigo-700 text-center w-12">No</th>
                        <th class="px-8 py-4 border border-indigo-700">Peminjam</th>
                        <th class="px-8 py-4 border border-indigo-700">Informasi Buku</th>
                        <th class="px-8 py-4 border border-indigo-700 text-center">Tanggal Pinjam</th>
                        <th class="px-8 py-4 border border-indigo-700 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-50">
                    @forelse($transaksi as $index => $t)
                    <tr class="group hover:bg-indigo-50/20 transition-all print:border border-gray-200">
                        <td class="px-8 py-4 text-center font-bold text-indigo-900 border-x print:border-gray-200">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-8 py-4 border-x print:border-gray-200">
                            <p class="text-sm font-black text-indigo-950 uppercase italic leading-none">
                                {{ $t->anggota->nama ?? 'Anggota Terhapus' }}
                            </p>
                            <p class="text-[10px] text-indigo-400 font-bold mt-1.5 tracking-widest flex items-center gap-1">
                                <span class="opacity-50">ID:</span> {{ $t->anggota->nim ?? $t->anggota_id }}
                            </p>
                        </td>
                        <td class="px-8 py-4 border-x print:border-gray-200">
                            <p class="text-sm font-black text-indigo-900 leading-tight uppercase">
                                {{ $t->buku->judul ?? 'Buku Terhapus' }}
                            </p>
                            <p class="text-[10px] text-indigo-400 font-bold mt-1 italic opacity-70">
                                {{ $t->buku->penulis ?? '-' }}
                            </p>
                        </td>
                        <td class="px-8 py-4 text-center border-x print:border-gray-200">
                            <span class="text-sm font-bold text-indigo-900 uppercase">
                                {{ $t->tgl_pinjam ? date('d M Y', strtotime($t->tgl_pinjam)) : '-' }}
                            </span>
                        </td>
                        <td class="px-8 py-4 text-center border-x print:border-gray-200">
                            @if($t->status == 'pinjam')
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-100 badge-print">
                                    SEDANG DIPINJAM
                                </span>
                            @else
                                <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100 badge-print">
                                    SUDAH KEMBALI
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <p class="text-indigo-300 font-bold italic text-sm">Belum ada data transaksi untuk ditampilkan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TANDA TANGAN (Hanya muncul saat PRINT) --}}
    <div class="hidden print:grid grid-cols-3 mt-12 text-center">
        <div class="col-start-3">
            <p class="text-sm text-gray-600 italic">Dicetak pada: {{ date('d F Y') }}</p>
            <p class="text-sm font-bold uppercase mt-2 mb-20">Mengetahui, Admin</p>
            <div class="border-b-2 border-indigo-900 w-48 mx-auto"></div>
            <p class="text-xs mt-2 text-indigo-900 font-bold uppercase">( {{ auth()->user()->name }} )</p>
        </div>
    </div>
</div>

<style>
    @media print {
        nav, aside, #sidebar, .print\:hidden, a[href*="download"] { 
            display: none !important; 
        }

        body, main { 
            background: white !important; 
            margin: 0 !important; 
            padding: 0 !important;
        }

        .main-content-laporan {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 15mm !important;
        }

        .stat-container {
            display: flex !important;
            flex-direction: row !important;
            gap: 15px !important;
            margin-bottom: 20px !important;
        }

        .stat-card {
            flex: 1 !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            padding: 12px !important;
        }

        .table-container {
            border-radius: 0 !important;
            border: 1px solid #000 !important;
        }

        table { border-collapse: collapse !important; }
        
        /* Force background colors in print */
        thead tr { 
            background-color: #4f46e5 !important; 
            color: white !important;
            -webkit-print-color-adjust: exact;
        }

        .badge-print {
            border: 1px solid #ddd !important;
            font-weight: bold !important;
            -webkit-print-color-adjust: exact;
        }
        
        .text-amber-600 { color: #d97706 !important; }
        .text-emerald-600 { color: #059669 !important; }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }
    }
</style>
@endsection