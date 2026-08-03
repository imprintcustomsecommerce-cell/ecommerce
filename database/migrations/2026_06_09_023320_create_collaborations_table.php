<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Limited brand collaboration drops, managed from the admin panel and rendered
 * on the collaborations page.
 *
 * Another table that only existed as hand-written SQL on the original install.
 * Guarded by hasTable so existing installs are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('collaborations')) {
            return;
        }

        Schema::create('collaborations', function (Blueprint $table) {
            $table->id();
            $table->string('product_code', 50)->unique();
            $table->string('title', 200);
            $table->string('brand', 100);
            $table->decimal('price', 10, 2);
            $table->string('image_url', 500);
            $table->text('description')->nullable();
            $table->boolean('is_limited')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->index('brand', 'idx_brand');
            $table->index('is_limited', 'idx_is_limited');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collaborations');
    }
};
