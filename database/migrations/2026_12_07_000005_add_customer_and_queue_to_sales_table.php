<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'customer_name')) {
                $table->string('customer_name', 100)->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('sales', 'queue_number')) {
                $table->string('queue_number', 20)->nullable()->after('customer_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'queue_number']);
        });
    }
};
