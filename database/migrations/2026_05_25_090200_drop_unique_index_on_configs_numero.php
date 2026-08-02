<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * `configs.numero` porte la *valeur* d'un réglage (numéro de disposition),
 * pas son identifiant : c'est `label` qui identifie le réglage. La contrainte
 * d'unicité empêchait donc deux réglages d'avoir la même valeur, et faisait
 * échouer l'écran « Configurations » du back-office.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropUnique('configs_numero_unique');
        });
    }

    public function down(): void
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->unique('numero');
        });
    }
};
