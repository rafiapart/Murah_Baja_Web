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

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-zinc-300 flex flex-col transform -translate-x-full transition-transform duration-150 lg:translate-x-0 lg:static lg:shrink-0">
        <div class="px-4 py-4 border-b border-zinc-300 flex items-center justify-between">
            <div>
                <div class="text-sm font-bold text-[#141413] tracking-tight">Toko Murah Baja</div>
                <div class="text-xs text-zinc-600 mt-0.5">Pengelolaan Restok TOPSIS</div>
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
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-[#141413] truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-zinc-600">{{ auth()->user()->roleLabel() }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-2.5 py-1.5 text-xs font-medium rounded border border-zinc-300 bg-white text-zinc-800 hover:border-[#B42318] hover:text-[#B42318] transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-zinc-300 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" class="lg:hidden p-1.5 rounded border border-zinc-300 text-zinc-700 hover:bg-zinc-100" onclick="toggleSidebar(true)" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-[#141413] truncate">@yield('page_title')</h1>
                    <p class="text-xs text-zinc-600 truncate">Sistem Informasi Pengelolaan Restok Barang dengan Metode TOPSIS pada Toko Murah Baja</p>
                </div>
            </div>
            <div class="hidden sm:block text-xs font-medium text-zinc-600 shrink-0">
                Cianjur
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 w-full space-y-5">
            @if(session('success'))
                <div class="rounded border border-green-700/30 bg-green-50 px-4 py-2.5 text-sm text-[#166534]">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded border border-red-700/30 bg-red-50 px-4 py-2.5 text-sm text-[#B42318]">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded border border-red-700/30 bg-red-50 px-4 py-2.5 text-sm text-[#B42318]">
                    <div class="font-semibold mb-1">Periksa kembali isian formulir:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }
</script>
@stack('scripts')
</body>
</html>
