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
        Schema::create('pancake_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_type')->nullable(); // e.g. orders, products, customers
            $table->json('payload');
            $table->boolean('verified')->default(false); // shared-secret header matched
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pancake_webhook_logs');
    }
};
