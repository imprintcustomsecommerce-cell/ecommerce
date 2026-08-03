<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // A clean database already gets this column from create_products_table.
        if (Schema::hasColumn('products', 'sale_price')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            // Discounted price. When set (and lower than `price`), the product is
            // "on sale": `price` is shown struck through and `sale_price` is charged.
            $table->decimal('sale_price', 10, 2)->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('sale_price');
        });
    }
};
