<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="turbo-cache-control" content="no-preview">
    <title>@yield('title', 'SmartInventory — Enterprise System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
        (function () {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.12/dist/turbo.es2017-esm.min.js"></script>
    <script>
        document.addEventListener('turbo:load', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        // Auto-refresh data di background (tanpa reload halaman & tanpa mengganggu saat mengetik)
        if (!window.__smartInventoryAutoRefresh) {
            window.__smartInventoryAutoRefresh = setInterval(function () {
                if (document.visibilityState !== 'visible') return;
                const active = document.activeElement;
                if (active && ['INPUT', 'TEXTAREA', 'SELECT'].includes(active.tagName)) return;
                if (window.Turbo) {
                    window.Turbo.visit(window.location.href, { action: 'replace' });
                }
            }, 15000);
        }
    </script>
    <style>
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        @keyframes pageFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        main {
            animation: pageFadeUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 min-h-screen flex transition-colors duration-200">
    @auth
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-indigo-800 dark:bg-slate-950 text-white border-r border-indigo-900 dark:border-slate-800 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out print:hidden">
            <div class="h-16 px-5 flex items-center justify-between border-b border-indigo-500/50 dark:border-slate-800">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight">
                    <span class="bg-white text-indigo-700 p-1.5 rounded-md flex items-center justify-center">
                        <i data-lucide="boxes" class="w-4 h-4"></i>
                    </span>
                    <span>SmartInventory</span>
                </a>
                <button id="sidebar-close" type="button" class="lg:hidden p-1.5 rounded-md hover:bg-indigo-700 dark:hover:bg-slate-800">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-medium overflow-y-auto">
                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('products.index') && request('tab') !== 'stok' ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('products.index', ['tab' => 'stok']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('products.index') && request('tab') === 'stok' ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Stok</span>
                </a>

                @if (Auth::user()->isKasir())
                    <a href="{{ route('sales.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('sales.*') ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span>Penjualan</span>
                    </a>
                @endif

                <a href="{{ route('reports.ai') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('reports.ai') ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    <span>Insight AI</span>
                </a>

                @if (Auth::user()->isAdmin())
                    <div class="pt-3 mt-3 border-t border-indigo-500/50 dark:border-slate-800">
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-indigo-200 dark:text-slate-400">Admin</p>
                        <a href="{{ route('reports.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('reports.index') ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                            <i data-lucide="file-bar-chart" class="w-4 h-4"></i>
                            <span>Laporan</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('users.*') ? 'bg-indigo-900/80 dark:bg-slate-800 text-white' : 'text-indigo-100 hover:bg-indigo-700/60 dark:hover:bg-slate-900' }}">
                            <i data-lucide="users" class="w-4 h-4"></i>
                            <span>Kelola Akun</span>
                        </a>
                    </div>
                @endif

                <div class="pt-3 mt-3 border-t border-indigo-500/50 dark:border-slate-800">
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('profile.*') ? 'bg-indigo-950/70 dark:bg-slate-800 text-white' : 'text-white/90 hover:bg-indigo-700/70 dark:hover:bg-slate-900' }}">
                        <i data-lucide="user-circle" class="w-4 h-4"></i>
                        <span>Profil</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-indigo-500/50 dark:border-slate-800 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        @if (Auth::user()->avatar)
                            <img src="{{ str_starts_with(Auth::user()->avatar, 'data:') ? Auth::user()->avatar : asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}"
                                 class="w-9 h-9 rounded-full object-cover border border-indigo-400 shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-full bg-indigo-900 dark:bg-slate-800 text-indigo-100 flex items-center justify-center text-sm font-bold shrink-0">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-indigo-900 dark:bg-slate-800 text-[10px] uppercase tracking-wider font-bold">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                    </div>
                    <button id="theme-toggle" type="button" title="Ganti Mode Tampilan"
                            class="p-2 rounded-lg bg-indigo-900/80 dark:bg-slate-800 hover:bg-indigo-950 dark:hover:bg-slate-700 text-indigo-100 transition">
                        <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
                        <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
                    </button>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="openLogoutModal()" class="w-full inline-flex items-center justify-center gap-2 bg-rose-600 dark:bg-rose-700 hover:bg-rose-700 dark:hover:bg-rose-600 text-white px-3 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    @endauth

    <div id="main-wrapper" class="flex-1 flex flex-col min-w-0 {{ Auth::check() ? 'lg:pl-64' : '' }} transition-all duration-300 ease-in-out print:pl-0">
        {{-- Topbar --}}
        <header class="h-14 bg-white dark:bg-slate-950 border-b border-slate-200 dark:border-slate-800 px-4 flex items-center justify-between print:hidden">
            <div class="flex items-center gap-3">
                @auth
                    <button id="sidebar-toggle" type="button" title="Buka/Tutup Sidebar"
                            class="p-2 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                @endauth
                <span class="font-bold text-slate-900 dark:text-white flex items-center gap-2 {{ Auth::check() ? 'lg:hidden' : '' }}">
                    <i data-lucide="boxes" class="w-5 h-5 text-indigo-600 dark:text-indigo-400"></i>
                    <span>SmartInventory</span>
                </span>
            </div>

            @guest
                <button id="theme-toggle-guest" type="button" title="Ganti Mode Tampilan"
                        class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition">
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
                    <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
                </button>
            @endguest
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 py-4 text-center text-xs text-slate-500 dark:text-slate-400 print:hidden">
            SmartInventory System &copy; {{ date('Y') }}
        </footer>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    <div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-6 shadow-xl text-center space-y-4">
            <div class="mx-auto w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                <i data-lucide="log-out" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Konfirmasi Keluar</h3>
                <p class="text-sm text-slate-500 dark:text-slate-300 mt-1">Apakah yakin ingin keluar?</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeLogoutModal()"
                        class="flex-1 px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-600 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('logout-form').submit()"
                        class="flex-1 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition">
                    Oke
                </button>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            const m = document.getElementById('logout-modal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        }
        function closeLogoutModal() {
            const m = document.getElementById('logout-modal');
            if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
        }
        if (window.lucide) {
            lucide.createIcons();
        }
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            window.dispatchEvent(new Event('themeChanged'));
        }
        document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
        document.getElementById('theme-toggle-guest')?.addEventListener('click', toggleTheme);

        const sidebar = document.getElementById('sidebar');
        const mainWrapper = document.getElementById('main-wrapper');
        document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
            if (!sidebar) return;
            if (window.innerWidth >= 1024) {
                const isClosed = sidebar.classList.toggle('lg:translate-x-0');
                sidebar.classList.toggle('-translate-x-full', !isClosed);
                mainWrapper?.classList.toggle('lg:pl-64', isClosed);
            } else {
                sidebar.classList.toggle('-translate-x-full');
            }
        });
        document.getElementById('sidebar-close')?.addEventListener('click', () => sidebar?.classList.add('-translate-x-full'));
    </script>
    @stack('scripts')
</body>
</html>
