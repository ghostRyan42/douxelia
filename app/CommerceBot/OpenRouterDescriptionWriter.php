<?php

namespace App\CommerceBot;

use Douxelia\CommerceBot\Contracts\DescriptionWriter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Propose une description via le même fournisseur que le back-office.
 *
 * La suggestion est toujours affichée à l'admin avant d'être retenue : le
 * modèle ne décide de rien.
 */
class OpenRouterDescriptionWriter implements DescriptionWriter
{
    public function suggest(array $context): ?string
    {
        $name = $context['name'] ?? null;

        if (! is_string($name) || trim($name) === '') {
            return null;
        }

        if (config('services.openrouter.key') === null) {
            return null;
        }

        $prompt = $this->prompt($name, $context);

        try {
            $response = Http::withToken(config('services.openrouter.key'))
                ->timeout(20)
                ->post(config('services.openrouter.url'), [
                    'model' => config('services.openrouter.model'),
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $text = $response->json()['choices'][0]['message']['content'] ?? null;

            return is_string($text) && trim($text) !== '' ? trim($text) : null;
        } catch (\Throwable $e) {
            // Une suggestion indisponible ne doit pas interrompre la saisie.
            Log::warning('Suggestion de description indisponible : '.$e->getMessage());

            return null;
        }
    }

    private function prompt(string $name, array $context): string
    {
        $details = [];

        if (! empty($context['category'])) {
            $details[] = 'catégorie : '.$context['category'];
        }

        if (! empty($context['colors'])) {
            $details[] = 'couleurs : '.implode(', ', (array) $context['colors']);
        }

        if (! empty($context['sizes'])) {
            $details[] = 'tailles : '.implode(', ', (array) $context['sizes']);
        }

        $suffix = $details === [] ? '' : ' ('.implode(' ; ', $details).')';

        return "Rédige en français une description commerciale de deux à trois phrases "
            ."pour un article de boutique nommé « {$name} »{$suffix}. "
            .'Ton chaleureux et concret, sans emoji, sans superlatif creux, sans mentionner le prix.';
    }
}
