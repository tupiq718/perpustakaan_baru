<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Perpustakaan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN RIWAYAT PEMINJAMAN BUKU</h2>
        <p>Perpustakaan Digital SMK - Periode: {{ request('tgl_mulai') }} s/d {{ request('tgl_selesai') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $key => $row)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->user->name }}</td>
                <td>{{ $row->buku->judul }}</td>
                <td>{{ $row->tanggal_peminjaman }}</td>
                <td>{{ $row->tanggal_pengembalian ?? '-' }}</td>
                <td>{{ strtoupper($row->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>