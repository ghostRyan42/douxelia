<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_filters', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // identifiant technique (couleur, taille, ...)
            $table->string('label');                  // libellé affiché dans la boutique
            $table->string('source');                 // d'où proviennent les valeurs
            $table->string('type')->default('options'); // options | range | toggle | rating
            $table->json('options')->nullable();      // valeurs saisies à la main (source = custom)
            $table->boolean('is_active')->default(true);
            $table->boolean('is_multiple')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_filters');
    }
};
