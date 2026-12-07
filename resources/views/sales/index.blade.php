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
            <form action="{{ route('sales.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="sale-product-id" name="product_id" value="{{ old('product_id') }}" required>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Nama Pembeli</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Contoh: Budi (kosongkan = Umum)"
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
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Cari & Pilih Barang</label>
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
                    <p id="sale-selected-info" class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 hidden"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Jumlah (Qty)</label>
                    <input id="sale-qty" type="number" name="qty" min="1" value="{{ old('qty', 1) }}" required
                        class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
            <div class="overflow-x-auto">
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
                        @forelse ($todaySales as $sale)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                <td class="px-4 py-2.5 font-mono text-xs font-bold text-indigo-600 dark:text-indigo-400">{{ $sale->queue_number ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 text-slate-700 dark:text-slate-200">{{ $sale->customer_name ?? 'Umum' }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-900 dark:text-white">{{ $sale->product->name ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-right text-slate-700 dark:text-slate-200">{{ $sale->qty }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($sale->total_revenue, 0, ',', '.') }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <a href="{{ route('sales.receipt', $sale) }}" target="_blank"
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
    const hiddenId = document.getElementById('sale-product-id');
    const dropdown = document.getElementById('sale-product-dropdown');
    const selectedInfo = document.getElementById('sale-selected-info');
    const qtyInput = document.getElementById('sale-qty');
    const totalEl = document.getElementById('sale-total');

    let selectedPrice = 0;

    function updateTotal() {
        const qty = Number(qtyInput?.value || 0);
        totalEl.textContent = `Rp ${(selectedPrice * qty).toLocaleString('id-ID')}`;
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
        hiddenId.value = p.id;
        searchInput.value = p.name;
        selectedPrice = Number(p.sell_price);
        selectedInfo.textContent = `Dipilih: ${p.name} (Stok tersedia: ${p.stock} ${p.unit}, Harga: Rp ${selectedPrice.toLocaleString('id-ID')})`;
        selectedInfo.classList.remove('hidden');
        dropdown.classList.add('hidden');
        updateTotal();
    }

    categorySelect?.addEventListener('change', () => {
        if (!dropdown.classList.contains('hidden') || searchInput.value.trim() !== '') {
            renderDropdown(searchInput.value);
        }
    });
    searchInput?.addEventListener('focus', () => renderDropdown(searchInput.value));
    searchInput?.addEventListener('input', () => {
        hiddenId.value = '';
        selectedPrice = 0;
        selectedInfo.classList.add('hidden');
        updateTotal();
        renderDropdown(searchInput.value);
    });

    document.addEventListener('click', (e) => {
        if (!searchInput?.contains(e.target) && !dropdown?.contains(e.target)) {
            dropdown?.classList.add('hidden');
        }
    });

    qtyInput?.addEventListener('input', updateTotal);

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
</script>
@endpush
