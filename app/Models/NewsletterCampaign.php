<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Une campagne e-mail, de sa mise en file à sa complétion.
 */
class NewsletterCampaign extends Model
{
    use HasFactory;

    public const TYPE_NEW_ARRIVALS = 'new_arrivals';
    public const TYPE_PROMOTION = 'promotion';

    public const STATUS_QUEUED = 'queued';
    public const STATUS_SENDING = 'sending';
    public const STATUS_SENT = 'sent';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'type', 'subject', 'payload', 'status', 'recipients_total',
        'sent_count', 'failed_count', 'idempotency_key', 'requested_by',
        'started_at', 'finished_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_SENT, self::STATUS_FAILED], true);
    }

    public function processedCount(): int
    {
        return $this->sent_count + $this->failed_count;
    }

    public function progressPercent(): int
    {
        if ($this->recipients_total === 0) {
            return 100;
        }

        return (int) round($this->processedCount() / $this->recipients_total * 100);
    }

    /**
     * Enregistre l'issue d'un envoi et clôt la campagne quand tout est traité.
     *
     * Les incréments passent par SQL : plusieurs jobs progressent en parallèle.
     */
    public function recordDelivery(bool $succeeded): void
    {
        $this->increment($succeeded ? 'sent_count' : 'failed_count');
        $this->refresh();

        if ($this->status === self::STATUS_QUEUED) {
            $this->forceFill(['status' => self::STATUS_SENDING, 'started_at' => $this->started_at ?? now()])->save();
        }

        if ($this->processedCount() < $this->recipients_total) {
            return;
        }

        $this->forceFill([
            // Une campagne dont aucun envoi n'a abouti est un échec, pas un succès.
            'status' => $this->sent_count > 0 ? self::STATUS_SENT : self::STATUS_FAILED,
            'finished_at' => now(),
        ])->save();
    }
}
