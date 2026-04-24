@extends('layouts.admin')

@section('content')
{{-- Container dibuat max-w-xl agar tampilan lebih kecil dan padat --}}
<div class="w-full max-w-xl mx-auto space-y-4 py-6">
    
    {{-- Header --}}
    <div class="text-center">
        <h1 class="text-2xl font-black text-indigo-950 uppercase italic tracking-tighter">Edit User</h1>
        <p class="text-indigo-400 text-[10px] font-bold uppercase tracking-widest">Perbarui informasi akun pengguna</p>
        <div class="h-1 w-12 bg-indigo-600 mt-2 mx-auto rounded-full"></div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-[1.5rem] shadow-lg shadow-indigo-100/50 border border-indigo-50 overflow-hidden">
        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" id="edit-form" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            {{-- Input Nama --}}
            <div class="space-y-1">
                <label class="flex items-center gap-2 text-[10px] font-black text-indigo-400 uppercase ml-1">
                    <i class="fas fa-user-circle text-indigo-300"></i> Nama Lengkap
                </label>
                <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" required 
                       class="w-full px-4 py-2.5 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-50 transition-all font-bold text-sm text-indigo-950 outline-none">
            </div>

            {{-- Input Email --}}
            <div class="space-y-1">
                <label class="flex items-center gap-2 text-[10px] font-black text-indigo-400 uppercase ml-1">
                    <i class="fas fa-envelope text-indigo-300"></i> Alamat Email
                </label>
                <input type="email" name="email" value="{{ old('email', $anggota->email) }}" required 
                       class="w-full px-4 py-2.5 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-50 transition-all font-bold text-sm text-indigo-950 outline-none">
            </div>

            {{-- Role & Password (Dibuat Berdampingan agar hemat ruang) --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="flex items-center gap-2 text-[10px] font-black text-indigo-400 uppercase ml-1">
                        <i class="fas fa-shield-alt text-indigo-300"></i> Role
                    </label>
                    <div class="relative">
                        <select name="role" required 
                                class="w-full px-4 py-2.5 bg-indigo-50/30 border border-indigo-100 rounded-xl font-bold text-sm text-indigo-950 cursor-pointer outline-none appearance-none">
                            <option value="Admin" {{ $anggota->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Petugas" {{ $anggota->role == 'Petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="Peminjam" {{ $anggota->role == 'Peminjam' ? 'selected' : '' }}>Peminjam</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-indigo-300 text-[10px] pointer-events-none"></i>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="flex items-center gap-2 text-[10px] font-black text-indigo-400 uppercase ml-1">
                        <i class="fas fa-key text-indigo-300"></i> Password Baru
                    </label>
                    <input type="password" name="password" placeholder="Opsional" 
                           class="w-full px-4 py-2.5 bg-indigo-50/30 border border-indigo-100 rounded-xl focus:border-indigo-400 font-bold text-sm text-indigo-950 outline-none">
                </div>
            </div>

            {{-- Info Box --}}
            <div class="flex items-center gap-2 px-3 py-2 bg-purple-50 rounded-lg border border-purple-100">
                <i class="fas fa-info-circle text-purple-500 text-[10px]"></i>
                <p class="text-[9px] font-bold text-purple-700 uppercase tracking-tighter">Biarkan password kosong jika tidak ingin diubah</p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('anggota.index') }}" class="px-4 py-2 text-gray-400 font-black text-[10px] uppercase tracking-widest hover:text-gray-600 transition-all">
                    Batal
                </a>
                <button type="button" id="btn-save" class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-md shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-save').addEventListener('click', function() {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Ingin menyimpan perubahan data user ini?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', // Warna Indigo
            cancelButtonColor: '#ef4444', // Warna Merah
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[1.5rem]'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Notifikasi Sukses
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Perubahan data sedang diproses.',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500,
                    customClass: {
                        popup: 'rounded-[1.5rem]'
                    }
                });

                // Submit form setelah jeda animasi
                setTimeout(() => {
                    document.getElementById('edit-form').submit();
                }, 1500);
            }
        });
    });
</script>
@endpush