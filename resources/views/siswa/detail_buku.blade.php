<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - {{ $buku->judul }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="max-w-4xl mx-auto p-6 lg:p-12">
        <a href="{{ route('koleksi.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-indigo-600 transition mb-8 group">
            <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Kembali ke Koleksi
        </a>

        <div class="bg-white rounded-[3rem] shadow-xl shadow-indigo-100/50 overflow-hidden border border-slate-100 flex flex-col md:flex-row">
            <div class="md:w-1/3 bg-indigo-600 flex items-center justify-center p-12">
                <div class="text-8xl text-white drop-shadow-2xl">📖</div>
            </div>

            <div class="md:w-2/3 p-8 lg:p-12">
                <span class="inline-block px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-black uppercase tracking-widest mb-4">
                    {{ $buku->kategori->NamaKategori ?? 'Umum' }}
                </span>
                
                <h1 class="text-4xl font-black text-slate-800 leading-tight mb-2">{{ $buku->judul }}</h1>
                <p class="text-slate-400 text-lg mb-8 italic">Ditulis oleh <span class="text-slate-600 font-bold">{{ $buku->penulis }}</span></p>

                <div class="grid grid-cols-2 gap-6 mb-10">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Penerbit</p>
                        <p class="font-bold text-slate-700">{{ $buku->penerbit }}</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tahun Terbit</p>
                        <p class="font-bold text-slate-700">{{ $buku->tahun_terbit }}</p>
                    </div>
                </div>

                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="BukuID" value="{{ $buku->id }}">
                    
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-bold text-slate-600 ml-2">Durasi Pinjam (3-7 Hari):</label>
                        <input type="number" name="durasi" min="3" max="7" value="3" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-5 rounded-2xl shadow-lg shadow-indigo-200 transition-all active:scale-[0.98]">
                        KONFIRMASI PINJAM BUKU
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>