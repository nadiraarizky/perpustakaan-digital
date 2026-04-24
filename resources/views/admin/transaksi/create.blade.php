@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-7 pb-10">
    {{-- Header --}}
    <div class="px-2">
        <a href="{{ route('transaksi.index') }}" class="text-indigo-400 font-black text-[10px] uppercase tracking-widest hover:text-indigo-600 transition-all flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
        </a>
        <h2 class="text-4xl font-black text-indigo-900 uppercase italic tracking-tighter mt-4 leading-none">Pinjam Buku Baru</h2>
        <p class="text-indigo-400 font-bold text-sm mt-2">Input data peminjaman buku untuk anggota secara real-time.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-[3rem] shadow-xl shadow-indigo-100/50 border border-indigo-50 p-10">
        <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-7">
            @csrf
            
            {{-- Pilih Anggota --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Pilih Anggota (Peminjam)</label>
                <select name="anggota_id" required class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-6 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-600 transition-all outline-none appearance-none">
                    <option value="" disabled selected>Pilih Nama Anggota...</option>
                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }} ({{ $anggota->nim }})
                        </option>
                    @endforeach
                </select>
                @error('anggota_id') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
            </div>

            {{-- Pilih Buku --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Pilih Buku</label>
                <select name="buku_id" required class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-6 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-600 transition-all outline-none appearance-none">
                    <option value="" disabled selected>Pilih Judul Buku...</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                            {{ $buku->judul }} — Tersedia: {{ $buku->stok }} Eks
                        </option>
                    @endforeach
                </select>
                @error('buku_id') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal Pinjam --}}
            <div>
                <label class="block text-[10px] font-black text-indigo-300 uppercase tracking-[0.2em] mb-3 ml-1">Tanggal Peminjaman</label>
                <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required 
                       class="w-full bg-indigo-50/50 border-2 border-indigo-50 rounded-2xl px-6 py-4 text-sm font-bold text-indigo-900 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-600 transition-all outline-none">
                @error('tgl_pinjam') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 italic">{{ $message }}</p> @enderror
            </div>

            {{-- Submit Button --}}
            <div class="pt-4">
                <button type="submit" class="w-full py-5 bg-gradient-to-br from-indigo-600 to-indigo-800 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 hover:shadow-indigo-300 hover:scale-[1.01] active:scale-95 transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Simpan Transaksi Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection