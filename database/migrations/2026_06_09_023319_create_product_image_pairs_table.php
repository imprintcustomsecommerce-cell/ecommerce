<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The default/hover image pair shown for a product card.
 *
 * This table only ever existed as hand-written SQL on the original install, so
 * a clean database had no way to build it — `db:seed` and every catalog page
 * died on "no such table". Guarded by hasTable so installs that already have
 * it are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_image_pairs')) {
            return;
        }

        Schema::create('product_image_pairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            // Default/front image shown initially.
            $table->string('image_url_default', 500);
            // Hover/back image shown on mouseover.
            $table->string('image_url_hover', 500);
            $table->string('alt_text', 200)->nullable();
            $table->integer('display_order')->default(0);

            $table->index('display_order', 'idx_display_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_image_pairs');
    }
};
