<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Petugas - Perpus Digital</title>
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
                <a href="{{ route('petugas.index') }}" class="block px-3 py-2 text-sm text-blue-600 bg-blue-50 font-medium rounded-md transition font-semibold">Manajemen Petugas</a>
                <a href="{{ route('buku.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Pendataan Barang</a>
                <a href="{{ route('peminjaman.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition">Verifikasi & Peminjaman</a>
                <a href="{{ route('laporan.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition text-left">Generate Laporan</a>
                <a href="{{ route('kategori.index') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition text-left">Kelola Kategori</a>
            @endif
        </nav>

        <div class="p-4 border-t border-gray-100 text-left">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-md transition">Logout</button>
            </form>
        </div>
    </div>

    <div class="flex-1 ml-64 p-10">
        
        <div class="mb-8 flex justify-between items-center text-left">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Akun</h2>
                <p class="text-sm text-gray-500">Kelola hak akses untuk Petugas Perpustakaan.</p>
            </div>
            <button type="button" onclick="openModal('tambah')" 
                    class="bg-black text-white px-5 py-2.5 rounded-full text-xs font-bold hover:bg-gray-800 transition shadow-sm uppercase tracking-wider">
                + Tambah Petugas
            </button>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 px-4 py-3 rounded-lg mb-6 text-xs font-bold border border-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr class="text-gray-500 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Identitas Petugas</th>
                        <th class="px-6 py-4 font-bold">Kontak</th>
                        <th class="px-6 py-4 font-bold">Alamat</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($petugas as $p)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">{{ $p->name }}</div>
                            <div class="text-[11px] text-blue-500 font-medium lowercase">@ {{ $p->username }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-xs">{{ $p->email }}</td>
                        <td class="px-6 py-4 text-gray-400 text-xs italic">{{ $p->alamat ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-4">
                                <button onclick='openModal("edit", @json($p))' class="text-gray-400 hover:text-blue-600 font-bold text-[10px] uppercase tracking-tighter transition">Edit</button>
                                <form action="{{ route('petugas.destroy', $p->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-300 hover:text-red-600 font-bold text-[10px] uppercase tracking-tighter transition" onclick="return confirm('Hapus petugas ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalPetugas" class="fixed inset-0 bg-black/20 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4 transition-all">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-100">
            <div class="p-6 border-b border-gray-50 text-left">
                <h2 id="modalTitle" class="text-lg font-bold text-gray-800">Kelola Petugas</h2>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Formulir Data Akun</p>
            </div>
            
            <form id="formPetugas" method="POST" class="p-6 space-y-5 text-left" novalidate>
                @csrf
                <div id="methodField"></div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nama Lengkap</label>
                    <input type="text" name="name" id="field_name" class="w-full border-b border-gray-200 py-2 text-sm focus:border-blue-500 outline-none transition-all placeholder-gray-300" placeholder="Nama lengkap petugas...">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Username</label>
                        <input type="text" name="username" id="field_username" class="w-full border-b border-gray-200 py-2 text-sm focus:border-blue-500 outline-none transition-all">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Password</label>
                        <input type="password" name="password" id="field_password" class="w-full border-b border-gray-200 py-2 text-sm focus:border-blue-500 outline-none transition-all" placeholder="••••••••">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alamat Email</label>
                    <input type="email" name="email" id="field_email" class="w-full border-b border-gray-200 py-2 text-sm focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Alamat Fisik</label>
                    <textarea name="alamat" id="field_alamat" rows="2" class="w-full border border-gray-100 bg-gray-50 p-3 rounded-xl text-sm focus:border-blue-500 outline-none transition-all"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 items-center">
                    <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 font-bold text-[10px] uppercase tracking-widest transition">Batal</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-bold text-[10px] shadow-lg shadow-blue-100 uppercase tracking-widest transition-all">
                        Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalPetugas');
        const form = document.getElementById('formPetugas');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');
        const fName = document.getElementById('field_name');
        const fUser = document.getElementById('field_username');
        const fEmail = document.getElementById('field_email');
        const fPass = document.getElementById('field_password');
        const fAlamat = document.getElementById('field_alamat');

        function openModal(mode, data = null) {
            modal.classList.remove('hidden');
            form.reset();
            if (mode === 'tambah') {
                title.innerText = 'Tambah Petugas Baru';
                form.action = "{{ route('petugas.store') }}";
                methodField.innerHTML = '';
                [fName, fUser, fEmail, fPass, fAlamat].forEach(el => el.required = true);
            } else {
                title.innerText = 'Edit Data Petugas';
                form.action = window.location.origin + "/petugas/" + data.id;
                methodField.innerHTML = '@method("PUT")';
                [fName, fUser, fEmail, fAlamat].forEach(el => el.required = true);
                fPass.required = false; 
                fName.value = data.name;
                fUser.value = data.username;
                fEmail.value = data.email;
                fAlamat.value = data.alamat;
            }
        }
        function closeModal() { modal.classList.add('hidden'); }
        window.onclick = (e) => { if (e.target == modal) closeModal(); }
    </script>
</body>
</html>