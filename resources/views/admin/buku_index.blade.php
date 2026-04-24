@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    {{-- Bagian Header & Pencarian --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-indigo-900 uppercase italic">Katalog Buku</h2>
            <p class="text-indigo-400 font-medium mt-1 text-lg">Daftar lengkap koleksi perpustakaan digital.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto">
            {{-- FITUR PENCARIAN BARU --}}
            <form action="{{ route('buku.index') }}" method="GET" class="relative group w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul atau penulis..." 
                    class="w-full pl-12 pr-4 py-4 bg-white border border-indigo-50 rounded-2xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all group-hover:shadow-md font-medium text-indigo-900">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-indigo-300 transition-colors group-focus-within:text-indigo-500"></i>
            </form>

            <a href="{{ route('buku.create') }}" class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all flex justify-center items-center group active:scale-95">
                <i class="fas fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Tambah Data
            </a>
        </div>
    </div>

    {{-- Tabel Katalog --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-indigo-50 overflow-hidden">
        <table class="min-w-full">
            <thead>
                <tr class="bg-indigo-50/50">
                    <th class="px-10 py-5 text-left text-[10px] font-black text-indigo-300 uppercase tracking-widest">Informasi Buku</th>
                    <th class="px-10 py-5 text-left text-[10px] font-black text-indigo-300 uppercase tracking-widest">Penerbit</th>
                    <th class="px-10 py-5 text-center text-[10px] font-black text-indigo-300 uppercase tracking-widest">Stok</th>
                    <th class="px-10 py-5 text-center text-[10px] font-black text-indigo-300 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                @forelse($bukus as $buku)
                <tr class="hover:bg-indigo-50/20 transition-colors group">
                    <td class="px-10 py-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-black text-lg mr-5 group-hover:bg-indigo-600 group-hover:text-white transition-all shrink-0">
                                {{ substr($buku->judul, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-indigo-950 text-lg leading-tight">{{ $buku->judul }}</p>
                                <p class="text-xs text-indigo-400 font-bold uppercase tracking-tighter">{{ $buku->penulis }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-6 text-sm text-gray-500 font-medium italic">
                        <span class="block font-bold text-gray-700 not-italic uppercase tracking-tighter">{{ $buku->penerbit }}</span>
                        <span>Tahun: {{ $buku->tahun_terbit }}</span>
                    </td>
                    <td class="px-10 py-6 text-center">
                        <span class="px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl text-xs font-black border border-emerald-200">
                            {{ $buku->stok }} UNIT
                        </span>
                    </td>
                    <td class="px-10 py-6 text-center">
                        <div class="flex justify-center space-x-2">
                            {{-- Tombol Edit (Pastikan route tersedia) --}}
                            <a href="{{ route('buku.edit', $buku->id) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-400 hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            {{-- Form Hapus --}}
                            <form id="delete-form-{{ $buku->id }}" action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete({{ $buku->id }})" class="w-10 h-10 flex items-center justify-center rounded-xl bg-rose-50 text-rose-400 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-10 py-32 text-center">
                        <div class="flex flex-col items-center opacity-20">
                            <i class="fas fa-search text-7xl mb-4 text-indigo-300"></i>
                            <p class="font-black uppercase tracking-[0.3em] text-sm text-indigo-900">
                                {{ request('search') ? 'Hasil tidak ditemukan' : 'Belum ada koleksi buku' }}
                            </p>
                            <p class="text-xs font-bold mt-2">Gunakan kata kunci lain atau klik "Tambah Data".</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SCRIPT SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Alert Selamat setelah Simpan Data
    @if(session('success_tambah'))
        Swal.fire({
            icon: 'success',
            title: 'Selamat!',
            text: "{{ session('success_tambah') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-[2.5rem]',
                title: 'font-black text-indigo-900',
                htmlContainer: 'font-bold text-indigo-400'
            }
        });
    @endif

    // 2. Alert setelah Hapus Data
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-[2rem]'
            }
        });
    @endif

    // 3. Konfirmasi Hapus Modern
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Buku?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e', 
            cancelButtonColor: '#6366f1',  
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold uppercase text-xs tracking-widest',
                cancelButton: 'rounded-xl px-6 py-3 font-bold uppercase text-xs tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection