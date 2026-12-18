<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Toko Murah Baja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F4F2] text-[#141413] antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-black/35 hidden lg:hidden" onclick="toggleSidebar(false)"></div>

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-zinc-300 flex flex-col transform -translate-x-full transition-transform duration-150 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shrink-0">
        <div class="px-4 py-4 border-b border-zinc-300 flex items-center justify-between">
            <div class="flex min-w-0 items-center gap-2">
                <img src="{{ asset('images/murah-baja-logo-transparent.png') }}" alt="Murah Baja" class="h-16 w-16 shrink-0 object-contain">
                <div class="min-w-0">
                    <div class="text-sm font-bold leading-tight text-[#141413]">Murah Baja</div>
                    <div class="mt-1 text-[11px] leading-tight text-zinc-600">Pengelolaan Restok TOPSIS</div>
                </div>
            </div>
            <button type="button" class="lg:hidden text-zinc-600 hover:text-[#141413] p-1 rounded focus-visible:outline-2 focus-visible:outline-[#175CD3]" onclick="toggleSidebar(false)" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 py-3 space-y-0.5 overflow-y-auto text-sm" aria-label="Navigasi utama">
            @if(auth()->user()->isKepalaToko())
                <div class="px-4 pt-2 pb-1 text-xs font-semibold text-zinc-500">Menu Kepala Toko</div>
                <a href="{{ route('monitoring.index') }}"
                   class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('monitoring.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                    Monitoring Data
                </a>
                <a href="{{ route('admin.index') }}"
                   class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('admin.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                    Kelola Admin
                </a>
            @endif

            <div class="px-4 pt-4 pb-1 text-xs font-semibold text-zinc-500">Operasional &amp; SPK</div>
            <a href="{{ route('spk.index') }}"
               class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('spk.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                Rekomendasi Stok (SPK)
            </a>
            <a href="{{ route('barang.index') }}"
               class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('barang.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                Kelola Barang
            </a>
            <a href="{{ route('supplier.index') }}"
               class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('supplier.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                Kelola Supplier
            </a>
            <a href="{{ route('barang-masuk.index') }}"
               class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('barang-masuk.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                Barang Masuk
            </a>
            <a href="{{ route('barang-keluar.index') }}"
               class="flex items-center gap-2.5 px-4 py-2 font-medium border-l-2 transition-colors {{ request()->routeIs('barang-keluar.*') ? 'border-[#175CD3] bg-blue-50/70 text-[#175CD3]' : 'border-transparent text-zinc-700 hover:bg-zinc-100 hover:text-[#141413]' }}">
                Barang Keluar / Penjualan
            </a>
        </nav>

        <div class="p-4 border-t border-zinc-300 bg-[#F9F9F8]">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-8 h-8 shrink-0 rounded-full border border-zinc-300 bg-white text-zinc-700 flex items-center justify-center" aria-hidden="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-[#141413] truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-zinc-600">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" data-confirm="Apakah Anda yakin ingin keluar dari akun {{ e(auth()->user()->name) }} ({{ e(auth()->user()->roleLabel()) }})?" data-confirm-action="Keluar">
                    @csrf
                    <button type="submit" class="px-2.5 py-1.5 text-xs font-medium rounded border border-zinc-300 bg-white text-zinc-800 hover:border-[#B42318] hover:text-[#B42318] transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white border-b border-zinc-300 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" class="lg:hidden p-1.5 rounded border border-zinc-300 text-zinc-700 hover:bg-zinc-100" onclick="toggleSidebar(true)" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <img src="{{ asset('images/murah-baja-logo-transparent.png') }}" alt="" class="h-10 w-10 shrink-0 object-contain lg:hidden">
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-[#141413] truncate">@yield('page_title')</h1>
                    <p class="text-xs text-zinc-600 leading-snug">Sistem Informasi Pengelolaan Restok Barang dengan Metode TOPSIS pada Toko Murah Baja</p>
                </div>
            </div>
            <div class="hidden sm:block text-xs font-medium text-zinc-600 shrink-0">
                Cianjur
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 w-full space-y-5">
            @yield('content')
        </main>
    </div>
</div>

<div id="toast-stack" class="fixed right-4 bottom-4 z-[70] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2" aria-live="polite" aria-atomic="true"></div>

<div id="confirm-modal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/45 p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div id="confirm-card" class="max-w-[calc(100vw-2rem)] rounded-xl border border-zinc-200 bg-white shadow-[0_24px_64px_rgba(20,20,19,.24)]">
        <div class="px-5 py-4">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-lg font-bold text-[#B42318]" aria-hidden="true">!</div>
                <div class="min-w-0 pt-1">
                    <h2 id="confirm-title" class="text-base font-bold text-[#141413]">Konfirmasi</h2>
                    <p id="confirm-message" class="mt-1 text-sm leading-5 text-zinc-600"></p>
                </div>
            </div>
        </div>
        <div id="confirm-actions" class="flex justify-end gap-2 border-t border-zinc-200 px-5 py-3">
            <button id="confirm-cancel" type="button" class="rounded border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
            <button id="confirm-submit" type="button" class="rounded bg-[#B42318] px-3.5 py-2 text-sm font-semibold text-white hover:bg-red-800">Hapus</button>
        </div>
    </div>
</div>

<script>
    let pendingConfirmForm = null;

    function openConfirm(message, form) {
        pendingConfirmForm = form;
        const messageElement = document.getElementById('confirm-message');
        messageElement.textContent = message;
        document.getElementById('confirm-submit').textContent = form.dataset.confirmAction || 'Hapus';
        const card = document.getElementById('confirm-card');
        card.style.width = 'fit-content';
        card.style.minWidth = '320px';
        const modal = document.getElementById('confirm-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('confirm-cancel').focus();
    }

    function closeConfirm() {
        pendingConfirmForm = null;
        document.getElementById('confirm-submit').textContent = 'Hapus';
        const modal = document.getElementById('confirm-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('confirm-cancel').addEventListener('click', closeConfirm);
    document.getElementById('confirm-submit').addEventListener('click', () => {
        if (pendingConfirmForm) pendingConfirmForm.submit();
    });
    document.getElementById('confirm-modal').addEventListener('click', (event) => {
        if (event.target === event.currentTarget) closeConfirm();
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form.matches('[data-confirm]')) return;
        event.preventDefault();
        openConfirm(form.dataset.confirm, form);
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

    @if(session('error'))
        showToast(@json(session('error')), 'error');
    @endif

    @if($errors->any())
        showToast(@json('Periksa kembali isian: '.$errors->first()), 'error');
    @endif
</script>
@stack('scripts')
</body>
</html>
