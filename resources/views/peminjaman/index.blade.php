<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peminjaman - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 flex text-left">

    <div class="w-64 min-h-screen bg-white border-r border-gray-200 flex flex-col fixed">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-lg font-bold text-blue-600">Perpus Digital</h1>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Status: {{ Auth::user()->role }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-[11px] font-semibold text-gray-400 uppercase px-2 mb-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Dashboard</a>

            @if(Auth::user()->role == 'administrator' || Auth::user()->role == 'petugas')
                <a href="{{ route('petugas.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Manajemen Petugas</a>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-blue-600 bg-blue-50 font-medium rounded-md transition font-semibold">Verifikasi & Peminjaman</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Generate Laporan</a>
                <a href="{{ route('kategori.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition text-left">Kelola Kategori</a>
            @endif
        </nav>

        <div class="p-4 border-t border-gray-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-md transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 ml-64 p-10">
        
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Peminjaman</h2>
                <p class="text-sm text-gray-500">Verifikasi pengembalian buku dan pantau tenggat waktu siswa.</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-700 w-12 text-center">No</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Informasi Siswa</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Buku & Kategori</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Batas Kembali</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Sisa Waktu</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($peminjaman as $index => $p)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 text-center text-gray-400">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-blue-600 uppercase text-xs tracking-tight">
                                {{ $p->user->NamaLengkap ?? ($p->user->name ?? 'User Tak Dikenal') }}
                            </div>
                            <div class="text-[10px] text-gray-400 italic">ID Peminjaman: #{{ $p->id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800 line-clamp-1">{{ $p->buku->judul ?? 'Buku Dihapus' }}</div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">{{ $p->buku->kategori->NamaKategori ?? 'Umum' }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="text-gray-600 text-xs">{{ $p->TanggalPengembalian }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($p->StatusPeminjaman == 'Sudah Kembali')
                                <span class="text-emerald-500 font-bold text-[10px] uppercase">Selesai ✅</span>
                            @elseif($p->sisa_hari < 0)
                                <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[9px] font-black italic uppercase">
                                    Telat {{ abs($p->sisa_hari) }} Hari
                                </span>
                            @else
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-tighter">
                                    {{ $p->sisa_hari }} Hari Lagi
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                @if($p->StatusPeminjaman == 'Proses Kembali')
                                    <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-black text-white px-4 py-1.5 rounded-full text-[10px] font-bold hover:bg-gray-800 transition shadow-sm uppercase tracking-wider">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @elseif($p->StatusPeminjaman == 'Dipinjam')
                                    <span class="text-gray-300 text-[10px] italic font-medium">Menunggu Aksi Siswa</span>
                                @else
                                    <span class="text-emerald-500 font-bold text-[10px] uppercase tracking-widest">Archive</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                            Tidak ada aktivitas peminjaman saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 text-center text-[11px] text-gray-300 uppercase tracking-widest font-medium">
            Verifikasi Pengembalian &bull; Perpus Digital &copy; 2026
        </div>
    </div>

</body>
</html>