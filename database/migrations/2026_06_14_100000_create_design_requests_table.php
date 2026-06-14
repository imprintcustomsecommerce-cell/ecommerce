<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('design_requests', function (Blueprint $table) {
            $table->id();
            $table->string('product')->default('Custom Jacket');
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->string('font')->nullable();
            $table->string('print_color')->nullable();
            $table->string('print_method')->nullable();
            $table->json('design')->nullable(); // array of text items {side,text,rotate,size,x,y}
            $table->string('status')->default('new'); // new, contacted, quoted, closed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('design_requests');
    }
};
