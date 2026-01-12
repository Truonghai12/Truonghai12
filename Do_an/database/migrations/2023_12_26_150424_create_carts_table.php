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
        Schema::create('carts', function (Blueprint $table) {
            $table->integer('users_id');
            $table->integer('product_id');
            $table->float('price',10,2);
            $table->integer('quantity');
            $table->foreign('users_id')->references('id')->on('users');
            $table->foreign('product_id')->references('id')->on('products');
            $table->primary(['users_id', 'product_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
