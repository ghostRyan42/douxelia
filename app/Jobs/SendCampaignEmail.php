<?php

namespace App\Jobs;

use App\Models\NewsletterCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail as Mailer;

/**
 * Envoi d'un e-mail de campagne à un destinataire.
 *
 * Un job par destinataire : un échec reste isolé et rejouable, là où un envoi
 * en rafale depuis une requête finit en délai dépassé et laisse la campagne à
 * moitié partie sans qu'on sache où.
 */
class SendCampaignEmail implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    /** Attentes croissantes entre deux tentatives. */
    public array $backoff = [60, 300];

    public function __construct(
        public readonly NewsletterCampaign $campaign,
        public readonly string $email,
        public readonly Mailable $mailable,
    ) {
    }

    public function handle(): void
    {
        Mailer::to($this->email)->send($this->mailable);

        $this->campaign->recordDelivery(succeeded: true);
    }

    /**
     * Après épuisement des tentatives : on comptabilise l'échec pour ce
     * destinataire, sans bloquer le reste de la campagne.
     */
    public function failed(\Throwable $exception): void
    {
        Log::warning("Campagne #{$this->campaign->id} : envoi impossible à {$this->email} — ".$exception->getMessage());

        $this->campaign->recordDelivery(succeeded: false);
    }
}
