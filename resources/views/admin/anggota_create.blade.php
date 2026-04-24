@extends('layouts.admin')

@section('content')
<div class="p-4 space-y-4">
    {{-- Container tetap max-w-lg agar ramping dan mungil --}}
    <div class="max-w-lg mx-auto bg-white rounded-[1.5rem] shadow-lg border border-indigo-50 overflow-hidden">
        <div class="p-6">
            <div class="mb-5 text-center">
                {{-- Judul dengan aksen Ungu Gelap --}}
                <h2 class="text-xl font-black text-indigo-950 uppercase italic tracking-tighter">Tambah Anggota</h2>
                <p class="text-indigo-400 font-bold text-[11px] mt-0.5">Lengkapi data diri calon anggota.</p>
            </div>

            <form action="{{ route('anggota.store') }}" method="POST" class="space-y-3">
                @csrf
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">NISN</label>
                        {{-- Input dengan aksen Ungu Muda --}}
                        <input type="text" name="nim" class="w-full px-3 py-2.5 bg-indigo-50 rounded-lg border-none focus:ring-2 focus:ring-indigo-100 font-bold text-indigo-900 text-xs placeholder-indigo-200" placeholder="00123456" required>
                    </div>
                    <div>
                        <label class="block text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full px-3 py-2.5 bg-indigo-50 rounded-lg border-none focus:ring-2 focus:ring-indigo-100 font-bold text-indigo-900 text-xs placeholder-indigo-200" placeholder="Nama Sesuai ID" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-3 py-2.5 bg-indigo-50 rounded-lg border-none focus:ring-2 focus:ring-indigo-100 font-bold text-indigo-900 text-xs" required>
                        <option value="" disabled selected>Pilih...</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Jurusan</label>
                    <input type="text" name="jurusan" class="w-full px-3 py-2.5 bg-indigo-50 rounded-lg border-none focus:ring-2 focus:ring-indigo-100 font-bold text-indigo-900 text-xs placeholder-indigo-200" placeholder="Contoh: RPL">
                </div>

                <div>
                    <label class="block text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" class="w-full px-3 py-2.5 bg-indigo-50 rounded-lg border-none focus:ring-2 focus:ring-indigo-100 font-bold text-indigo-900 text-xs placeholder-indigo-200" placeholder="08xxx">
                </div>

                <div class="pt-3.5 space-y-2">
                    {{-- Tombol Utama Ungu --}}
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-lg font-black shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95 text-xs uppercase tracking-wide">
                        Simpan Data
                    </button>
                    {{-- Tombol Batal --}}
                    <a href="{{ route('anggota.index') }}" class="w-full block text-center py-2.5 bg-gray-50 text-gray-400 rounded-lg font-bold text-[11px] hover:bg-indigo-100 hover:text-indigo-500 transition-all">
                        BATAL
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection