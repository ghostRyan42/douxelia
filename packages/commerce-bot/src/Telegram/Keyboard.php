<?php

namespace Douxelia\CommerceBot\Telegram;

/**
 * Clavier de boutons sous un message. Chaque bouton porte une donnée renvoyée
 * telle quelle par Telegram quand l'admin appuie dessus.
 */
final class Keyboard
{
    /**
     * @param  list<list<array{text: string, data: string}>>  $rows
     */
    private function __construct(public readonly array $rows)
    {
    }

    public static function make(array $rows): self
    {
        return new self($rows);
    }

    /**
     * Le clavier de validation, présent à chaque écriture dans le catalogue.
     */
    public static function confirmation(): self
    {
        return new self([[
            ['text' => '✅ Publier', 'data' => 'publish'],
            ['text' => '📝 Garder en brouillon', 'data' => 'draft'],
        ], [
            ['text' => '❌ Annuler', 'data' => 'cancel'],
        ]]);
    }

    public static function choices(array $options, string $prefix = 'choice'): self
    {
        $rows = [];

        foreach (array_values($options) as $index => $option) {
            $rows[] = [['text' => (string) $option, 'data' => $prefix.':'.$index]];
        }

        return new self($rows);
    }

    /**
     * Structure attendue par l'API Telegram.
     */
    public function toInlineMarkup(): array
    {
        return [
            'inline_keyboard' => array_map(
                static fn (array $row): array => array_map(
                    static fn (array $button): array => [
                        'text' => $button['text'],
                        'callback_data' => $button['data'],
                    ],
                    $row,
                ),
                $this->rows,
            ),
        ];
    }
}
