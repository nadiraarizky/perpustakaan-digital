@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-indigo-950 uppercase italic tracking-tighter">Riwayat & Pengembalian</h1>
        <div class="h-1.5 w-20 bg-indigo-600 mt-1 rounded-full"></div>
        <p class="text-indigo-500 font-bold uppercase tracking-widest text-[10px] mt-2">Daftar buku yang sedang kamu pinjam</p>
    </div>

    <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-indigo-100/50 border border-indigo-50">
        <table class="w-full text-left border-collapse">
            <thead class="bg-indigo-50/50">
                <tr>
                    <th class="px-8 py-6 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Informasi Buku</th>
                    <th class="px-8 py-6 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Waktu Pinjam</th>
                    <th class="px-8 py-6 text-[10px] font-black text-indigo-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-6 text-[10px] font-black text-indigo-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50">
                @forelse($riwayat as $item)
                    <tr class="hover:bg-indigo-50/30 transition-all group">
                        {{-- Info Buku --}}
                        <td class="px-8 py-6">
                            <div class="font-black text-indigo-950 uppercase text-xs group-hover:text-indigo-600 transition-colors">
                                {{ $item->buku->judul ?? 'Buku Tidak Ditemukan' }}
                            </div>
                            <div class="text-[9px] text-indigo-400 font-bold uppercase italic mt-0.5">
                                {{ $item->buku->penulis ?? '-' }}
                            </div>
                        </td>
                        
                        {{-- Tanggal --}}
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-500">
                                    <i class="far fa-calendar-check text-xs"></i>
                                </div>
                                <span class="text-[10px] font-black text-indigo-900/70">{{ $item->tgl_pinjam }}</span>
                            </div>
                        </td>
                        
                        {{-- Status Badge --}}
                        <td class="px-8 py-6">
                            @php
                                // Logika warna badge berdasarkan status
                                $isKembali = in_array(strtoupper($item->status), ['KEMBALI', 'DIKEMBALIKAN']);
                                $badgeClass = $isKembali 
                                    ? 'bg-emerald-50 text-emerald-600 border-emerald-100' 
                                    : 'bg-amber-50 text-amber-600 border-amber-100';
                            @endphp
                            <span class="px-4 py-1.5 {{ $badgeClass }} rounded-xl text-[9px] font-black uppercase tracking-widest border shadow-sm">
                                <i class="fas {{ $isKembali ? 'fa-check-circle' : 'fa-clock' }} mr-1"></i>
                                {{ $item->status }}
                            </span>
                        </td>
                        
                        {{-- Tombol Aksi --}}
                        <td class="px-8 py-6 text-right">
                            @if(!$isKembali)
                                {{-- Tombol hanya muncul jika BELUM KEMBALI --}}
                                <button type="button" 
                                        onclick="konfirmasiKembali('{{ $item->id }}', '{{ $item->buku->judul ?? 'Buku ini' }}')"
                                        class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all shadow-md active:scale-95">
                                    <i class="fas fa-undo-alt mr-1"></i> Kembalikan Buku
                                </button>

                                {{-- Form Tersembunyi --}}
                                <form id="form-kembali-{{ $item->id }}" action="{{ route('user.kembali.store', $item->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('PUT')
                                </form>
                            @else
                                {{-- Jika sudah kembali, tampilkan teks keterangan --}}
                                <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest italic">
                                    <i class="fas fa-check"></i> Transaksi Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-8 py-24 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-indigo-50 rounded-[2rem] flex items-center justify-center mb-6 rotate-12 group-hover:rotate-0 transition-transform">
                                    <i class="fas fa-book-reader text-3xl text-indigo-200"></i>
                                </div>
                                <p class="text-indigo-950 font-black uppercase italic tracking-tighter text-xl">Belum Ada Riwayat</p>
                                <p class="text-gray-400 font-bold text-xs mt-1">Kamu belum meminjam buku apa pun saat ini.</p>
                                <a href="{{ route('user.peminjaman') }}" class="mt-8 px-8 py-3 bg-indigo-600 text-white rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all">
                                    Cari Buku Sekarang <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SweetAlert Konfirmasi --}}
<script>
    function konfirmasiKembali(id, judul) {
        Swal.fire({
            title: 'KEMBALIKAN BUKU?',
            text: `Apakah kamu ingin mengembalikan buku "${judul}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#f43f5e',
            confirmButtonText: 'YA, KEMBALIKAN!',
            cancelButtonText: 'BATAL',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-bold uppercase text-xs tracking-widest py-3 px-6',
                cancelButton: 'rounded-xl font-bold uppercase text-xs tracking-widest py-3 px-6'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-kembali-' + id).submit();
            }
        })
    }
</script>
@endsection