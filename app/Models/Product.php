<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'sku',
        'name',
        'category',
        'stock',
        'min_stock',
        'buy_price',
        'sell_price',
        'unit',
    ];

    protected $casts = [
        'stock' => 'integer',
        'min_stock' => 'integer',
        'buy_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
    ];

    /**
     * Scope untuk pencarian berdasarkan SKU atau nama produk (Modul 6).
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('sku', 'like', "%{$term}%")
              ->orWhere('name', 'like', "%{$term}%");
        });
    }

    /**
     * Scope untuk filter berdasarkan kategori (Modul 6).
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (empty($category)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope untuk filter stok kritis: stock <= min_stock (Modul 6).
     */
    public function scopeKritis(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    /**
     * Helper untuk mengecek apakah stok produk kritis.
     */
    public function isKritis(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
