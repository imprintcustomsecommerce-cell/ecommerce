<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1)->after('size');
        });
    }

    public function down()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });
    }
};
