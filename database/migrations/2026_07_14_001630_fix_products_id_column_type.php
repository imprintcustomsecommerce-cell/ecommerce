<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * products.id was originally created as a plain `int` (legacy/manual schema) instead
 * of Laravel's default `bigint unsigned`. That mismatch already broke the order_items
 * foreign key once (errno 150 — "Foreign key constraint is incorrectly formed").
 * This migration widens products.id (and every column that references it) to
 * bigint unsigned and adds the missing FK constraints.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Drop the one FK that already exists against products.id — its referenced
        // column type is about to change, so MySQL won't allow the ALTER otherwise.
        Schema::table('product_image_pairs', function (Blueprint $table) {
            $table->dropForeign('product_image_pairs_ibfk_1');
        });

        DB::statement('ALTER TABLE products MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');

        DB::statement('ALTER TABLE product_image_pairs MODIFY product_id BIGINT UNSIGNED NOT NULL');
        Schema::table('product_image_pairs', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });

        DB::statement('ALTER TABLE reviews MODIFY product_id BIGINT UNSIGNED NOT NULL');
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });

        // order_items.product_id was already bigint unsigned (created via Laravel's
        // foreignId()) — its FK just never got attached because the earlier attempt
        // failed against the old products.id type. Types now match, so add it.
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        DB::statement('ALTER TABLE reviews MODIFY product_id INT NOT NULL');

        Schema::table('product_image_pairs', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });
        DB::statement('ALTER TABLE product_image_pairs MODIFY product_id INT NOT NULL');

        DB::statement('ALTER TABLE products MODIFY id INT NOT NULL AUTO_INCREMENT');

        Schema::table('product_image_pairs', function (Blueprint $table) {
            $table->foreign('product_id', 'product_image_pairs_ibfk_1')->references('id')->on('products')->cascadeOnDelete();
        });
    }
};
