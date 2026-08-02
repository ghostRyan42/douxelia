<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->string('company_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            // Laravel n'échappe pas les valeurs par défaut : une apostrophe doit
            // être doublée dans une expression brute (syntaxe SQL standard,
            // acceptée aussi bien par MySQL que par SQLite).
            $table->string('country')->default(DB::raw("'Côte d''Ivoire'"));
            $table->string('city')->default("Abidjan");
            $table->text('order_notes')->nullable();

            $table->timestamps();

            // Clé étrangère vers la table users
            $table->foreign('user_id')->references('id')->on('users');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('last_name')->after('name')->nullable();
        });

        Schema::table('configs', function (Blueprint $table) {
            $table->string('numero')->change();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};

