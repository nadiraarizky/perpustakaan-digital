@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <a href="{{ route('buku.index') }}" class="text-indigo-400 hover:text-indigo-600 font-bold flex items-center transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
        <h2 class="text-2xl font-black text-indigo-900 uppercase italic">Tambah Koleksi Baru</h2>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-indigo-100/50 border border-indigo-50">
        <div class="flex items-center space-x-4 mb-10">
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                <i class="fas fa-book-medical text-xl"></i>
            </div>
            <div>
                <h4 class="text-xl font-black text-indigo-900 tracking-tight">Formulir Buku</h4>
                <p class="text-xs text-indigo-300 font-bold uppercase tracking-widest">Masukkan detail buku dengan benar</p>
            </div>
        </div>

        <form id="formBuku" action="{{ route('buku.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-indigo-300 uppercase mb-2 ml-1 tracking-widest">Judul Lengkap Buku</label>
                    <input type="text" name="judul" class="w-full rounded-2xl border-indigo-50 bg-indigo-50/30 focus:bg-white focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300 transition-all py-4 px-6 text-gray-700 font-medium placeholder:text-indigo-200" placeholder="Contoh: Laskar Pelangi" required>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-indigo-300 uppercase mb-2 ml-1 tracking-widest">Nama Penulis</label>
                        <input type="text" name="penulis" class="w-full rounded-2xl border-indigo-50 bg-indigo-50/30 focus:ring-4 focus:ring-indigo-100 transition-all py-4 px-6 text-gray-700 font-medium" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-indigo-300 uppercase mb-2 ml-1 tracking-widest">Penerbit</label>
                        <input type="text" name="penerbit" class="w-full rounded-2xl border-indigo-50 bg-indigo-50/30 focus:ring-4 focus:ring-indigo-100 transition-all py-4 px-6 text-gray-700 font-medium" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-indigo-300 uppercase mb-2 ml-1 tracking-widest">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="w-full rounded-2xl border-indigo-50 bg-indigo-50/30 focus:ring-4 focus:ring-indigo-100 transition-all py-4 px-6 text-gray-700 font-medium" value="2026" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-indigo-300 uppercase mb-2 ml-1 tracking-widest">Jumlah Stok</label>
                        <input type="number" name="stok" class="w-full rounded-2xl border-indigo-50 bg-indigo-50/30 focus:ring-4 focus:ring-indigo-100 transition-all py-4 px-6 text-gray-700 font-medium" value="1" min="1" required>
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="button" onclick="btnSimpan()" class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl transition-all shadow-xl shadow-indigo-200 uppercase tracking-widest text-sm flex items-center justify-center group active:scale-95">
                    <span>Simpan ke Katalog</span>
                    <i class="fas fa-check-circle ml-2 group-hover:scale-110 transition-transform"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Memasukkan script ke dalam stack agar tidak berantakan di file HTML akhir --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function btnSimpan() {
        const form = document.getElementById('formBuku');
        
        // Perbaikan: Gunakan checkValidity bawaan browser agar semua field 'required' diperiksa
        if (!form.checkValidity()) {
            form.reportValidity(); // Memunculkan tooltip peringatan bawaan browser
            return;
        }

        Swal.fire({
            title: 'Simpan Buku?',
            text: "Pastikan data sudah benar sebelum dimasukkan ke katalog.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#f43f5e',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            borderRadius: '2.5rem',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold uppercase tracking-widest text-xs',
                cancelButton: 'rounded-xl px-6 py-3 font-bold uppercase tracking-widest text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Loading state
                Swal.fire({
                    title: 'Memproses...',
                    html: 'Sedang menyimpan data ke server',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection