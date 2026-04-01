<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjaman - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 min-h-screen p-4 md:p-12">
    <div class="max-w-5xl mx-auto bg-white border border-gray-100 rounded-[2rem] overflow-hidden shadow-xl shadow-gray-100/50">
        
        <div class="p-8 md:p-12 border-b border-gray-50 bg-gradient-to-b from-white to-gray-50/30">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h1 class="text-2xl font-light text-gray-900 tracking-tight italic">
                        Riwayat <span class="font-semibold not-italic underline decoration-blue-500 decoration-2 underline-offset-8">Pinjaman</span>
                    </h1>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mt-4">Log Aktivitas Literasi Kamu</p>
                </div>
                <a href="{{ route('dashboard') }}"
                    class="text-[11px] font-bold uppercase tracking-widest text-gray-400 hover:text-black transition-all flex items-center gap-2 border border-gray-100 px-6 py-2.5 rounded-full hover:bg-white hover:shadow-sm">
                    ← Dashboard
                </a>
            </div>
        </div>

        <div class="p-4 md:p-10">
            <div class="overflow-hidden border border-gray-100 rounded-2xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <th class="p-6 font-bold">Informasi Buku</th>
                            <th class="p-6 font-bold">Waktu Pinjam</th>
                            <th class="p-6 font-bold">Status & Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($riwayat as $r)
                        <tr class="group hover:bg-blue-50/30 transition-colors">
                            <td class="p-6">
                                <div class="space-y-1">
                                    <p class="text-sm font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $r->buku->judul }}</p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wider italic">ID Pinjam: #{{ $r->id }}</p>
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="text-[11px] space-y-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                                        <span class="text-gray-500">{{ $r->TanggalPeminjaman }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                        @if($r->StatusPeminjaman == 'Sudah Kembali' || $r->StatusPeminjaman == 'Selesai')
                                            <span class="text-green-600 font-bold tracking-tight">Selesai: {{ $r->TanggalPengembalian }}</span>
                                        @else
                                            <span class="text-gray-400">Batas: {{ $r->TanggalPengembalian }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="flex items-center justify-start">
                                    @if($r->StatusPeminjaman == 'Dipinjam')
                                        <form action="{{ route('peminjam.ajukan', $r->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="border border-gray-900 text-gray-900 px-5 py-2 text-[10px] font-black uppercase tracking-widest hover:bg-gray-900 hover:text-white transition-all rounded-lg">
                                                Return —
                                            </button>
                                        </form>
                                    @elseif($r->StatusPeminjaman == 'Proses Kembali')
                                        <div class="flex items-center gap-2 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-100">
                                            <span class="relative flex h-2 w-2">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                            </span>
                                            <span class="text-[10px] text-amber-600 font-bold uppercase tracking-tight">Verifikasi</span>
                                        </div>
                                    @else
                                        <span class="text-[10px] bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg font-bold uppercase tracking-widest border border-emerald-100">
                                            Completed ✅
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-gray-50/50 p-8 text-center border-t border-gray-50">
            <p class="text-[9px] text-gray-300 font-medium uppercase tracking-[0.5em]">System Log &bull; Perpus Digital 2026</p>
        </div>
    </div>
</body>

</html>