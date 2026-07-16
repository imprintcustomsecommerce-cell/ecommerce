<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Community "riders" wall — customer/ambassador photos wearing Imprint gear.
     */
    public function up(): void
    {
        Schema::create('rider_photos', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('rider_name')->nullable();     // credited rider, when they've agreed to be named
            $table->string('social_handle')->nullable();  // e.g. @rider — shown as a credit
            $table->string('caption')->nullable();
            $table->string('jersey')->nullable();         // which jersey they're wearing
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['active', 'display_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_photos');
    }
};
