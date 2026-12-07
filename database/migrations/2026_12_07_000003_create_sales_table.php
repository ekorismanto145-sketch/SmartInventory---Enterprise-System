<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sales')) {
            Schema::create('sales', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('product_id');
                $table->integer('qty');
                $table->decimal('sell_price', 15, 2);
                $table->decimal('buy_price', 15, 2);
                $table->decimal('total_revenue', 15, 2);
                $table->decimal('profit', 15, 2);
                $table->timestamp('sold_at')->useCurrent();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
