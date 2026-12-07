<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        if (Sale::count() > 0) {
            return;
        }

        $products = Product::all();
        if ($products->isEmpty()) {
            return;
        }

        $now = Carbon::now();

        // Data penjualan hari ini, minggu ini, bulan ini, dan tahun ini
        $offsets = [
            0, 0, 0, // hari ini
            1, 2, 3, 5, 6, // minggu ini
            10, 15, 20, 25, // bulan ini
            40, 70, 100, 150, 200, // tahun ini
        ];

        foreach ($offsets as $daysAgo) {
            $product = $products->random();
            $qty = rand(2, 10);
            $revenue = $qty * $product->sell_price;
            $profit = $qty * ($product->sell_price - $product->buy_price);

            Sale::create([
                'product_id'    => $product->id,
                'qty'           => $qty,
                'sell_price'    => $product->sell_price,
                'buy_price'     => $product->buy_price,
                'total_revenue' => $revenue,
                'profit'        => $profit,
                'sold_at'       => $now->copy()->subDays($daysAgo)->setTime(rand(8, 20), rand(0, 59)),
            ]);
        }
    }
}
