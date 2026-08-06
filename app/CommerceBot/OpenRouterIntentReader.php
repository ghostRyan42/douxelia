<?php

namespace App\CommerceBot;

use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Intent\Intent;
use Douxelia\CommerceBot\Intent\IntentKind;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Rattrape les phrases que les règles n'ont pas comprises.
 *
 * Second lecteur, jamais premier : il n'est consulté que si
 * `commerce-bot.intent.model_fallback` est activé — désactivé par défaut. On
 * ne paie donc que les formulations tordues, et le bot continue de
 * fonctionner à l'identique si le fournisseur est injoignable.
 *
 * Ce que le modèle renvoie n'est jamais cru sur parole : chaque valeur repasse
 * par le champ correspondant du schéma, et ce qui n'y entre pas est jeté. Le
 * modèle interprète une phrase, il ne décide de rien — la création reste
 * suspendue au bouton de l'admin.
 */
class OpenRouterIntentReader implements IntentReader
{
    public function read(string $message, CatalogSchema $schema): ?Intent
    {
        if (config('services.openrouter.key') === null) {
            return null;
        }

        $payload = $this->ask($message, $schema);

        if ($payload === null) {
            return null;
        }

        $kind = IntentKind::tryFrom((string) ($payload['intent'] ?? ''));

        if ($kind === null) {
            return null;
        }

        return new Intent(
            kind: $kind,
            values: $kind === IntentKind::CreateProduct ? $this->cleanValues($payload['values'] ?? [], $schema) : [],
            query: $this->cleanQuery($payload['query'] ?? null),
            days: $this->cleanDays($payload['days'] ?? null),
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private function ask(string $message, CatalogSchema $schema): ?array
    {
        try {
            $response = Http::withToken(config('services.openrouter.key'))
                ->timeout(12)
                ->post(config('services.openrouter.url'), [
                    'model' => config('services.openrouter.model'),
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => $this->instructions($schema)],
                        ['role' => 'user', 'content' => $message],
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $content = $response->json()['choices'][0]['message']['content'] ?? null;

            if (! is_string($content)) {
                return null;
            }

            $decoded = json_decode($this->stripFences($content), true);

            return is_array($decoded) ? $decoded : null;
        } catch (\Throwable $e) {
            // Un fournisseur indisponible ne doit rien casser : le bot répond
            // alors comme si la phrase n'avait pas été comprise.
            Log::warning('Lecture d\'intention indisponible : '.$e->getMessage());

            return null;
        }
    }

    private function instructions(CatalogSchema $schema): string
    {
        $fields = [];

        foreach ($schema->fields as $field) {
            $fields[] = [
                'key' => $field->key,
                'label' => $field->label,
                'type' => $field->type->value,
                'required' => $field->required,
            ] + ($field->options !== [] ? ['options' => $field->options] : [])
              + ($field->knownValues !== [] ? ['exemples' => $field->knownValues] : []);
        }

        $kinds = implode(', ', array_column(IntentKind::cases(), 'value'));

        return "Tu analyses le message d'un commerçant à son assistant de boutique. "
            ."Réponds uniquement par un objet JSON, sans commentaire.\n\n"
            ."Clés attendues :\n"
            ."- intent : un de [{$kinds}], ou null si le message ne correspond à aucun.\n"
            ."- values : pour create_product uniquement, les champs explicitement énoncés.\n"
            ."- query : pour search, les mots à rechercher.\n"
            ."- days : pour show_metrics, la fenêtre en jours si elle est précisée.\n\n"
            ."Champs du catalogue :\n".json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n\n"
            .'N\'invente aucune valeur : un champ absent du message est absent de la réponse. '
            .'Les listes sont des tableaux de chaînes, les nombres sont des nombres sans unité.';
    }

    /**
     * Les modèles enveloppent volontiers leur JSON dans un bloc de code.
     */
    private function stripFences(string $content): string
    {
        $content = trim($content);

        if (str_starts_with($content, '```')) {
            $content = preg_replace('/^```[a-z]*\s*|\s*```$/i', '', $content) ?? $content;
        }

        return trim($content);
    }

    /**
     * Le schéma a le dernier mot : une valeur qu'il refuse est écartée.
     *
     * @return array<string, mixed>
     */
    private function cleanValues(mixed $values, CatalogSchema $schema): array
    {
        if (! is_array($values)) {
            return [];
        }

        $clean = [];

        foreach ($values as $key => $value) {
            $field = is_string($key) ? $schema->field($key) : null;

            if ($field === null || $value === null || $value === [] || $value === '') {
                continue;
            }

            $parsed = $field->parse($this->stringify($field, $value));

            if ($parsed !== null) {
                $clean[$field->key] = $parsed;
            }
        }

        return $clean;
    }

    private function stringify(FieldDefinition $field, mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(static fn ($item): string => trim((string) $item), $value));
        }

        if ($field->type === FieldType::Number && is_float($value)) {
            // Éviter la notation scientifique sur les grands montants.
            return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
        }

        return trim((string) $value);
    }

    private function cleanQuery(mixed $query): ?string
    {
        if (! is_string($query)) {
            return null;
        }

        $query = trim($query);

        return $query === '' ? null : mb_substr($query, 0, 120);
    }

    private function cleanDays(mixed $days): ?int
    {
        if (! is_numeric($days)) {
            return null;
        }

        // Une fenêtre absurde vient toujours d'une hallucination.
        return max(1, min(730, (int) $days));
    }
}
