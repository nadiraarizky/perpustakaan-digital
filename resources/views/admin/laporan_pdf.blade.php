<!DOCTYPE html>
<html>
<head>
    <title>Laporan Perpustakaan</title>
    <style>
        /* DomPDF butuh CSS standar, tidak bisa pakai Tailwind */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #1e1b4b; padding-bottom: 10px; }
        .header h1 { text-transform: uppercase; margin: 0; color: #1e1b4b; }
        .header p { margin: 2px 0; }
        
        .info-table { width: 100%; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4f46e5; color: white; text-transform: uppercase; padding: 10px; border: 1px solid #3730a3; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        
        .badge { padding: 3px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .status-pinjam { color: #b45309; background-color: #fef3c7; }
        .status-kembali { color: #047857; background-color: #ecfdf5; }

        .footer { margin-top: 40px; }
        .signature { float: right; width: 200px; text-align: center; }
        .space { height: 70px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Peminjaman Buku</h1>
        <p>Sistem Informasi Perpustakaan Digital</p>
        <p style="font-size: 10px; color: #666;">Jl. Percetakan Negara No. 123, Indonesia | Dicetak: {{ $tglCetak }}</p>
    </div>

    <table class="info-table" style="border: none;">
        <tr style="border: none;">
            <td style="border: none; width: 50%;">
                <strong>Perihal:</strong> Rekapitulasi Riwayat Transaksi<br>
                <strong>Total Data:</strong> {{ count($transaksi) }} Baris
            </td>
            <td style="border: none; text-align: right;">
                <strong>Status Laporan:</strong> Resmi/Digital
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Peminjam</th>
                <th width="40%">Informasi Buku</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $index => $t)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <span class="font-bold uppercase">{{ $t->anggota->nama ?? 'N/A' }}</span><br>
                    <small>ID: {{ $t->anggota->nim ?? '-' }}</small>
                </td>
                <td>
                    <span class="font-bold uppercase">{{ $t->buku->judul ?? 'N/A' }}</span><br>
                    <small>Penulis: {{ $t->buku->penulis ?? '-' }}</small>
                </td>
                <td class="text-center">{{ $t->tgl_pinjam ? date('d/m/Y', strtotime($t->tgl_pinjam)) : '-' }}</td>
                <td class="text-center">
                    <span class="badge {{ $t->status == 'pinjam' ? 'status-pinjam' : 'status-kembali' }}">
                        {{ strtoupper($t->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui, {{ date('d F Y') }}</p>
            <p class="font-bold">Admin Perpustakaan</p>
            <div class="space"></div>
            <p>__________________________</p>
            <p class="font-bold">( {{ auth()->user()->name }} )</p>
        </div>
    </div>

</body>
</html>