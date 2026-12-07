<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $todayDate = Carbon::today()->toDateString();
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', $todayDate);

        // Pastikan tanggal tidak melebihi hari ini
        if ($startDate > $todayDate) {
            $startDate = $todayDate;
        }
        if ($endDate > $todayDate) {
            $endDate = $todayDate;
        }
        if ($startDate > $endDate) {
            $startDate = $endDate;
        }

        $salesInPeriod = Sale::whereBetween('sold_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay(),
        ]);

        $salesSummary = [
            'transactions' => (clone $salesInPeriod)->count(),
            'qty_sold'     => (int) (clone $salesInPeriod)->sum('qty'),
            'revenue'      => (float) (clone $salesInPeriod)->sum('total_revenue'),
            'profit'       => (float) (clone $salesInPeriod)->sum('profit'),
        ];

        $products = Product::orderBy('category')->orderBy('name')->get();
        $kritisProducts = Product::kritis()->orderBy('stock', 'asc')->get();

        $totalProducts = $products->count();
        $totalStock = $products->sum('stock');
        $totalBuyValue = $products->sum(fn ($p) => $p->stock * $p->buy_price);
        $totalSellValue = $products->sum(fn ($p) => $p->stock * $p->sell_price);
        $potentialProfit = $totalSellValue - $totalBuyValue;

        $categorySummary = Product::select(
            'category',
            DB::raw('COUNT(*) as product_count'),
            DB::raw('SUM(stock) as total_stock'),
            DB::raw('SUM(stock * buy_price) as asset_value')
        )
            ->groupBy('category')
            ->orderByDesc('asset_value')
            ->get();

        $aiInsights = $this->generateAiInsights($products, $kritisProducts, $categorySummary, $totalBuyValue);

        return view('reports.index', compact(
            'products',
            'kritisProducts',
            'totalProducts',
            'totalStock',
            'totalBuyValue',
            'totalSellValue',
            'potentialProfit',
            'categorySummary',
            'aiInsights',
            'startDate',
            'endDate',
            'todayDate',
            'salesSummary'
        ));
    }

    public function aiInsight()
    {
        $products = Product::all();
        $kritisProducts = Product::kritis()->orderBy('stock', 'asc')->get();
        $totalBuyValue = $products->sum(fn ($p) => $p->stock * $p->buy_price);

        $categorySummary = Product::select(
            'category',
            DB::raw('COUNT(*) as product_count'),
            DB::raw('SUM(stock) as total_stock'),
            DB::raw('SUM(stock * buy_price) as asset_value')
        )
            ->groupBy('category')
            ->orderByDesc('asset_value')
            ->get();

        $aiInsights = \App\Services\AiInsightService::generate($products, $kritisProducts, $categorySummary, (float) $totalBuyValue);

        return view('reports.ai-insight', compact('aiInsights'));
    }

    /**
     * Menghasilkan analisis & rekomendasi berbasis data inventaris (AI Insight).
     */
    private function generateAiInsights($products, $kritisProducts, $categorySummary, float $totalBuyValue): array
    {
        $insights = [];

        // 1. Analisis Prioritas Restock & Estimasi Biaya
        if ($kritisProducts->isNotEmpty()) {
            $restockCost = $kritisProducts->sum(function ($p) {
                $targetStock = max($p->min_stock * 2, $p->min_stock + 5);
                $needed = max(0, $targetStock - $p->stock);
                return $needed * $p->buy_price;
            });

            $topUrgent = $kritisProducts->take(3)->pluck('name')->implode(', ');
            $insights[] = [
                'type' => 'warning',
                'title' => 'Prioritas Restock Segera (' . $kritisProducts->count() . ' Produk Kritis)',
                'message' => "Produk berikut berada di bawah/sama dengan batas stok minimum: {$topUrgent}. "
                    . "Estimasi anggaran restock ke level aman (2x stok minimum) adalah Rp " . number_format($restockCost, 0, ',', '.') . ".",
            ];
        } else {
            $insights[] = [
                'type' => 'success',
                'title' => 'Kesehatan Stok Optimal',
                'message' => 'Seluruh produk saat ini berada di atas batas stok minimum. Tidak ada kebutuhan restock mendesak.',
            ];
        }

        // 2. Analisis Produk dengan Margin Tertinggi
        $bestMarginProduct = $products->filter(fn ($p) => $p->buy_price > 0)
            ->sortByDesc(fn ($p) => (($p->sell_price - $p->buy_price) / $p->buy_price) * 100)
            ->first();

        if ($bestMarginProduct) {
            $marginPct = (($bestMarginProduct->sell_price - $bestMarginProduct->buy_price) / $bestMarginProduct->buy_price) * 100;
            $insights[] = [
                'type' => 'info',
                'title' => 'Produk Margin Tertinggi',
                'message' => "{$bestMarginProduct->name} ({$bestMarginProduct->sku}) memiliki margin keuntungan tertinggi sebesar "
                    . number_format($marginPct, 1) . "% (laba Rp "
                    . number_format($bestMarginProduct->sell_price - $bestMarginProduct->buy_price, 0, ',', '.') . " per {$bestMarginProduct->unit}). "
                    . "Pertimbangkan untuk memprioritaskan ketersediaan dan promosi produk ini.",
            ];
        }

        // 3. Analisis Konsentrasi Aset per Kategori
        $topCategory = $categorySummary->first();
        if ($topCategory && $totalBuyValue > 0) {
            $sharePct = ($topCategory->asset_value / $totalBuyValue) * 100;
            $insights[] = [
                'type' => 'info',
                'title' => 'Konsentrasi Modal Inventaris',
                'message' => "Kategori \"{$topCategory->category}\" menyerap " . number_format($sharePct, 1)
                    . "% dari total nilai modal inventaris (Rp " . number_format($topCategory->asset_value, 0, ',', '.')
                    . " across {$topCategory->product_count} SKU). Pastikan perputaran stok pada kategori ini tetap lancar.",
            ];
        }

        // 4. Deteksi Potensi Overstock (stok >= 4x min_stock)
        $overstock = $products->filter(fn ($p) => $p->min_stock > 0 && $p->stock >= ($p->min_stock * 4));
        if ($overstock->isNotEmpty()) {
            $names = $overstock->take(3)->pluck('name')->implode(', ');
            $insights[] = [
                'type' => 'neutral',
                'title' => 'Deteksi Stok Berlebih (Overstock)',
                'message' => "Terdapat {$overstock->count()} produk dengan stok >= 4x batas minimum ({$names}). "
                    . "Pertimbangkan strategi bundling atau diskon ringan untuk mempercepat perputaran kas.",
            ];
        }

        return $insights;
    }
}
