@extends('layouts.app')

@section('title', 'Penjualan Kasir — SmartInventory')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i data-lucide="shopping-cart" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
            <span>Transaksi Penjualan</span>
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Catat penjualan barang; stok dan pendapatan dashboard akan otomatis diperbarui.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Penjualan --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-5 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Input Penjualan Baru</h2>
            <form id="sale-form" action="{{ route('sales.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Nama Pembeli</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Masukan Nama"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Filter Kategori</label>
                    <select id="sale-category"
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($products->pluck('category')->unique()->sort() as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="relative">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Cari & Tambah Barang</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input id="sale-product-search" type="text" autocomplete="off"
                               placeholder="Ketik nama atau SKU barang (misal: M)..."
                               class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    {{-- Dropdown hasil pencarian responsif --}}
                    <div id="sale-product-dropdown"
                         class="hidden absolute z-30 mt-1 w-full max-h-56 overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-lg divide-y divide-slate-100 dark:divide-slate-800">
                    </div>
                </div>

                {{-- Daftar Barang Dipilih (Keranjang) --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Keranjang Belanja</label>
                    <div id="cart-items" class="space-y-2 max-h-52 overflow-y-auto">
                        <p id="cart-empty" class="text-xs text-slate-400 dark:text-slate-500 italic py-2 text-center border border-dashed border-slate-200 dark:border-slate-700 rounded-lg">
                            Belum ada barang dipilih. Klik barang dari pencarian di atas.
                        </p>
                    </div>
                    <div id="cart-hidden-inputs"></div>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700 flex items-center justify-between text-sm">
                    <span class="text-slate-600 dark:text-slate-300 font-medium">Total Bayar:</span>
                    <span id="sale-total" class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Rp 0</span>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Proses Penjualan</span>
                </button>
            </form>
        </div>

        {{-- Riwayat Penjualan Hari Ini --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-md shadow-slate-200/70 dark:shadow-slate-950/60 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/70 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-800 dark:text-white">Riwayat Penjualan Hari Ini</h2>
                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="realtime-clock">{{ now()->translatedFormat('l, d M Y • H:i:s') }}</span>
                </div>
            </div>

            {{-- Filter Riwayat Penjualan --}}
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                <form action="{{ route('sales.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nomor antrean (misal: A-001)..."
                            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white pl-9 pr-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-800 dark:bg-indigo-600 hover:bg-slate-900 dark:hover:bg-indigo-700 text-white text-xs font-semibold transition">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-medium transition">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span>Reset</span>
                        </a>
                    </div>
                </form>
            </div>

            <div id="sales-table-container" class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-600 dark:text-slate-300 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Antrean</th>
                            <th class="px-4 py-2.5 text-left">Tanggal & Waktu</th>
                            <th class="px-4 py-2.5 text-left">Pembeli</th>
                            <th class="px-4 py-2.5 text-left">Barang</th>
                            <th class="px-4 py-2.5 text-right">Qty</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                            <th class="px-4 py-2.5 text-center">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse ($todaySales as $queue => $group)
                            @php
                                $first = $group->first();
                                $totalQty = $group->sum('qty');
                                $totalRev = $group->sum('total_revenue');
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                <td class="px-4 py-2.5 font-mono text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ $first->queue_number ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $first->sold_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 text-slate-700 dark:text-slate-200">{{ $first->customer_name ?? 'Umum' }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-900 dark:text-white text-xs">
                                    <ul class="space-y-0.5">
                                        @foreach ($group as $item)
                                            <li>&bull; {{ $item->product->name ?? '-' }} <span class="text-slate-500 dark:text-slate-400">({{ $item->qty }})</span></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-4 py-2.5 text-right text-slate-700 dark:text-slate-200">{{ $totalQty }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($totalRev, 0, ',', '.') }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <a href="{{ route('sales.receipt', $first) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-900 transition">
                                        <i data-lucide="printer" class="w-3 h-3"></i>
                                        <span>Cetak</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">Belum ada transaksi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const productsData = @json($products);
    const categorySelect = document.getElementById('sale-category');
    const searchInput = document.getElementById('sale-product-search');
    const dropdown = document.getElementById('sale-product-dropdown');
    const cartContainer = document.getElementById('cart-items');
    const cartEmpty = document.getElementById('cart-empty');
    const hiddenInputs = document.getElementById('cart-hidden-inputs');
    const totalEl = document.getElementById('sale-total');

    let cart = [];

    function renderCart() {
        if (cart.length === 0) {
            cartContainer.innerHTML = '';
            cartContainer.appendChild(cartEmpty);
            cartEmpty.classList.remove('hidden');
            hiddenInputs.innerHTML = '';
            totalEl.textContent = 'Rp 0';
            return;
        }

        let total = 0;
        cartContainer.innerHTML = cart.map((item, idx) => {
            const sub = item.price * item.qty;
            total += sub;
            return `
                <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2 text-xs">
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-900 dark:text-white truncate">${item.name}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Rp ${item.price.toLocaleString('id-ID')} &times; ${item.qty} = <strong class="text-indigo-600 dark:text-indigo-400">Rp ${sub.toLocaleString('id-ID')}</strong></p>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" onclick="changeQty(${idx}, -1)" class="w-6 h-6 rounded bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-white font-bold">-</button>
                        <span class="w-6 text-center font-semibold text-slate-900 dark:text-white">${item.qty}</span>
                        <button type="button" onclick="changeQty(${idx}, 1)" class="w-6 h-6 rounded bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-white font-bold">+</button>
                        <button type="button" onclick="removeCart(${idx})" class="ml-1 w-6 h-6 rounded bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400 font-bold">&times;</button>
                    </div>
                </div>
            `;
        }).join('');

        hiddenInputs.innerHTML = cart.map((item, idx) => `
            <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
            <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
        `).join('');

        totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    function changeQty(idx, delta) {
        const item = cart[idx];
        if (!item) return;
        const nextQty = item.qty + delta;
        if (nextQty <= 0) {
            cart.splice(idx, 1);
        } else if (nextQty <= item.stock) {
            item.qty = nextQty;
        }
        renderCart();
    }

    function removeCart(idx) {
        cart.splice(idx, 1);
        renderCart();
    }

    function renderDropdown(query) {
        const q = query.trim().toLowerCase();
        const cat = categorySelect?.value || '';
        const matches = productsData.filter(p =>
            (!cat || p.category === cat) &&
            (p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q))
        );

        if (matches.length === 0) {
            dropdown.innerHTML = `<div class="px-3 py-2.5 text-xs text-slate-500 dark:text-slate-400">Barang tidak ditemukan.</div>`;
        } else {
            dropdown.innerHTML = matches.map(p => `
                <button type="button"
                        onclick="selectProduct(${p.id})"
                        class="w-full text-left px-3 py-2 text-xs hover:bg-indigo-50 dark:hover:bg-slate-800 transition flex items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">${p.name}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">${p.sku} &bull; Stok: ${p.stock} ${p.unit}</p>
                    </div>
                    <span class="font-bold text-indigo-600 dark:text-indigo-400 shrink-0">Rp ${Number(p.sell_price).toLocaleString('id-ID')}</span>
                </button>
            `).join('');
        }
        dropdown.classList.remove('hidden');
    }

    function selectProduct(id) {
        const p = productsData.find(item => item.id === id);
        if (!p) return;
        const existing = cart.find(c => c.id === p.id);
        if (existing) {
            if (existing.qty < p.stock) existing.qty += 1;
        } else {
            cart.push({ id: p.id, name: p.name, price: Number(p.sell_price), stock: Number(p.stock), qty: 1 });
        }
        searchInput.value = '';
        dropdown.classList.add('hidden');
        renderCart();
    }

    categorySelect?.addEventListener('change', () => {
        if (!dropdown.classList.contains('hidden') || searchInput.value.trim() !== '') {
            renderDropdown(searchInput.value);
        }
    });
    searchInput?.addEventListener('focus', () => renderDropdown(searchInput.value));
    searchInput?.addEventListener('input', () => renderDropdown(searchInput.value));

    document.addEventListener('click', (e) => {
        if (!searchInput?.contains(e.target) && !dropdown?.contains(e.target)) {
            dropdown?.classList.add('hidden');
        }
    });

    // Jam & Tanggal Real-time
    const clockEl = document.getElementById('realtime-clock');
    function updateClock() {
        if (!clockEl) return;
        const now = new Date();
        const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' });
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        clockEl.textContent = `${dateStr} • ${timeStr}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Live Search Riwayat Penjualan
    const salesSearchInput = document.querySelector('form[action="{{ route('sales.index') }}"] input[name="q"]');
    const salesTableContainer = document.getElementById('sales-table-container');
    let salesTimer = null;

    salesSearchInput?.addEventListener('input', () => {
        clearTimeout(salesTimer);
        salesTimer = setTimeout(async () => {
            if (!salesTableContainer) return;
            const q = salesSearchInput.value.trim();
            const url = `{{ route('sales.index') }}${q ? '?q=' + encodeURIComponent(q) : ''}`;
            history.replaceState(null, '', url);
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const next = doc.getElementById('sales-table-container');
            if (next) {
                salesTableContainer.innerHTML = next.innerHTML;
                if (window.lucide) lucide.createIcons();
            }
        }, 250);
    });
</script>
@endpush
