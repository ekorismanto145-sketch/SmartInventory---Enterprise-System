@extends('layouts.app')

@section('title', 'Laporan Inventaris — SmartInventory')

@section('content')
<div class="space-y-6">
    {{-- Header & Tombol Cetak --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="file-bar-chart" class="w-6 h-6 text-indigo-600 dark:text-indigo-400"></i>
                <span>Laporan Inventaris</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan valuasi stok dan detail seluruh produk.</p>
        </div>
        <button onclick="window.print()"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Laporan</span>
        </button>
    </div>

    {{-- Filter Tanggal Laporan --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm print:hidden">
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" max="{{ $todayDate }}" required
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white dark:[color-scheme:dark] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" max="{{ $todayDate }}" required
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white dark:[color-scheme:dark] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Terapkan</span>
                </button>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm font-medium transition">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    <span>Reset</span>
                </a>
            </div>
        </form>
    </div>

    {{-- Header Khusus Cetak --}}
    <div class="hidden print:block border-b border-slate-300 pb-4 mb-4">
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Laporan Inventaris & Penjualan — SmartInventory System</h1>
        <p class="text-xs text-slate-600 dark:text-slate-300">
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }} |
            Dicetak oleh: {{ Auth::user()->name }} ({{ strtoupper(Auth::user()->role) }}) | {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    {{-- Ringkasan Penjualan Periode Terpilih --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d/m') }}–{{ \Carbon\Carbon::parse($endDate)->format('d/m') }})</p>
            <p class="text-xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($salesSummary['transactions']) }}x</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Barang Terjual</p>
            <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ number_format($salesSummary['qty_sold']) }} unit</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Pendapatan Periode</p>
            <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">Rp {{ number_format($salesSummary['revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Keuntungan Periode</p>
            <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($salesSummary['profit'], 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Ringkasan Valuasi --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Total SKU / Stok</p>
            <p class="text-xl font-bold text-slate-900 dark:text-white mt-1">{{ $totalProducts }} SKU <span class="text-sm font-normal text-slate-500 dark:text-slate-400">({{ number_format($totalStock) }} unit)</span></p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Total Nilai Modal (Beli)</p>
            <p class="text-xl font-bold text-slate-900 dark:text-white mt-1">Rp {{ number_format($totalBuyValue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Potensi Omzet (Jual)</p>
            <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">Rp {{ number_format($totalSellValue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Potensi Laba Kotor</p>
            <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($potentialProfit, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Tabel Ringkasan Kategori --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/70">
            <h2 class="text-sm font-bold text-slate-800 dark:text-white">Ringkasan per Kategori</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-600 dark:text-slate-300 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Kategori</th>
                        <th class="px-4 py-2.5 text-right">Jumlah SKU</th>
                        <th class="px-4 py-2.5 text-right">Total Stok</th>
                        <th class="px-4 py-2.5 text-right">Nilai Modal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach ($categorySummary as $cat)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-2.5 font-medium text-slate-900 dark:text-white">{{ $cat->category }}</td>
                            <td class="px-4 py-2.5 text-right text-slate-600 dark:text-slate-300">{{ $cat->product_count }}</td>
                            <td class="px-4 py-2.5 text-right text-slate-600 dark:text-slate-300">{{ number_format($cat->total_stock) }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold text-slate-800 dark:text-slate-100">Rp {{ number_format($cat->asset_value, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Seluruh Produk --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/70">
            <h2 class="text-sm font-bold text-slate-800 dark:text-white">Detail Stok Seluruh Produk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 text-xs">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-600 dark:text-slate-300 uppercase font-semibold">
                    <tr>
                        <th class="px-4 py-2.5 text-left">SKU</th>
                        <th class="px-4 py-2.5 text-left">Nama Barang</th>
                        <th class="px-4 py-2.5 text-left">Kategori</th>
                        <th class="px-4 py-2.5 text-right">Stok</th>
                        <th class="px-4 py-2.5 text-right">Harga Beli</th>
                        <th class="px-4 py-2.5 text-right">Harga Jual</th>
                        <th class="px-4 py-2.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <td class="px-4 py-2 font-mono text-slate-700 dark:text-slate-300">{{ $product->sku }}</td>
                            <td class="px-4 py-2 font-medium text-slate-900 dark:text-white">{{ $product->name }}</td>
                            <td class="px-4 py-2 text-slate-600 dark:text-slate-300">{{ $product->category }}</td>
                            <td class="px-4 py-2 text-right font-semibold {{ $product->isKritis() ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-slate-100' }}">{{ $product->stock }} {{ $product->unit }}</td>
                            <td class="px-4 py-2 text-right text-slate-600 dark:text-slate-300">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right font-medium text-slate-800 dark:text-slate-100">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-center">
                                @if ($product->isKritis())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300">KRITIS</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300">AMAN</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
