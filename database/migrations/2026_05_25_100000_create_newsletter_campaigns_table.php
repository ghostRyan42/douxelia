<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Trace des campagnes envoyées.
 *
 * L'envoi étant progressif — étalé sur plusieurs minutes par la file
 * d'attente — il faut un endroit pour savoir où en est une campagne, et pour
 * refuser d'envoyer deux fois la même.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('newsletter_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('type');                       // new_arrivals | promotion
            $table->string('subject');
            $table->json('payload')->nullable();          // identifiant de promotion, etc.
            $table->string('status')->default('queued');  // queued | sending | sent | failed
            $table->unsignedInteger('recipients_total')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->string('idempotency_key')->unique();
            $table->string('requested_by')->nullable();   // qui a déclenché l'envoi
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_campaigns');
    }
};
