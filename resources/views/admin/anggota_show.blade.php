@extends('layouts.admin')

@section('content')
<div class="p-8">
    {{-- Container Utama: Berbentuk Memanjang (Horizontal) --}}
    <div class="max-w-4xl mx-auto bg-white rounded-[2rem] shadow-sm border border-indigo-50 overflow-hidden flex items-stretch">
        
        {{-- Bagian Kiri: Foto/Avatar --}}
        <div class="w-32 bg-indigo-600 flex flex-col items-center justify-center p-4">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl font-black shadow-inner backdrop-blur-sm">
                {{ substr($anggota->nama, 0, 1) }}
            </div>
            <div class="mt-4 px-3 py-1 bg-white/10 rounded-full">
                <p class="text-[8px] font-black text-white uppercase tracking-widest text-center">Anggota</p>
            </div>
        </div>

        {{-- Bagian Kanan: Informasi Lengkap --}}
        <div class="flex-1 p-8 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-black text-indigo-950 uppercase italic tracking-tighter leading-none">{{ $anggota->nama }}</h2>
                    <p class="text-indigo-400 font-bold text-xs mt-1 tracking-widest">{{ $anggota->nim }}</p>
                </div>
                {{-- Status Badge --}}
                <div class="flex items-center bg-emerald-50 px-3 py-1.5 rounded-xl">
                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 animate-pulse"></div>
                    <span class="text-[9px] font-black text-emerald-600 uppercase italic">Status: Aktif</span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-8 mt-8">
                <div class="space-y-1">
                    <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest">Jenis Kelamin</p>
                    <p class="font-bold text-indigo-900 text-sm">{{ $anggota->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest">Jurusan</p>
                    <p class="font-bold text-indigo-900 text-sm uppercase italic">{{ $anggota->jurusan }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[9px] font-black text-indigo-300 uppercase tracking-widest">Kontak</p>
                    <p class="font-bold text-indigo-900 text-sm">{{ $anggota->no_telp ?? '-' }}</p>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 pt-6 border-t border-indigo-50 flex justify-end space-x-3">
                <a href="{{ route('anggota.index') }}" class="px-6 py-2.5 bg-gray-50 text-gray-400 rounded-xl font-black text-[10px] uppercase hover:bg-indigo-50 hover:text-indigo-600 transition-all">
                    Tutup
                </a>
                <a href="{{ route('anggota.edit', $anggota->id) }}" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-black text-[10px] uppercase shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">
                    Edit Data Anggota
                </a>
            </div>
        </div>
    </div>
</div>
@endsection