<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\Product_status;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
             $table->enum('status', array_column(Product_status::cases(), 'value'))
                  ->default(Product_status::NEW_ARRIVAL->value); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_status');
    }
};
