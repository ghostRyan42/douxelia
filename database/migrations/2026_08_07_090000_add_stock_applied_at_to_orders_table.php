<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marque les commandes dont le stock a déjà été retiré.
 *
 * Sans ce repère, valider deux fois la même commande — ou la repasser en
 * « Validée » après un passage par « Expédiée » — retirerait le stock autant
 * de fois. La date sert de verrou et de trace.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('stock_applied_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('stock_applied_at');
        });
    }
};
