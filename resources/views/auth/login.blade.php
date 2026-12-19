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
<div id="toast-stack" class="fixed right-4 bottom-4 z-[70] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2" aria-live="polite" aria-atomic="true"></div>
<div class="w-full max-w-md space-y-4">
    <div class="bg-white border border-zinc-300 rounded-md overflow-hidden">
        <div class="px-6 py-5 border-b border-zinc-300 border-t-4 border-t-[#175CD3] text-center">
            <img src="{{ asset('images/murah-baja-logo-transparent.png') }}" alt="Murah Baja" class="mx-auto h-32 w-32 object-contain">
            <h1 class="mt-2 text-base font-bold text-[#141413]">Login Akun</h1>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="p-6 space-y-4" novalidate>
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-zinc-800 mb-1">Username Gmail</label>
                <input type="email" id="username" name="username" value="{{ old('username') }}" required autofocus
                       pattern="[A-Za-z0-9._]+@gmail\.com"
                       class="w-full rounded border border-zinc-300 px-3 py-2 text-sm bg-white focus:border-[#175CD3]"
                       placeholder="nama@gmail.com">
                @error('username')
                    <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zinc-800 mb-1">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           minlength="5"
                           class="w-full rounded border border-zinc-300 px-3 py-2 pr-11 text-sm bg-white focus:border-[#175CD3]"
                           placeholder="Masukkan password">
                    <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-zinc-500 hover:text-[#141413]" aria-label="Tampilkan password" aria-pressed="false">
                        <svg id="eye-icon-hidden" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16.8 16.8 0 0 1-2.2 3.1M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6a9.4 9.4 0 0 0 3-.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                        </svg>
                        <svg id="eye-icon-visible" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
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

        </form>
    </div>

</div>
<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('toggle-password');
    const eyeHidden = document.getElementById('eye-icon-hidden');
    const eyeVisible = document.getElementById('eye-icon-visible');

    togglePassword.addEventListener('click', () => {
        const showPassword = passwordInput.type === 'password';
        passwordInput.type = showPassword ? 'text' : 'password';
        togglePassword.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        togglePassword.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
        eyeHidden.classList.toggle('hidden', showPassword);
        eyeVisible.classList.toggle('hidden', !showPassword);
    });

    function showToast(message, type = 'success') {
        const stack = document.getElementById('toast-stack');
        if (!stack) return;

        const toast = document.createElement('div');
        const isError = type === 'error';
        toast.className = `relative overflow-hidden rounded-xl border bg-white px-4 py-3.5 text-sm shadow-[0_10px_28px_rgba(20,20,19,.14)] ${isError ? 'border-red-200 text-[#B42318]' : 'border-blue-200 text-[#175CD3]'}`;
        const accent = document.createElement('div');
        accent.className = `absolute inset-y-3 left-0 w-0.5 rounded-r ${isError ? 'bg-[#B42318]' : 'bg-[#175CD3]'}`;
        toast.appendChild(accent);
        const row = document.createElement('div');
        row.className = 'flex items-center gap-3 pl-1';
        const icon = document.createElement('div');
        icon.className = `flex h-7 w-7 shrink-0 items-center justify-center self-center rounded-full text-sm ${isError ? 'bg-red-50' : 'bg-blue-50'}`;
        icon.textContent = isError ? '!' : '✓';
        icon.setAttribute('aria-hidden', 'true');
        const content = document.createElement('div');
        content.className = 'min-w-0 flex-1 self-center text-[13px] leading-5 text-zinc-800';
        content.textContent = message;
        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'shrink-0 self-center rounded p-0.5 text-lg leading-none text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700';
        close.setAttribute('aria-label', 'Tutup');
        close.textContent = '×';
        close.addEventListener('click', () => toast.remove());
        row.append(icon, content, close);
        toast.appendChild(row);
        stack.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }

    @if(session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if($errors->has('login'))
        showToast(@json($errors->first('login')), 'error');
    @elseif($errors->has('username'))
        showToast(@json($errors->first('username')), 'error');
    @elseif($errors->has('password'))
        showToast(@json($errors->first('password')), 'error');
    @endif
</script>
</body>
</html>
