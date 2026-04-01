<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 flex">

    <div class="w-64 min-h-screen bg-white border-r border-gray-200 flex flex-col fixed">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-lg font-bold text-blue-600">Perpus Digital</h1>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Status: {{ Auth::user()->role }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-[11px] font-semibold text-gray-400 uppercase px-2 mb-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Dashboard</a>

            @if(Auth::user()->role == 'administrator')
                <a href="{{ route('petugas.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Manajemen Petugas</a>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-blue-600 bg-blue-50 font-medium rounded-md transition">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Verifikasi & Ulasan</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Generate Laporan</a>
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
        
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Pendataan Barang</h2>
                <p class="text-sm text-gray-500">Manajemen koleksi buku perpustakaan digital.</p>
            </div>
            <a href="{{ route('buku.create') }}" class="bg-black text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-gray-800 transition shadow-sm">
                + Tambah Buku
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-700 px-4 py-3 rounded-lg border border-emerald-100 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-8 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Filter Kategori</h3>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('buku.index') }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-medium transition {{ !request('kategori_id') ? 'bg-black text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                   Semua
                </a>
                @foreach($listKategori as $kat)
                    <a href="{{ route('buku.index', ['kategori_id' => $kat->id]) }}" 
                       class="px-4 py-1.5 rounded-full text-xs font-medium transition {{ request('kategori_id') == $kat->id ? 'bg-black text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                       {{ $kat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-700 w-12 text-center">No</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Informasi Buku</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Kategori</th>
                        <th class="px-6 py-4 font-semibold text-gray-700">Penerbit</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Tahun</th>
                        <th class="px-6 py-4 font-semibold text-gray-700 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($buku as $index => $b)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 text-center text-gray-400">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">{{ $b->judul }}</div>
                            <div class="text-xs text-gray-400 font-medium">{{ $b->penulis }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase rounded">
                                {{ $b->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $b->penerbit }}</td>
                        <td class="px-6 py-4 text-center text-gray-600 font-medium">{{ $b->tahun_terbit }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('buku.edit', $b->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold text-xs transition">Edit</a>
                                <form action="{{ route('buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 font-semibold text-xs transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                            Tidak ada data buku yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 bg-gray-50/50 border-t border-gray-100 flex justify-between items-center text-[11px] text-gray-400 font-medium">
                <span>MENAMPILKAN {{ $buku->count() }} BUKU</span>
                <span class="italic uppercase">Perpus Digital &copy; 2026</span>
            </div>
        </div>
    </div>

</body>
</html>