<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Les contrôleurs (NewsletterController, PromotionController, ProductController)
 * et la vue __include/footer.blade.php lisent et écrivent `isNewsLetter` et
 * `newsletter_token` sur les utilisateurs, mais aucune migration ne les créait :
 * l'inscription d'un client connecté à la newsletter et les campagnes e-mail
 * échouaient donc systématiquement.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'isNewsLetter')) {
                $table->boolean('isNewsLetter')->default(true);
            }

            if (! Schema::hasColumn('users', 'newsletter_token')) {
                $table->string('newsletter_token')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['isNewsLetter', 'newsletter_token']);
        });
    }
};
