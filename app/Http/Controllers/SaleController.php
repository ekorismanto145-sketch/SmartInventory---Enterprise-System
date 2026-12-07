<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $todaySales = Sale::with('product')
            ->whereDate('sold_at', Carbon::today())
            ->orderByDesc('sold_at')
            ->get();

        return view('sales.index', compact('products', 'todaySales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'customer_name' => 'nullable|string|max:100',
            'qty'           => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['qty'] > $product->stock) {
            return back()->withErrors([
                'qty' => "Stok {$product->name} tidak mencukupi (tersedia: {$product->stock} {$product->unit}).",
            ])->withInput();
        }

        $sale = DB::transaction(function () use ($product, $validated) {
            $qty = (int) $validated['qty'];
            $revenue = $qty * $product->sell_price;
            $profit = $qty * ($product->sell_price - $product->buy_price);
            $queueNumber = 'A-' . str_pad((string) (Sale::whereDate('sold_at', Carbon::today())->count() + 1), 3, '0', STR_PAD_LEFT);

            $created = Sale::create([
                'product_id'    => $product->id,
                'customer_name' => $validated['customer_name'] ?: 'Umum',
                'queue_number'  => $queueNumber,
                'qty'           => $qty,
                'sell_price'    => $product->sell_price,
                'buy_price'     => $product->buy_price,
                'total_revenue' => $revenue,
                'profit'        => $profit,
                'sold_at'       => now(),
            ]);

            $product->decrement('stock', $qty);

            return $created;
        });

        return redirect()->route('sales.index')
            ->with('success', "Penjualan {$product->name} ({$validated['qty']} {$product->unit}) — Antrean {$sale->queue_number} berhasil dicatat!");
    }

    public function receipt(Sale $sale)
    {
        $sale->load('product');
        return view('sales.receipt', compact('sale'));
    }
}
