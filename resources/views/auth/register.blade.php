<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white flex items-center justify-center min-h-screen p-6">
    
    <div class="w-full max-w-[350px]">
        <div class="mb-10 text-left">
            <h1 class="text-xl font-semibold text-gray-900 tracking-tight">Pendaftaran</h1>
            <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-medium">Pendaftaran Akun Baru</p>
        </div>

        @if($errors->any())
            <div class="mb-6 text-[11px] text-red-500 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Username</label>
                    <input type="text" name="username" 
                           class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                           placeholder="johndoe" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Email</label>
                    <input type="email" name="email" 
                           class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                           placeholder="john@mail.com" required>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Nama Lengkap</label>
                <input type="text" name="name" 
                       class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                       placeholder="Masukkan nama lengkap..." required>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Password</label>
                <input type="password" name="password" 
                       class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                       placeholder="••••••••" required>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Alamat</label>
                <textarea name="alamat" rows="1"
                       class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200 resize-none" 
                       placeholder="Alamat tinggal..." required></textarea>
            </div>

            <div class="pt-6">
                <button type="submit" 
                        class="w-full border border-black text-black py-3 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-black hover:text-white transition-all duration-500">
                    Create Account
                </button>
            </div>
        </form>

        <div class="mt-12 pt-6 border-t border-gray-50 flex justify-between items-center">
            <a href="{{ route('login') }}" class="text-[11px] text-gray-400 hover:text-black transition-colors font-medium">Sudah punya akun? Login</a>
            <div class="flex gap-2">
                <div class="w-1.5 h-1.5 rounded-full bg-gray-200"></div>
                <div class="w-1.5 h-1.5 rounded-full bg-gray-100"></div>
            </div>
        </div>
    </div>

</body>
</html>