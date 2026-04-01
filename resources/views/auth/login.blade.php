<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpus Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white flex items-center justify-center min-h-screen p-6">
    
    <div class="w-full max-w-[320px]">
        <div class="mb-10 text-left">
            <h1 class="text-xl font-semibold text-gray-900 tracking-tight">Perpus Digital.</h1>
            <p class="text-xs text-gray-400 mt-1">Masuk ke akun anda</p>
        </div>

        @if($errors->any())
            <div class="mb-6 text-[11px] text-red-500 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div class="space-y-1">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Email</label>
                <input type="email" name="email" 
                       class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                       placeholder="user@mail.com" required>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">Password</label>
                <input type="password" name="password" 
                       class="w-full border-b border-gray-200 py-2 text-sm focus:border-black outline-none transition-colors placeholder-gray-200" 
                       placeholder="••••••••" required>
            </div>

            <div class="pt-4">
                <button type="submit" 
                        class="w-full border border-black text-black py-2.5 text-xs font-bold uppercase tracking-widest hover:bg-black hover:text-white transition-all duration-300">
                    Sign In
                </button>
            </div>
        </form>

        <div class="mt-12 pt-6 border-t border-gray-50 flex justify-between items-center">
            <a href="{{ route('register') }}" class="text-[11px] text-gray-400 hover:text-black transition-colors font-medium">Buat Akun</a>
            <span class="text-[10px] text-gray-200 italic">v1.0.26</span>
        </div>
    </div>

</body>
</html>