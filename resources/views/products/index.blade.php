@extends('layouts.app')

@section('title', 'Dashboard Inventaris — SmartInventory')

@section('content')
<style>
    @keyframes dashFadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .dash-card-animate {
        opacity: 0;
        animation: dashFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
<div class="space-y-6">
    @if (request('tab') === 'stok')
        {{-- Header Stok --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="layers" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
                    <span>Manajemen Stok</span>
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Kelola data produk dan pantau ketersediaan stok.</p>
            </div>
            @if (Auth::user()->isAdmin())
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambah Barang</span>
                </a>
            @endif
        </div>
    @else
        {{-- Header Dashboard --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="layout-dashboard" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
                <span>Dashboard</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan inventaris dan grafik distribusi stok.</p>
        </div>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div style="animation-delay: 0ms;" class="dash-card-animate bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Produk</p>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($totalProducts) }}</p>
                </div>
                <div class="p-3 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
                    <i data-lucide="boxes" class="w-6 h-6"></i>
                </div>
            </div>

            <div style="animation-delay: 90ms;" class="dash-card-animate bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nilai Aset (Beli)</p>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
                </div>
                <div class="p-3 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
            </div>

            <div style="animation-delay: 180ms;" class="dash-card-animate bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Terjual Hari Ini</p>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Real-time"></span>
                    </div>
                    <p id="sold-today-val" class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ number_format($soldToday) }} <span class="text-sm font-normal">unit</span></p>
                </div>
                <div class="p-3 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400">
                    <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                </div>
            </div>

            <div style="animation-delay: 270ms;" class="dash-card-animate bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:-translate-y-0.5 hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-1.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pendapatan Hari Ini</p>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" title="Real-time"></span>
                    </div>
                    <p id="revenue-today-val" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">Rp {{ number_format($revenueToday, 0, ',', '.') }}</p>
                </div>
                <div class="p-3 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400">
                    <i data-lucide="banknote" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    @endif

    @if (request('tab') === 'stok')
    {{-- Pencarian & Filter Stok --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
        <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            <input type="hidden" name="tab" value="stok">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari SKU atau nama barang..."
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <select name="category" class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-200 px-2 whitespace-nowrap">
                <input type="checkbox" name="kritis" value="1" @checked($kritisOnly)
                    class="rounded border-slate-300 dark:border-slate-600 text-rose-600 focus:ring-rose-500">
                <span>Hanya Stok Kritis</span>
            </label>

            <a href="{{ route('products.index', ['tab' => 'stok']) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm font-medium transition">
                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                <span>Reset</span>
            </a>
        </form>
    </div>

    {{-- Tabel Produk --}}
    <div id="products-table-container" class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/70 text-slate-600 dark:text-slate-300 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">SKU</th>
                        <th class="px-4 py-3 text-left">Nama Barang</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        @if (Auth::user()->isAdmin())
                            <th class="px-4 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $product->sku }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $product->category }}</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $product->isKritis() ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-slate-100' }}">
                                {{ $product->stock }} {{ $product->unit }}
                                <span class="block text-xs font-normal text-slate-400 dark:text-slate-400">Min: {{ $product->min_stock }}</span>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-300">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-slate-800 dark:text-slate-100 font-medium">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($product->isKritis())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300">
                                        Kritis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300">
                                        Aman
                                    </span>
                                @endif
                            </td>
                            @if (Auth::user()->isAdmin())
                                <td class="px-4 py-3 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-900 transition">
                                            <i data-lucide="pencil" class="w-3 h-3"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $product->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 hover:bg-rose-200 dark:hover:bg-rose-900 transition">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->isAdmin() ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data barang yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- Grafik Dashboard (Keuntungan & Kerugian + Distribusi Stok) --}}
    @else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if (Auth::user()->isAdmin())
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:shadow-xl transition-shadow duration-300">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-5 h-5 text-emerald-600 dark:text-emerald-400"></i>
                            <span>Grafik Keuntungan & Kerugian</span>
                        </h2>
                        <div class="flex items-center gap-3 mt-1 text-xs text-slate-600 dark:text-slate-300">
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Keuntungan (Hijau)</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Kerugian (Merah)</span>
                        </div>
                    </div>
                    <div class="inline-flex rounded-lg bg-slate-100 dark:bg-slate-900 p-1 text-xs font-semibold">
                        <button type="button" onclick="switchProfitChart('harian', this)" class="profit-tab px-2.5 py-1 rounded-md bg-indigo-600 text-white transition">Harian</button>
                        <button type="button" onclick="switchProfitChart('mingguan', this)" class="profit-tab px-2.5 py-1 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition">Mingguan</button>
                        <button type="button" onclick="switchProfitChart('bulanan', this)" class="profit-tab px-2.5 py-1 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition">Bulanan</button>
                        <button type="button" onclick="switchProfitChart('tahunan', this)" class="profit-tab px-2.5 py-1 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition">Tahunan</button>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="profitChart"></canvas>
                </div>
            </div>
        @endif

        <div class="{{ Auth::user()->isAdmin() ? '' : 'lg:col-span-2' }} bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3 flex items-center gap-2">
                <i data-lucide="bar-chart-2" class="w-5 h-5 text-indigo-600 dark:text-indigo-400"></i>
                <span>Distribusi Stok per Kategori</span>
            </h2>
            <div class="h-64">
                <canvas id="stockChart"></canvas>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('turbo:load', function () {
    const searchInput = document.querySelector('input[name="q"]');
    const categorySelect = document.querySelector('select[name="category"]');
    const kritisCheckbox = document.querySelector('input[name="kritis"]');
    const tableContainer = document.getElementById('products-table-container');

    if (!tableContainer || tableContainer.dataset.filterBound) return;
    tableContainer.dataset.filterBound = '1';

    let searchTimer = null;
    async function liveFilter() {
        const params = new URLSearchParams();
        params.set('tab', 'stok');
        if (searchInput?.value.trim()) params.set('q', searchInput.value.trim());
        if (categorySelect?.value) params.set('category', categorySelect.value);
        if (kritisCheckbox?.checked) params.set('kritis', '1');

        const url = `{{ route('products.index') }}${params.toString() ? '?' + params.toString() : ''}`;
        history.replaceState(null, '', url);

        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextTable = doc.getElementById('products-table-container');
        if (nextTable) {
            tableContainer.innerHTML = nextTable.innerHTML;
            if (window.lucide) lucide.createIcons();
        }
    }

    searchInput?.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(liveFilter, 250);
    });
    categorySelect?.addEventListener('change', liveFilter);
    kritisCheckbox?.addEventListener('change', liveFilter);
});

    const ctx = document.getElementById('stockChart');
    let stockChartInstance = null;
    if (ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#f8fafc' : '#0f172a';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(100, 116, 139, 0.3)';

        const chartCtx = ctx.getContext('2d');
        const gradient = chartCtx.createLinearGradient(0, 0, 0, 260);
        if (isDark) {
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.95)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.35)');
        } else {
            gradient.addColorStop(0, 'rgba(55, 48, 163, 0.95)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.65)');
        }

        const labels = @json($chartData->pluck('category'));
        const values = @json($chartData->pluck('total_stock'));
        const totalAll = values.reduce((a, b) => a + Number(b), 0);

        stockChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Stok',
                    data: values,
                    backgroundColor: gradient,
                    hoverBackgroundColor: 'rgba(99, 102, 241, 1)',
                    borderColor: 'rgba(129, 140, 248, 1)',
                    borderWidth: 1.5,
                    borderRadius: 10,
                    borderSkipped: false,
                    barPercentage: 0.55
                }]
            },
            options: {
                devicePixelRatio: Math.max(window.devicePixelRatio || 1, 2),
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1400,
                    easing: 'easeOutQuart',
                    delay: (context) => context.type === 'data' && context.mode === 'default' ? context.dataIndex * 150 : 0
                },
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                onClick: (event, elements) => {
                    if (elements.length > 0 && categorySelect) {
                        const clickedCategory = labels[elements[0].index];
                        categorySelect.value = categorySelect.value === clickedCategory ? '' : clickedCategory;
                        liveFilter();
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#0f172a' : '#1e293b',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: (item) => {
                                const val = Number(item.raw);
                                const pct = totalAll > 0 ? ((val / totalAll) * 100).toFixed(1) : 0;
                                return `Total Stok: ${val.toLocaleString('id-ID')} unit (${pct}%)`;
                            },
                            afterLabel: () => 'Klik batang untuk filter kategori'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { weight: '600' } }
                    }
                }
            }
        });
    }
    // Real-time polling untuk Terjual Hari Ini & Pendapatan Hari Ini
    const soldEl = document.getElementById('sold-today-val');
    const revEl = document.getElementById('revenue-today-val');
    if (soldEl && revEl) {
        setInterval(async () => {
            try {
                const res = await fetch('{{ route('dashboard.stats') }}');
                if (!res.ok) return;
                const data = await res.json();
                soldEl.innerHTML = `${Number(data.sold_today).toLocaleString('id-ID')} <span class="text-sm font-normal">unit</span>`;
                revEl.textContent = `Rp ${Number(data.revenue_today).toLocaleString('id-ID')}`;
            } catch (e) {}
        }, 5000);
    }

    // Grafik Keuntungan & Kerugian (Harian, Mingguan, Bulanan, Tahunan)
    const profitDataMap = @json($profitCharts);
    const lossDataMap = @json($lossCharts);
    const profitCanvas = document.getElementById('profitChart');
    let profitChartInstance = null;

    function renderProfitChart(period) {
        if (!profitCanvas) return;
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#e2e8f0' : '#0f172a';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(100, 116, 139, 0.3)';
        const profitSet = profitDataMap[period] || { labels: [], values: [] };
        const lossSet = lossDataMap[period] || { labels: [], values: [] };

        if (profitChartInstance) {
            profitChartInstance.destroy();
        }

        const pCtx = profitCanvas.getContext('2d');
        const pGrad = pCtx.createLinearGradient(0, 0, 0, 260);
        pGrad.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
        pGrad.addColorStop(1, 'rgba(16, 185, 129, 0.02)');

        const lGrad = pCtx.createLinearGradient(0, 0, 0, 260);
        lGrad.addColorStop(0, 'rgba(244, 63, 94, 0.35)');
        lGrad.addColorStop(1, 'rgba(244, 63, 94, 0.02)');

        profitChartInstance = new Chart(profitCanvas, {
            type: 'line',
            data: {
                labels: profitSet.labels,
                datasets: [
                    {
                        label: 'Keuntungan (Hijau)',
                        data: profitSet.values,
                        borderColor: '#10b981',
                        backgroundColor: pGrad,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Kerugian (Merah)',
                        data: lossSet.values,
                        borderColor: '#f43f5e',
                        backgroundColor: lGrad,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#f43f5e',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                devicePixelRatio: Math.max(window.devicePixelRatio || 1, 2),
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: isDark ? '#0f172a' : '#1e293b',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (item) => `${item.dataset.label}: Rp ${Number(item.raw).toLocaleString('id-ID')}`
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textColor, font: { weight: '600' } } },
                    y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor, font: { weight: '600' } } }
                }
            }
        });
    }

    function switchProfitChart(period, btn) {
        document.querySelectorAll('.profit-tab').forEach(b => {
            b.classList.remove('bg-indigo-600', 'text-white');
            b.classList.add('text-slate-600', 'dark:text-slate-300');
        });
        btn.classList.add('bg-indigo-600', 'text-white');
        btn.classList.remove('text-slate-600', 'dark:text-slate-300');
        renderProfitChart(period);
    }

    if (profitCanvas) {
        renderProfitChart('harian');
    }

    window.addEventListener('themeChanged', () => {
        const isDark = document.documentElement.classList.contains('dark');
        const newTextColor = isDark ? '#f8fafc' : '#0f172a';
        const newGridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(100, 116, 139, 0.3)';

        if (stockChartInstance) {
            stockChartInstance.options.scales.x.ticks.color = newTextColor;
            stockChartInstance.options.scales.y.ticks.color = newTextColor;
            stockChartInstance.options.scales.y.grid.color = newGridColor;
            stockChartInstance.update();
        }
        if (profitChartInstance) {
            profitChartInstance.options.scales.x.ticks.color = newTextColor;
            profitChartInstance.options.scales.y.ticks.color = newTextColor;
            profitChartInstance.options.scales.y.grid.color = newGridColor;
            profitChartInstance.update();
        }
    });
</script>
@endpush
