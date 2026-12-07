<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $search = $request->query('q');

        $salesQuery = Sale::with('product')
            ->whereDate('sold_at', Carbon::today())
            ->orderByDesc('sold_at');

        if (!empty($search)) {
            $salesQuery->where('queue_number', 'like', "%{$search}%");
        }

        // Kelompokkan per nomor antrean agar 1 pembeli tampil dalam 1 baris & 1 struk
        $todaySales = $salesQuery->get()->groupBy(fn ($s) => $s->queue_number ?? ('ID-' . $s->id));

        return view('sales.index', compact('products', 'todaySales', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'       => 'nullable|string|max:100',
            'items'               => 'required|array|min:1',
            'items.*.product_id'  => 'required|exists:products,id',
            'items.*.qty'         => 'required|integer|min:1',
        ]);

        // Validasi stok semua item sebelum transaksi
        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($item['qty'] > $product->stock) {
                return back()->withErrors([
                    'items' => "Stok {$product->name} tidak mencukupi (tersedia: {$product->stock} {$product->unit}).",
                ])->withInput();
            }
        }

        $queueNumber = 'A-' . str_pad((string) (Sale::whereDate('sold_at', Carbon::today())->distinct('queue_number')->count('queue_number') + 1), 3, '0', STR_PAD_LEFT);
        $now = now();

        DB::transaction(function () use ($validated, $queueNumber, $now) {
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) $item['qty'];
                $revenue = $qty * $product->sell_price;
                $profit = $qty * ($product->sell_price - $product->buy_price);

                Sale::create([
                    'product_id'    => $product->id,
                    'customer_name' => $validated['customer_name'] ?: 'Umum',
                    'queue_number'  => $queueNumber,
                    'qty'           => $qty,
                    'sell_price'    => $product->sell_price,
                    'buy_price'     => $product->buy_price,
                    'total_revenue' => $revenue,
                    'profit'        => $profit,
                    'sold_at'       => $now,
                ]);

                $product->decrement('stock', $qty);
            }
        });

        $totalItems = count($validated['items']);
        return redirect()->route('sales.index')
            ->with('success', "Penjualan ({$totalItems} jenis barang) — Antrean {$queueNumber} berhasil dicatat!");
    }

    public function receipt(Sale $sale)
    {
        $items = Sale::with('product')
            ->where('queue_number', $sale->queue_number)
            ->whereDate('sold_at', $sale->sold_at->toDateString())
            ->get();

        return view('sales.receipt', compact('sale', 'items'));
    }
}
