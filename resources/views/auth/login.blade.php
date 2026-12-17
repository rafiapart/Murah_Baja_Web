<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Pengelolaan Restok Toko Murah Baja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F4F2] text-[#141413] flex items-center justify-center p-4">
<div class="w-full max-w-md space-y-4">
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-6 py-5 border-b border-zinc-300 border-t-4 border-t-[#175CD3]">
            <div class="text-xs font-semibold text-[#175CD3]">Toko Murah Baja — Cianjur</div>
            <h1 class="text-sm sm:text-base font-bold leading-snug text-[#141413] mt-1">
                SISTEM INFORMASI PENGELOLAAN RESTOK BARANG DENGAN METODE TOPSIS PADA TOKO MURAH BAJA
            </h1>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="p-6 space-y-4">
            @csrf

            @if(session('success'))
                <div class="rounded border border-green-700/30 bg-green-50 px-3 py-2 text-xs text-[#166534]">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <label for="username" class="block text-sm font-medium text-zinc-800 mb-1">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white focus:border-[#175CD3]"
                       placeholder="Masukkan username">
                @error('username')
                    <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zinc-800 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white focus:border-[#175CD3]"
                       placeholder="Masukkan password">
                @error('password')
                    <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-zinc-700">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 accent-[#175CD3]">
                    Ingat sesi saya
                </label>
            </div>

            <button type="submit"
                    class="w-full rounded bg-[#175CD3] hover:bg-[#1E40AF] text-white font-semibold py-2.5 text-sm transition-colors cursor-pointer">
                Masuk
            </button>

            @error('login')
                <div class="rounded border border-red-700/30 bg-red-50 px-3 py-2 text-xs font-medium text-[#B42318] text-center">
                    {{ $message }}
                </div>
            @enderror
        </form>
    </div>

    <div class="bg-white border border-zinc-300 rounded-md px-4 py-3 text-xs text-zinc-600">
        <div class="font-semibold text-[#141413] mb-1">Akun bawaan seeder:</div>
        <div class="flex flex-wrap gap-x-4 gap-y-1">
            <span>Kepala Toko: <code class="font-mono bg-zinc-100 px-1 rounded text-[#141413]">kepalatoko</code> / <code class="font-mono bg-zinc-100 px-1 rounded text-[#141413]">password</code></span>
            <span>Admin: <code class="font-mono bg-zinc-100 px-1 rounded text-[#141413]">admin1</code> / <code class="font-mono bg-zinc-100 px-1 rounded text-[#141413]">password</code></span>
        </div>
    </div>
</div>
</body>
</html>
