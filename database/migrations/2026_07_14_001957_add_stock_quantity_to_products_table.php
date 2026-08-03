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
        if (Schema::hasColumn('products', 'stock_quantity')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            // NULL = stock not tracked for this product (always orderable, matches
            // current behavior for every pre-existing product). A number means
            // stock is tracked and enforced at checkout.
            $table->unsignedInteger('stock_quantity')->nullable()->after('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stock_quantity');
        });
    }
};
