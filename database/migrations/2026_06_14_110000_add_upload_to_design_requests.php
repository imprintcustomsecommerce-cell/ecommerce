<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->string('mode')->default('create')->after('product'); // create | upload
            $table->string('design_file')->nullable()->after('design');  // uploaded artwork filename
        });
    }

    public function down()
    {
        Schema::table('design_requests', function (Blueprint $table) {
            $table->dropColumn(['mode', 'design_file']);
        });
    }
};
