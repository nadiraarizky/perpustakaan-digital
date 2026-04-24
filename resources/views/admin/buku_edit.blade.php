@extends('layouts.admin')

@section('content')
<div class="flex justify-center items-start pt-4">
    {{-- Kita kunci lebarnya di max-w-xl (sekitar 500-600px) supaya tidak melar --}}
    <div class="w-full max-w-xl space-y-6">
        
        {{-- Header yang lebih simpel --}}
        <div class="text-center">
            <h2 class="text-2xl font-black text-indigo-900 uppercase italic tracking-tighter">Edit Data Buku</h2>
            <p class="text-indigo-400 font-bold text-[10px] uppercase tracking-widest mt-1">Perbarui koleksi perpustakaan</p>
        </div>

        {{-- Card Form yang lebih compact --}}
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-100/50 border border-indigo-50/50 p-8">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Judul Buku --}}
                <div class="space-y-2">
                    <label class="text-[9px] font-black text-indigo-300 uppercase tracking-widest ml-3">Judul Lengkap</label>
                    <input type="text" name="judul" value="{{ $buku->judul }}" 
                        class="w-full px-5 py-3 bg-indigo-50/50 border-none rounded-xl font-bold text-indigo-950 focus:ring-2 focus:ring-indigo-500 text-sm" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- Penulis --}}
                    <div class="space-y-2">
                        <label class="text-[9px] font-black text-indigo-300 uppercase tracking-widest ml-3">Penulis</label>
                        <input type="text" name="penulis" value="{{ $buku->penulis }}"
                            class="w-full px-5 py-3 bg-indigo-50/50 border-none rounded-xl font-bold text-indigo-950 focus:ring-2 focus:ring-indigo-500 text-sm" required>
                    </div>

                    {{-- Penerbit --}}
                    <div class="space-y-2">
                        <label class="text-[9px] font-black text-indigo-300 uppercase tracking-widest ml-3">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ $buku->penerbit }}"
                            class="w-full px-5 py-3 bg-indigo-50/50 border-none rounded-xl font-bold text-indigo-950 focus:ring-2 focus:ring-indigo-500 text-sm" required>
                    </div>

                    {{-- Tahun Terbit --}}
                    <div class="space-y-2">
                        <label class="text-[9px] font-black text-indigo-300 uppercase tracking-widest ml-3">Tahun</label>
                        <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}"
                            class="w-full px-5 py-3 bg-indigo-50/50 border-none rounded-xl font-bold text-indigo-950 focus:ring-2 focus:ring-indigo-500 text-sm" required>
                    </div>

                    {{-- Stok --}}
                    <div class="space-y-2">
                        <label class="text-[9px] font-black text-indigo-300 uppercase tracking-widest ml-3">Stok</label>
                        <input type="number" name="stok" value="{{ $buku->stok }}"
                            class="w-full px-5 py-3 bg-indigo-50/50 border-none rounded-xl font-bold text-indigo-950 focus:ring-2 focus:ring-indigo-500 text-sm" required>
                    </div>
                </div>

                {{-- Action Buttons yang lebih ramping --}}
                <div class="flex flex-col gap-3 pt-4">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-black text-[10px] uppercase tracking-[0.2em] shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('buku.index') }}" class="w-full py-3 bg-rose-50 text-rose-500 rounded-xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-rose-500 hover:text-white transition-all text-center border border-rose-100">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection