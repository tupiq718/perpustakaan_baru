<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white p-8 md:p-16">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-baseline mb-16 border-b border-gray-50 pb-8 gap-4">
            <div>
                <h1 class="text-2xl font-light text-gray-900 tracking-tight">Katalog <span class="font-semibold italic underline decoration-blue-500 decoration-2 underline-offset-8">Buku</span></h1>
                <p class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mt-2">Pilih & Pinjam Literatur Digital</p>
            </div>
            <div class="flex gap-6">
                <a href="{{ route('koleksi.index') }}" class="text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:text-amber-500 transition-colors flex items-center gap-2">
                    <span class="text-lg">★</span> Koleksi
                </a>
                <a href="{{ route('dashboard') }}" class="text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-colors flex items-center gap-2">
                    Dashboard —
                </a>
            </div>
        </div>

        <div class="mb-12">
            <p class="text-[9px] font-black text-gray-300 uppercase tracking-[0.2em] mb-4">Filter Kategori</p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('peminjam.daftar') }}" 
                   class="px-5 py-1.5 rounded-full text-[11px] font-bold border transition-all {{ !request('kategori') ? 'bg-black text-white border-black' : 'border-gray-100 text-gray-400 hover:border-gray-300' }}">
                   All Books
                </a>
                @foreach($listKategori as $kat)
                    <a href="{{ route('peminjam.daftar', ['kategori' => $kat->id]) }}" 
                       class="px-5 py-1.5 rounded-full text-[11px] font-bold border transition-all {{ request('kategori') == $kat->id ? 'bg-black text-white border-black' : 'border-gray-50 text-gray-400 hover:border-gray-300' }}">
                       {{ $kat->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            @forelse($buku as $b)
            <div class="group flex flex-col border-t border-gray-100 pt-6 transition-all">
                
                <div class="flex justify-between items-center mb-4">
                    <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest">
                        {{ $b->kategori->nama_kategori ?? 'Umum' }}
                    </span>
                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $b->id }}">
                        <button type="submit" class="text-gray-200 hover:text-amber-400 transition-colors text-sm">
                            ★
                        </button>
                    </form>
                </div>

                <div class="mb-6 h-24">
                    <h2 class="text-lg font-semibold text-gray-800 leading-tight mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                        {{ $b->judul }}
                    </h2>
                    <p class="text-xs text-gray-400 italic font-light">Oleh {{ $b->penulis }}</p>
                </div>

                <div class="mt-auto">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $b->id }}">
                        <button type="submit" class="w-full border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white font-bold py-3 text-[10px] uppercase tracking-[0.2em] transition-all duration-300">
                            Borrow Now —
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-24 text-center border-y border-dashed border-gray-100">
                <p class="text-[11px] text-gray-300 uppercase tracking-[0.4em] italic font-medium">No Collection Found</p>
            </div>
            @endforelse
        </div>

        <div class="mt-32 pt-8 border-t border-gray-50 flex justify-between items-center opacity-50">
            <p class="text-[9px] font-medium text-gray-400 uppercase tracking-widest">Digital Library Systems &copy; 2026</p>
            <div class="h-[1px] w-12 bg-gray-200"></div>
        </div>
    </div>
</body>
</html>