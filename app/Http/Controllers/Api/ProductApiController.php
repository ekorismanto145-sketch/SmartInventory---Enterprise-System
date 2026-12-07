<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductApiController extends Controller
{
    /**
     * GET /api/products (opsional ?view=kritis)
     */
    public function index(Request $request)
    {
        if ($request->query('view') === 'kritis') {
            $products = DB::table('view_stok_kritis')->get();
        } else {
            $products = Product::orderBy('id', 'desc')->get();
        }

        return response()->json($products);
    }

    /**
     * POST /api/products
     */
    public function store(Request $request)
    {
        $id = $request->input('id');

        $rules = [
            'sku'        => 'required|string|max:50|unique:products,sku' . ($id ? ',' . $id : ''),
            'name'       => 'required|string|max:255',
            'category'   => 'required|string|max:100',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
            'buy_price'  => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'unit'       => 'required|string|max:50',
        ];

        $validated = $request->validate($rules);

        if ($id) {
            $product = Product::findOrFail($id);
            $product->update($validated);
            $msg = 'Data barang berhasil diperbarui!';
        } else {
            $product = Product::create($validated);
            $msg = 'Barang baru berhasil ditambahkan!';
        }

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $product,
        ]);
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil dihapus!',
        ]);
    }
}
