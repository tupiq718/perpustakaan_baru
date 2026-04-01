<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-50 flex">

    <div class="w-64 min-h-screen bg-white border-r border-gray-200 flex flex-col">
        <div class="p-6 border-b border-gray-100">
            <h1 class="text-lg font-bold text-blue-600">Perpus Digital</h1>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Status: {{ Auth::user()->role }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-[11px] font-semibold text-gray-400 uppercase px-2 mb-2">Main Menu</p>
            
            @if(Auth::user()->role == 'administrator')
                <a href="{{ route('petugas.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Manajemen Petugas</a>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Verifikasi & Ulasan</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Generate Laporan</a>
                <a href="{{ route('kategori.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Kelola Kategori</a>
            @endif

            @if(Auth::user()->role == 'peminjam')
                <a href="{{ route('peminjam.daftar') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Katalog Buku</a>
                <a href="{{ route('peminjam.riwayat') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Riwayat Pinjam</a>
                <a href="{{ route('koleksi.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Koleksi Saya</a>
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

    <div class="flex-1 p-10">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h2>
            <p class="text-sm text-gray-500">Selamat datang kembali di dashboard perpustakaan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white border border-gray-100 p-6 rounded-xl shadow-sm">
                <p class="text-xs font-medium text-gray-400 uppercase">Total Buku</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $total_buku }}</p>
            </div>
        </div>
    </div>

</body>
</html>