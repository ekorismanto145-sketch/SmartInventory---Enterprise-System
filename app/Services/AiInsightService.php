<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AiInsightService
{
    public static function generate(Collection $products, Collection $kritisProducts, Collection $categorySummary, float $totalBuyValue): array
    {
        $insights = [];

        $totalRemainingStock = $products->sum('stock');
        $totalSoldOut = (int) Sale::sum('qty');
        $topSelling = Sale::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->first();

        // 0. Pantau Stok Real-Time & Sinkronisasi Penjualan
        $topText = $topSelling && $topSelling->product
            ? " Produk terlaris saat ini: {$topSelling->product->name} ({$topSelling->total_qty} {$topSelling->product->unit} terjual)."
            : '';
        $insights[] = [
            'type' => 'info',
            'title' => 'Pantauan Stok Real-Time & Sinkronisasi Penjualan',
            'message' => "Sisa stok di gudang saat ini: " . number_format($totalRemainingStock) . " unit, dengan total barang keluar (terjual): " . number_format($totalSoldOut) . " unit.{$topText}",
            'solution' => 'Setiap transaksi di menu Penjualan (Kasir) otomatis mengurangi stok gudang secara real-time dan memperbarui data permintaan untuk peramalan stok ke depan.',
        ];

        // 1. Stok Tinggal Sedikit (Kritis)
        if ($kritisProducts->isNotEmpty()) {
            $restockCost = $kritisProducts->sum(function ($p) {
                $targetStock = max($p->min_stock * 2, $p->min_stock + 5);
                $needed = max(0, $targetStock - $p->stock);
                return $needed * $p->buy_price;
            });

            $detailList = $kritisProducts->take(3)->map(fn ($p) => "{$p->name} (sisa {$p->stock} {$p->unit}, min {$p->min_stock})")->implode(', ');
            $insights[] = [
                'type' => 'warning',
                'title' => 'Stok Tinggal Sedikit (' . $kritisProducts->count() . ' Produk Kritis)',
                'message' => "Produk yang stoknya hampir habis: {$detailList}. Estimasi biaya restock ke level aman adalah Rp " . number_format($restockCost, 0, ',', '.') . ".",
                'solution' => 'Segera lakukan pemesanan ulang (PO) ke supplier untuk produk di atas sebelum stok mencapai 0 agar tidak kehilangan penjualan.',
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'title' => 'Kesehatan Stok Optimal',
                'message' => 'Seluruh produk saat ini berada di atas batas stok minimum.',
                'solution' => 'Pertahankan jadwal pengecekan stok rutin setiap minggu.',
            ];
        }

        // 2. Barang Potensi Terlaris / Margin Keuntungan Tertinggi
        $bestMarginProduct = $products->filter(fn ($p) => $p->buy_price > 0)
            ->sortByDesc(fn ($p) => (($p->sell_price - $p->buy_price) / $p->buy_price) * 100)
            ->first();

        if ($bestMarginProduct) {
            $marginPct = (($bestMarginProduct->sell_price - $bestMarginProduct->buy_price) / $bestMarginProduct->buy_price) * 100;
            $profitPerUnit = $bestMarginProduct->sell_price - $bestMarginProduct->buy_price;
            $insights[] = [
                'type' => 'info',
                'title' => 'Produk Paling Menguntungkan & Potensi Terlaris',
                'message' => "{$bestMarginProduct->name} ({$bestMarginProduct->sku}) menghasilkan margin tertinggi sebesar "
                    . number_format($marginPct, 1) . "% (laba Rp " . number_format($profitPerUnit, 0, ',', '.') . " / {$bestMarginProduct->unit}).",
                'solution' => "Pastikan {$bestMarginProduct->name} selalu tersedia di rak depan/etalase utama dan jadikan produk unggulan untuk meningkatkan total laba.",
            ];
        }

        // 3. Analisis Harga Terlalu Mahal / Stok Menumpuk (Kurang Laku)
        $slowOrExpensive = $products->filter(function ($p) {
            $markup = $p->buy_price > 0 ? (($p->sell_price - $p->buy_price) / $p->buy_price) * 100 : 0;
            return ($p->min_stock > 0 && $p->stock >= ($p->min_stock * 2)) || $markup >= 30;
        })->sortByDesc('stock')->take(3);

        if ($slowOrExpensive->isNotEmpty()) {
            $list = $slowOrExpensive->map(fn ($p) => "{$p->name} (stok {$p->stock}, jual Rp " . number_format($p->sell_price, 0, ',', '.') . ")")->implode('; ');
            $insights[] = [
                'type' => 'neutral',
                'title' => 'Deteksi Barang Kurang Laku / Harga Tinggi',
                'message' => "Produk dengan stok menumpuk atau harga jual relatif tinggi: {$list}.",
                'solution' => 'Berikan diskon ringan (5%–10%), buat paket bundling dengan produk sembako terlaris, atau evaluasi ulang harga jual agar lebih kompetitif dan cepat laku.',
            ];
        }

        // 4. Konsentrasi Modal per Kategori
        $topCategory = $categorySummary->first();
        if ($topCategory && $totalBuyValue > 0) {
            $sharePct = ($topCategory->asset_value / $totalBuyValue) * 100;
            $insights[] = [
                'type' => 'info',
                'title' => 'Konsentrasi Modal Inventaris',
                'message' => "Kategori \"{$topCategory->category}\" menyerap " . number_format($sharePct, 1)
                    . "% dari total nilai modal (Rp " . number_format($topCategory->asset_value, 0, ',', '.') . ").",
                'solution' => "Pantau perputaran kas pada kategori {$topCategory->category} dan hindari penumpukan stok berlebih di kategori ini.",
            ];
        }

        return $insights;
    }
}
