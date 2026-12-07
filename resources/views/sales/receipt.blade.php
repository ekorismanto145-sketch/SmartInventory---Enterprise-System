@extends('layouts.app')

@section('title', 'Struk Penjualan ' . ($sale->queue_number ?? '') . ' — SmartInventory')

@section('content')
<div class="max-w-sm mx-auto space-y-4">
    <div class="flex items-center justify-between print:hidden">
        <a href="{{ route('sales.index') }}" class="text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">&larr; Kembali ke Penjualan</a>
        <button onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Struk</span>
        </button>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 shadow-md font-mono text-xs text-slate-800 dark:text-slate-100 space-y-4">
        <div class="text-center border-b border-dashed border-slate-300 dark:border-slate-600 pb-3">
            <h1 class="text-base font-bold uppercase tracking-wider">SmartInventory</h1>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">Struk Pembelian Resmi</p>
        </div>

        <div class="text-center py-2 rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
            <p class="text-[10px] uppercase tracking-widest text-slate-500 dark:text-slate-400">Nomor Antrean</p>
            <p class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $sale->queue_number ?? 'A-001' }}</p>
        </div>

        <div class="space-y-1 border-b border-dashed border-slate-300 dark:border-slate-600 pb-3">
            <div class="flex justify-between">
                <span class="text-slate-500 dark:text-slate-400">Tanggal:</span>
                <span>{{ $sale->sold_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 dark:text-slate-400">Pembeli:</span>
                <span class="font-semibold">{{ $sale->customer_name ?? 'Umum' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 dark:text-slate-400">Kasir:</span>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>

        <div class="space-y-2 border-b border-dashed border-slate-300 dark:border-slate-600 pb-3">
            @foreach ($items as $item)
                <div>
                    <p class="font-bold">{{ $item->product->name ?? '-' }}</p>
                    <div class="flex justify-between text-slate-600 dark:text-slate-300">
                        <span>{{ $item->qty }} x Rp {{ number_format($item->sell_price, 0, ',', '.') }}</span>
                        <span class="font-bold text-slate-900 dark:text-white">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-between text-sm font-bold pt-1">
            <span>TOTAL BAYAR</span>
            <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format($items->sum('total_revenue'), 0, ',', '.') }}</span>
        </div>

        <p class="text-center text-[11px] text-slate-500 dark:text-slate-400 pt-2 border-t border-dashed border-slate-300 dark:border-slate-600">
            Terima kasih telah berbelanja!
        </p>
    </div>
</div>
@endsection
