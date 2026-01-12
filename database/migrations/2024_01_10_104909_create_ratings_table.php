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
        Schema::create('ratings', function (Blueprint $table) {
            $table->Integer('users_id');
            $table->Integer('product_id');
            $table->string('comment');
            $table->integer('rating');
            $table->timestamps();

            // Set the primary key to be a combination of users_id and product_id
            $table->primary(['users_id', 'product_id']);

            // Set foreign keys if necessary
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
