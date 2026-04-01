<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpus Digital</title>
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
        
        <div class="max-w-3xl mb-8 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Tambah Buku Baru</h2>
                <p class="text-sm text-gray-500">Lengkapi formulir di bawah untuk menambah koleksi perpustakaan.</p>
            </div>
            <a href="{{ route('buku.index') }}" class="text-sm text-gray-400 hover:text-black transition">
                &larr; Kembali ke List
            </a>
        </div>

        <div class="max-w-3xl bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
            
            @if ($errors->any())
                <div class="mb-6 text-sm text-red-500 border-l-2 border-red-500 pl-4 py-1">
                    <ul class="list-none">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.store') }}" method="POST" class="space-y-6">
                @csrf 
                
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Judul Buku</label>
                    <input type="text" name="judul" class="w-full border-b border-gray-200 py-2 focus:border-blue-500 outline-none transition bg-transparent placeholder-gray-300" placeholder="Contoh: Laskar Pelangi" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Kategori Buku</label>
                    <select name="kategoribuku_id" class="w-full border-b border-gray-200 py-2 focus:border-blue-500 outline-none transition bg-transparent" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Penulis</label>
                        <input type="text" name="penulis" class="w-full border-b border-gray-200 py-2 focus:border-blue-500 outline-none transition bg-transparent placeholder-gray-300" placeholder="Nama penulis" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Penerbit</label>
                        <input type="text" name="penerbit" class="w-full border-b border-gray-200 py-2 focus:border-blue-500 outline-none transition bg-transparent placeholder-gray-300" placeholder="Nama penerbit" required>
                    </div>
                </div>

                <div class="w-1/3">
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="w-full border-b border-gray-200 py-2 focus:border-blue-500 outline-none transition bg-transparent placeholder-gray-300" placeholder="2024" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Deskripsi / Sinopsis</label>
                    <textarea name="deskripsi" class="w-full border border-gray-100 p-3 rounded-lg focus:border-blue-500 outline-none transition bg-gray-50 placeholder-gray-300 text-sm" rows="4" placeholder="Tulis deskripsi singkat buku (opsional)..."></textarea>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-black text-white px-8 py-3 rounded-full hover:bg-gray-800 transition text-sm font-bold shadow-md">
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>