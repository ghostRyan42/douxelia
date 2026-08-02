<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // `change()` réécrit la colonne : sans rappeler la valeur par défaut,
            // celle-ci est perdue (aussi bien sur MySQL que sur SQLite) et toute
            // insertion sans `status` explicite échoue.
            $table->enum('status', array_map(fn ($case) => $case->value, App\Enums\OrderStatus::cases()))
                ->default(App\Enums\OrderStatus::PENDING->value)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
