<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\AiInsightService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan filter, pencarian, pagination, dan statistik (Modul 5 & 6).
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $category = $request->query('category');
        $kritisOnly = $request->boolean('kritis');

        $query = Product::query()
            ->search($search)
            ->category($category);

        if ($kritisOnly) {
            $query->kritis()->orderBy('stock', 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();

        // Daftar kategori unik untuk dropdown filter
        $categories = Product::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Statistik ringkasan & data dari view_stok_kritis
        $totalProducts = Product::count();
        $totalKritis = DB::table('view_stok_kritis')->count();
        $totalAssetValue = Product::selectRaw('SUM(stock * buy_price) as total')->value('total') ?? 0;

        // Data untuk grafik stok per kategori (Chart.js)
        $chartData = Product::select('category', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        // AI Insight untuk Dashboard
        $allProducts = Product::all();
        $kritisProducts = Product::kritis()->orderBy('stock', 'asc')->get();
        $categorySummary = Product::select(
            'category',
            DB::raw('COUNT(*) as product_count'),
            DB::raw('SUM(stock) as total_stock'),
            DB::raw('SUM(stock * buy_price) as asset_value')
        )->groupBy('category')->orderByDesc('asset_value')->get();

        $isStokTab = $request->query('tab') === 'stok';
        $aiInsights = [];
        $soldToday = 0;
        $revenueToday = 0.0;
        $profitCharts = ['harian' => ['labels' => collect(), 'values' => collect()], 'mingguan' => ['labels' => collect(), 'values' => collect()], 'bulanan' => ['labels' => collect(), 'values' => collect()], 'tahunan' => ['labels' => collect(), 'values' => collect()]];
        $lossCharts = $profitCharts;

        if (! $isStokTab) {
        $aiInsights = AiInsightService::generate($allProducts, $kritisProducts, $categorySummary, (float) $totalAssetValue);

        // Statistik Penjualan Hari Ini & Grafik Keuntungan (Harian, Mingguan, Bulanan, Tahunan)
        $today = Carbon::today();
        $soldToday = (int) Sale::whereDate('sold_at', $today)->sum('qty');
        $revenueToday = (float) Sale::whereDate('sold_at', $today)->sum('total_revenue');

        $isPgsql = DB::getDriverName() === 'pgsql';
        $hourExpr = $isPgsql ? 'EXTRACT(HOUR FROM sold_at)' : 'HOUR(sold_at)';
        $monthExpr = $isPgsql ? 'EXTRACT(MONTH FROM sold_at)' : 'MONTH(sold_at)';
        $yearExpr = $isPgsql ? 'EXTRACT(YEAR FROM sold_at)' : 'YEAR(sold_at)';

        $profitCharts = [
            'harian' => [
                'labels' => Sale::whereDate('sold_at', $today)
                    ->selectRaw("{$hourExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->get()
                    ->map(fn ($r) => str_pad((string) (int) $r->label, 2, '0', STR_PAD_LEFT) . ':00'),
                'values' => Sale::whereDate('sold_at', $today)
                    ->selectRaw("{$hourExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'mingguan' => [
                'labels' => Sale::where('sold_at', '>=', Carbon::now()->subDays(6)->startOfDay())
                    ->selectRaw('DATE(sold_at) as label, SUM(profit) as total')
                    ->groupBy('label')->orderBy('label')->get()
                    ->map(fn ($r) => Carbon::parse($r->label)->format('d M')),
                'values' => Sale::where('sold_at', '>=', Carbon::now()->subDays(6)->startOfDay())
                    ->selectRaw('DATE(sold_at) as label, SUM(profit) as total')
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'bulanan' => [
                'labels' => Sale::where('sold_at', '>=', Carbon::now()->startOfYear())
                    ->selectRaw("{$monthExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->get()
                    ->map(fn ($r) => Carbon::create()->month((int) $r->label)->format('M')),
                'values' => Sale::where('sold_at', '>=', Carbon::now()->startOfYear())
                    ->selectRaw("{$monthExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'tahunan' => [
                'labels' => Sale::selectRaw("{$yearExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->pluck('label')->map(fn ($y) => (string) (int) $y),
                'values' => Sale::selectRaw("{$yearExpr} as label, SUM(profit) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
        ];

        $lossCharts = [
            'harian' => [
                'labels' => $profitCharts['harian']['labels'],
                'values' => Sale::whereDate('sold_at', $today)
                    ->selectRaw("{$hourExpr} as label, SUM(CASE WHEN profit < 0 THEN ABS(profit) ELSE 0 END) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'mingguan' => [
                'labels' => $profitCharts['mingguan']['labels'],
                'values' => Sale::where('sold_at', '>=', Carbon::now()->subDays(6)->startOfDay())
                    ->selectRaw('DATE(sold_at) as label, SUM(CASE WHEN profit < 0 THEN ABS(profit) ELSE 0 END) as total')
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'bulanan' => [
                'labels' => $profitCharts['bulanan']['labels'],
                'values' => Sale::where('sold_at', '>=', Carbon::now()->startOfYear())
                    ->selectRaw("{$monthExpr} as label, SUM(CASE WHEN profit < 0 THEN ABS(profit) ELSE 0 END) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
            'tahunan' => [
                'labels' => $profitCharts['tahunan']['labels'],
                'values' => Sale::selectRaw("{$yearExpr} as label, SUM(CASE WHEN profit < 0 THEN ABS(profit) ELSE 0 END) as total")
                    ->groupBy('label')->orderBy('label')->pluck('total'),
            ],
        ];
        }

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'category',
            'kritisOnly',
            'totalProducts',
            'totalKritis',
            'totalAssetValue',
            'chartData',
            'aiInsights',
            'soldToday',
            'revenueToday',
            'profitCharts',
            'lossCharts'
        ));
    }

    /**
     * Endpoint real-time untuk statistik penjualan hari ini.
     */
    public function dashboardStats()
    {
        $today = Carbon::today();
        return response()->json([
            'sold_today'    => (int) Sale::whereDate('sold_at', $today)->sum('qty'),
            'revenue_today' => (float) Sale::whereDate('sold_at', $today)->sum('total_revenue'),
        ]);
    }

    /**
     * Menampilkan form tambah produk baru (Modul 5).
     */
    public function create()
    {
        $nextNumber = (Product::max('id') ?? 0) + 1;
        do {
            $autoSku = 'BRG-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Product::where('sku', $autoSku)->exists());

        return view('products.create', compact('autoSku'));
    }

    /**
     * Menyimpan produk baru ke database dengan validasi (Modul 5).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'        => 'required|string|max:50|unique:products,sku',
            'name'       => 'required|string|max:255',
            'category'   => 'required|string|max:100',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
            'buy_price'  => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'unit'       => 'required|string|max:50',
        ]);

        Product::create($validated);

        return redirect()->route('products.index', ['tab' => 'stok'])
            ->with('success', 'Barang baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit produk (Modul 5).
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk di database (Modul 5).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku'        => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name'       => 'required|string|max:255',
            'category'   => 'required|string|max:100',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
            'buy_price'  => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'unit'       => 'required|string|max:50',
        ]);

        $product->update($validated);

        return redirect()->route('products.index', ['tab' => 'stok'])
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Menghapus produk dari database (Modul 5).
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index', ['tab' => 'stok'])
            ->with('success', 'Barang berhasil dihapus!');
    }
}
