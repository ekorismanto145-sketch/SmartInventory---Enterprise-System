<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'product_id',
        'customer_name',
        'queue_number',
        'qty',
        'sell_price',
        'buy_price',
        'total_revenue',
        'profit',
        'sold_at',
    ];

    protected $casts = [
        'qty' => 'integer',
        'sell_price' => 'decimal:2',
        'buy_price' => 'decimal:2',
        'total_revenue' => 'decimal:2',
        'profit' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
