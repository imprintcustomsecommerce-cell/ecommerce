<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The storefront catalog.
 *
 * On the original install this table was created by hand rather than by this
 * migration, so the two drifted apart. The definition below is the one the
 * application actually reads (`product_code`, `title`, `category`, ...), so a
 * clean database builds the same shape the live one has. Installs that already
 * ran the old version keep their table — this migration is recorded as run and
 * will not fire again; the later add_* migrations are guarded for that case.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            return;
        }

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code', 50)->unique();
            $table->string('title', 200);
            $table->decimal('price', 10, 2);
            // Discounted price. When set (and lower than `price`), the product is
            // "on sale": `price` is shown struck through and `sale_price` is charged.
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('category', 100);
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            // NULL = stock not tracked for this product (always orderable).
            // A number means stock is tracked and enforced at checkout.
            $table->unsignedInteger('stock_quantity')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('is_featured', 'idx_featured');
            $table->index('category', 'idx_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
