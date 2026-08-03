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
        // Only the legacy hand-built MySQL schema needs this. A clean database —
        // MySQL or SQLite — already creates products.id as bigint unsigned with
        // its foreign keys attached, and the raw ALTER ... MODIFY below is MySQL
        // syntax that SQLite cannot parse at all.
        if (! $this->legacySchemaNeedsFixing()) {
            return;
        }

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
        // Nothing to reverse where up() was skipped.
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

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

    /**
     * True only on the original hand-built MySQL schema, which is identifiable by
     * the auto-named FK MySQL gave product_image_pairs when it was created by raw
     * SQL. Migrated databases name that constraint product_image_pairs_product_id_foreign.
     */
    private function legacySchemaNeedsFixing(): bool
    {
        $connection = Schema::getConnection();

        if ($connection->getDriverName() !== 'mysql') {
            return false;
        }

        if (! Schema::hasTable('product_image_pairs')) {
            return false;
        }

        return $connection->selectOne(
            'SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND CONSTRAINT_NAME = ?',
            ['product_image_pairs', 'product_image_pairs_ibfk_1']
        ) !== null;
    }
};
