@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('transaksi.index') }}" class="text-indigo-400 font-bold text-xs uppercase tracking-widest hover:text-indigo-600 transition-all">
            ← Kembali ke Riwayat
        </a>
        <h2 class="text-3xl font-black text-indigo-900 uppercase italic tracking-tighter mt-2">Pinjam Buku Baru</h2>
        <p class="text-indigo-400 font-bold text-sm">Input data peminjaman buku untuk anggota.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-indigo-100/50 border border-indigo-50 p-10">
        <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
            @csrf
            
            {{-- Pilih Anggota --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Pilih Anggota (Peminjam)</label>
                <select name="anggota_id" required class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-5 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-200 transition-all outline-none">
                    <option value="" disabled selected>Pilih Nama Anggota...</option>
                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}">{{ $anggota->nama }} ({{ $anggota->nim }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Pilih Buku --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Pilih Buku</label>
                <select name="buku_id" required class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-5 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-200 transition-all outline-none">
                    <option value="" disabled selected>Pilih Judul Buku...</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}">{{ $buku->judul }} - Stok: {{ $buku->stok }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal Pinjam --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Tanggal Peminjaman</label>
                <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" required 
                       class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-5 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-200 transition-all outline-none">
            </div>

            {{-- Submit Button --}}
            <div class="pt-4">
                <button type="submit" class="w-full py-5 bg-gradient-to-r from-indigo-600 to-purple-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 hover:scale-[1.02] active:scale-95 transition-all">
                    Simpan Transaksi Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection