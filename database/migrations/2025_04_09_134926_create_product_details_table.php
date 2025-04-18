<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained(); // Clé étrangère
            $table->text('about')->nullable(); // Description longue
            $table->json('sizes')->nullable(); // Tailles disponibles (S, M, L, etc.)
            $table->json('colors')->nullable(); // Couleurs disponibles (hex, nom, etc.)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_details');
    }
};
