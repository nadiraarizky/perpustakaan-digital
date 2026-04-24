@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-7 pb-10">
    {{-- Header Section --}}
    <div class="px-2">
        <h2 class="text-4xl font-black text-indigo-900 uppercase italic tracking-tighter leading-none">Edit Transaksi</h2>
        <p class="text-indigo-400 font-bold text-sm mt-2">Perbarui informasi peminjaman buku.</p>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-[3rem] shadow-sm border border-indigo-50 p-10">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Pilih Anggota --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-indigo-300 uppercase tracking-widest ml-1">Peminjam / Anggota</label>
                    <select name="anggota_id" class="w-full bg-indigo-50/50 border-none rounded-2xl px-6 py-4 text-indigo-900 font-bold focus:ring-2 focus:ring-indigo-500 transition-all">
                        @foreach($anggota as $a)
                            <option value="{{ $a->id }}" {{ $transaksi->anggota_id == $a->id ? 'selected' : '' }}>
                                {{ $a->nama }} ({{ $a->nim }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Buku --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-indigo-300 uppercase tracking-widest ml-1">Buku yang Dipinjam</label>
                    <select name="buku_id" class="w-full bg-indigo-50/50 border-none rounded-2xl px-6 py-4 text-indigo-900 font-bold focus:ring-2 focus:ring-indigo-500 transition-all">
                        @foreach($buku as $b)
                            <option value="{{ $b->id }}" {{ $transaksi->buku_id == $b->id ? 'selected' : '' }}>
                                {{ $b->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Pinjam --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-indigo-300 uppercase tracking-widest ml-1">Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" value="{{ $transaksi->tgl_pinjam }}" 
                        class="w-full bg-indigo-50/50 border-none rounded-2xl px-6 py-4 text-indigo-900 font-bold focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                {{-- Status --}}
                <div class="space-y-2">
                    <label class="text-xs font-black text-indigo-300 uppercase tracking-widest ml-1">Status Transaksi</label>
                    <select name="status" class="w-full bg-indigo-50/50 border-none rounded-2xl px-6 py-4 text-indigo-900 font-bold focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="pinjam" {{ $transaksi->status == 'pinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                        <option value="kembali" {{ $transaksi->status == 'kembali' ? 'selected' : '' }}>Sudah Kembali</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-10">
                <a href="{{ route('transaksi.index') }}" class="px-8 py-4 text-indigo-400 font-black text-xs uppercase tracking-widest hover:text-indigo-600 transition-all">
                    Batal
                </a>
                <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection