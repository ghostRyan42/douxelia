<?php

use App\Enums\PaymentMethod;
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
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('size')->after('price')->nullable();
            $table->string('color')->after('size')->nullable();
        });
        
        Schema::table('carts', function (Blueprint $table) {
            $table->string('size')->after('quantity')->nullable();
            $table->string('color')->after('size')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', array_map(fn($case) => $case->value, PaymentMethod::cases()))->after('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            //
        });
    }
};
