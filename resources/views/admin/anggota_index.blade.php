@extends('layouts.admin')

@section('content')
<div class="w-full space-y-6">
    
    {{-- Header Halaman --}}
    <div class="mb-4">
        <h1 class="text-3xl font-black text-indigo-950 uppercase italic tracking-tighter">Manajemen User</h1>
        <div class="h-1.5 w-20 bg-indigo-600 mt-1 rounded-full"></div>
    </div>

    {{-- Alert Berhasil --}}
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-2xl font-bold flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        
        {{-- SISI KIRI: FORM TAMBAH USER --}}
        <div class="xl:col-span-4 lg:sticky lg:top-8">
            <div class="bg-white rounded-[1.5rem] shadow-sm border border-indigo-50 overflow-hidden">
                <div class="px-6 py-5 border-b border-indigo-50 bg-indigo-50/10 text-center">
                    <h3 class="text-indigo-600 font-black uppercase text-xs tracking-widest">Tambah User Baru</h3>
                </div>
                
                <form action="{{ route('anggota.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-black text-indigo-400 uppercase mb-2 ml-1">Nama Lengkap</label>
                        {{-- Atribut 'name' tetap 'nama' agar sesuai dengan request di Controller --}}
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama" required 
                               class="w-full px-4 py-3 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50 transition-all font-bold text-sm text-indigo-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-indigo-400 uppercase mb-2 ml-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required 
                               class="w-full px-4 py-3 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50 transition-all font-bold text-sm text-indigo-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-indigo-400 uppercase mb-2 ml-1">Password</label>
                        <input type="password" name="password" placeholder="••••••••" required 
                               class="w-full px-4 py-3 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50 transition-all font-bold text-sm text-indigo-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-indigo-400 uppercase mb-2 ml-1">Role (Level)</label>
                        <select name="role" required class="w-full px-4 py-3 bg-indigo-50/30 border border-indigo-100 rounded-xl font-bold text-sm text-indigo-900 outline-none cursor-pointer">
                            <option value="Admin">Admin</option>
                            <option value="Petugas">Petugas</option>
                            <option value="Peminjam" selected>Peminjam</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-4 bg-[#4c1d95] hover:bg-indigo-700 text-white rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-indigo-100 transition-all active:scale-95">
                        <i class="fas fa-plus-circle mr-1"></i> Simpan User
                    </button>
                </form>
            </div>
        </div>

        {{-- SISI KANAN: TABEL DAFTAR USER --}}
        <div class="xl:col-span-8">
            <div class="bg-white rounded-[1.5rem] shadow-sm border border-indigo-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-indigo-600 text-white text-left">
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest">Informasi User</th>
                                <th class="px-6 py-5 text-xs font-black uppercase tracking-widest">Email</th>
                                <th class="px-6 py-5 text-center text-xs font-black uppercase tracking-widest">Role</th>
                                <th class="px-6 py-5 text-center text-xs font-black uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-indigo-50">
                            @forelse($anggotas as $item)
                            <tr class="hover:bg-indigo-50/40 transition-all group">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        {{-- Kotak Ungu dengan Inisial (Diubah ke $item->name) --}}
                                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-black text-lg shadow-md group-hover:rotate-3 transition-all">
                                            {{ strtoupper(substr($item->name ?? 'U', 0, 1)) }}
                                        </div>
                                        {{-- Teks Nama (Diubah ke $item->name) --}}
                                        <div>
                                            <p class="font-black text-indigo-950 text-sm uppercase tracking-tight">
                                                {{ $item->name ?? 'Nama Tidak Set' }}
                                            </p>
                                            <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-widest">User Aktif</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="text-sm font-bold text-indigo-600/80">{{ $item->email }}</span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    @php
                                        $color = $item->role == 'Admin' ? 'bg-rose-500' : ($item->role == 'Petugas' ? 'bg-amber-400' : 'bg-emerald-500');
                                    @endphp
                                    <span class="{{ $color }} text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">
                                        {{ $item->role ?? 'Peminjam' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('anggota.edit', $item->id) }}" class="w-10 h-10 flex items-center justify-center bg-amber-50 text-amber-500 rounded-xl hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('anggota.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            {{-- data-nama diubah ke $item->name agar SweetAlert benar --}}
                                            <button type="button" 
                                                    class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm btn-delete" 
                                                    data-nama="{{ $item->name }}" 
                                                    data-id="{{ $item->id }}">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-30">
                                        <i class="fas fa-users-slash text-4xl mb-2 text-indigo-300"></i>
                                        <p class="text-indigo-950 italic text-sm font-black">DATABASE USER KOSONG</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const nama = this.getAttribute('data-nama');
            const id = this.getAttribute('data-id');
            
            Swal.fire({
                title: 'HAPUS USER?',
                text: `Data "${nama}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4c1d95',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'YA, HAPUS!',
                cancelButtonText: 'BATAL',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl font-bold uppercase text-xs tracking-widest py-3 px-6',
                    cancelButton: 'rounded-xl font-bold uppercase text-xs tracking-widest py-3 px-6'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        });
    });
</script>
@endpush