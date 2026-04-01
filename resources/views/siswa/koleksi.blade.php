<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Saya - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen p-6 md:p-16">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
            <div>
                <h1 class="text-2xl font-light text-gray-900 tracking-tight italic">
                    Koleksi <span class="font-semibold not-italic underline decoration-amber-400 decoration-2 underline-offset-8">Pribadi</span>
                </h1>
                <p class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mt-4">Daftar Buku Favorit Anda</p>
            </div>
            <a href="{{ route('peminjam.daftar') }}" 
               class="text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-all flex items-center gap-2 border border-gray-200 px-6 py-2.5 rounded-full bg-white shadow-sm">
                ← Katalog
            </a>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3">
                <span class="text-emerald-500 text-xs font-black">✓</span>
                <p class="text-[11px] text-emerald-600 font-bold uppercase tracking-wider">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4">
            @forelse($koleksi as $item)
                <div class="group bg-white p-5 rounded-[1.5rem] border border-gray-100 flex flex-col md:flex-row items-center justify-between transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/50 hover:border-gray-200">
                    
                    <div class="flex items-center gap-5 w-full">
                        <div class="w-14 h-14 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl flex items-center justify-center border border-gray-100 group-hover:from-blue-50 group-hover:to-blue-100 transition-colors">
                            <span class="text-lg grayscale group-hover:grayscale-0 transition-all">🔖</span>
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="text-sm font-semibold text-gray-800 tracking-tight group-hover:text-blue-600 transition-colors">
                                {{ $item->buku->judul ?? 'Judul Tidak Tersedia' }}
                            </h3>
                            <p class="text-[11px] text-gray-400 italic mt-0.5">Oleh {{ $item->buku->penulis ?? 'Anonim' }}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-3 mt-4 md:mt-0 w-full md:w-auto border-t md:border-t-0 border-gray-50 pt-4 md:pt-0">
                        <a href="{{ route('peminjam.detail', $item->BukuID) }}" 
                           class="flex-1 text-center px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest text-gray-400 border border-gray-100 hover:bg-black hover:text-white hover:border-black transition-all">
                            View
                        </a>
                        
                        <form action="{{ route('koleksi.destroy', $item->id) }}" method="POST" 
                              onsubmit="return confirm('Hapus dari koleksi?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest text-red-300 border border-red-50 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all">
                                Remove
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-24 text-center bg-white rounded-[2.5rem] border border-dashed border-gray-100">
                    <div class="mb-4 text-2xl opacity-20">📂</div>
                    <p class="text-[11px] text-gray-300 uppercase tracking-[0.4em] font-medium">Koleksi Masih Kosong</p>
                </div>
            @endforelse
        </div>

        <div class="mt-20 flex justify-center opacity-30">
            <div class="flex gap-1.5">
                <div class="w-1 h-1 rounded-full bg-gray-400"></div>
                <div class="w-1 h-1 rounded-full bg-gray-300"></div>
                <div class="w-1 h-1 rounded-full bg-gray-200"></div>
            </div>
        </div>
    </div>
</body>
</html>