<?php

namespace Database\Factories;

use App\Models\NewsletterCampaign;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<NewsletterCampaign> */
class NewsletterCampaignFactory extends Factory
{
    protected $model = NewsletterCampaign::class;

    public function definition(): array
    {
        return [
            'type' => NewsletterCampaign::TYPE_NEW_ARRIVALS,
            'subject' => 'Nos nouveautés',
            'payload' => null,
            'status' => NewsletterCampaign::STATUS_QUEUED,
            'recipients_total' => 10,
            'sent_count' => 0,
            'failed_count' => 0,
            'idempotency_key' => (string) Str::uuid(),
            'requested_by' => 'Awa',
        ];
    }
}
