<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Perpus Digital</title>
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
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Verifikasi & Ulasan</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Generate Laporan</a>
                <a href="{{ route('kategori.index') }}" class="block px-3 py-2 text-sm text-blue-600 bg-blue-50 font-medium rounded-md transition">Kelola Kategori</a>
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
        
        <div class="max-w-4xl">
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Kelola Kategori</h2>
                    <p class="text-sm text-gray-500">Tambah atau hapus kategori klasifikasi buku.</p>
                </div>
            </div>

            <div class="mb-10 bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Input Kategori Baru</h3>
                <form action="{{ route('kategori.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input type="text" name="nama_kategori" 
                           class="flex-1 border-b border-gray-200 py-2 focus:border-orange-500 outline-none transition bg-transparent text-sm placeholder-gray-300" 
                           placeholder="Masukkan nama kategori (misal: Teknologi, Novel...)" required>
                    <button type="submit" 
                            class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full text-sm font-bold transition shadow-sm">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 font-semibold text-gray-700 w-16 text-center">No</th>
                            <th class="px-6 py-4 font-semibold text-gray-700">Nama Kategori</th>
                            <th class="px-6 py-4 font-semibold text-gray-700 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($kategori as $index => $kat)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-center text-gray-400 font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-gray-800 font-semibold">{{ $kat->nama_kategori }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center">
                                    <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 font-bold text-[10px] uppercase tracking-tighter transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic font-light">
                                Belum ada kategori yang ditambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 text-center text-[11px] text-gray-300 uppercase tracking-widest font-medium">
                Sistem Perpustakaan Digital &bull; Manajemen Klasifikasi
            </div>
        </div>
    </div>

</body>
</html>