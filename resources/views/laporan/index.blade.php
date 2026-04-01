<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Riwayat Peminjaman - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 flex">

    <div class="w-64 min-h-screen bg-white border-r border-gray-200 flex flex-col fixed text-left">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-lg font-bold text-blue-600">Perpus Digital</h1>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Status: {{ Auth::user()->role }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-[11px] font-semibold text-gray-400 uppercase px-2 mb-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Dashboard</a>

            @if(Auth::user()->role == 'administrator')
                <a href="{{ route('petugas.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Manajemen Petugas</a>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Verifikasi & Ulasan</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-blue-600 bg-blue-50 font-medium rounded-md transition">Generate Laporan</a>
                <a href="{{ route('kategori.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Kelola Kategori</a>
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
        
        <div class="mb-8 flex justify-between items-center text-left">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Laporan Riwayat Peminjaman</h2>
                <p class="text-sm text-gray-500">Pantau dan cetak data aktivitas peminjaman buku.</p>
            </div>
            
            @if(request('tgl_mulai'))
                <a href="{{ route('laporan.cetak', ['tgl_mulai' => request('tgl_mulai'), 'tgl_selesai' => request('tgl_selesai')]) }}" target="_blank" 
                   class="bg-emerald-600 text-white px-5 py-2.5 rounded-full text-xs font-bold hover:bg-emerald-700 transition shadow-sm">
                    Cetak PDF / Print
                </a>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm mb-10">
            <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Filter Periode</h3>
            <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap gap-6 items-end">
                <div>
                    <label class="block text-[11px] font-medium text-gray-500 mb-1">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" 
                           class="border-b border-gray-200 py-1.5 focus:border-blue-500 outline-none transition text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" 
                           class="border-b border-gray-200 py-1.5 focus:border-blue-500 outline-none transition text-sm">
                </div>
                <button type="submit" class="bg-black text-white px-6 py-2 rounded-full text-xs font-bold hover:bg-gray-800 transition">
                    Filter Data
                </button>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-700 w-12 text-center">No</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Peminjam</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Buku</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Pinjam</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Kembali</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-left">
                    @forelse($laporan as $key => $row)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 text-center text-gray-400">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 font-medium text-blue-600">{{ $row->user->name ?? 'User' }}</td>
                        <td class="px-6 py-4 text-gray-700 italic">"{{ $row->buku->judul }}"</td>
                        <td class="px-6 py-4 text-center text-gray-500">{{ $row->TanggalPeminjaman }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($row->StatusPeminjaman == 'Sudah Kembali')
                                <span class="text-gray-800 font-medium">{{ $row->TanggalPengembalian }}</span>
                            @else
                                <span class="text-red-300 italic text-[10px]">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                @if($row->StatusPeminjaman == 'Sudah Kembali')
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-tighter">Selesai</span>
                                @elseif($row->StatusPeminjaman == 'Proses Kembali')
                                    <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-tighter">Konfirmasi</span>
                                @else
                                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-tighter">Dipinjam</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">Data riwayat tidak ditemukan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>