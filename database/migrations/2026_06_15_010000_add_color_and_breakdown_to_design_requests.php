<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->json('size_breakdown')->nullable()->after('quantity'); // {"M":10,"L":8,...}
        });
    }

    public function down()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->dropColumn('size_breakdown');
        });
    }
};
