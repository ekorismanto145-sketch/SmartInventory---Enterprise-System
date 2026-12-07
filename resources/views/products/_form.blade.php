<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? ($autoSku ?? '')) }}" required readonly
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-100 dark:bg-slate-900/60 text-slate-700 dark:text-slate-300 px-3 py-2 text-sm font-mono cursor-not-allowed focus:outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Nama Barang</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
            placeholder="Contoh: Susu UHT 1L"
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Kategori</label>
        <select name="category" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="Sembako" @selected(old('category', $product->category ?? '') === 'Sembako')>Sembako</option>
            <option value="Minuman" @selected(old('category', $product->category ?? '') === 'Minuman')>Minuman</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Satuan (Unit)</label>
        <input type="text" name="unit" value="{{ old('unit', $product->unit ?? 'Pcs') }}" required
            placeholder="Pcs / Kg / Dus / Karung"
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Stok Saat Ini</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Stok Minimum</label>
        <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $product->min_stock ?? 5) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Harga Beli (Rp)</label>
        <input type="number" step="0.01" min="0" name="buy_price" value="{{ old('buy_price', $product->buy_price ?? 0) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-100 mb-1">Harga Jual (Rp)</label>
        <input type="number" step="0.01" min="0" name="sell_price" value="{{ old('sell_price', $product->sell_price ?? 0) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>
</div>
