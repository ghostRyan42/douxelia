<?php

namespace Douxelia\CommerceBot\Schema;

use Douxelia\CommerceBot\Support\Words;
use InvalidArgumentException;

/**
 * Un champ que l'hôte attend pour créer un produit.
 *
 * Le bot ne connaît aucun champ à l'avance : il construit son questionnaire à
 * partir de ce que l'hôte déclare. C'est ce qui lui permet de servir une
 * boutique de prêt-à-porter comme une épicerie sans changer de code.
 */
final class FieldDefinition
{
    /**
     * @param  list<string>  $options  Valeurs autorisées, pour un champ Choice.
     * @param  list<string>  $knownValues  Valeurs déjà rencontrées dans la boutique,
     *                                     pour un champ ValueList. Elles ne restreignent
     *                                     rien : elles servent d'indice quand l'admin
     *                                     décrit son produit en une phrase.
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly FieldType $type,
        public readonly bool $required = false,
        public readonly array $options = [],
        public readonly ?string $hint = null,
        public readonly array $knownValues = [],
    ) {
        if ($key === '') {
            throw new InvalidArgumentException('La clé d\'un champ ne peut pas être vide.');
        }

        if ($type === FieldType::Choice && $options === []) {
            throw new InvalidArgumentException("Le champ « {$key} » est un choix mais ne propose aucune option.");
        }
    }

    /**
     * Interprète la réponse brute de l'admin selon le type du champ.
     *
     * @return string|float|list<string>|null  null si la réponse est inexploitable.
     */
    public function parse(string $answer): string|float|array|null
    {
        $answer = trim($answer);

        if ($answer === '') {
            return null;
        }

        return match ($this->type) {
            FieldType::Text => $answer,
            FieldType::Number => $this->parseNumber($answer),
            FieldType::ValueList => $this->parseList($answer),
            FieldType::Choice => $this->parseChoice($answer),
        };
    }

    private function parseNumber(string $answer): ?float
    {
        // L'admin tape « 25 000 » ou « 25000,50 » aussi bien que « 25000 ».
        $normalised = str_replace([' ', "\u{202f}", "\u{a0}", ','], ['', '', '', '.'], $answer);

        return is_numeric($normalised) ? (float) $normalised : null;
    }

    /**
     * @return list<string>|null
     */
    private function parseList(string $answer): ?array
    {
        $values = array_values(array_filter(
            array_map('trim', explode(',', $answer)),
            static fn (string $value): bool => $value !== '',
        ));

        return $values === [] ? null : $values;
    }

    private function parseChoice(string $answer): ?string
    {
        foreach ($this->options as $option) {
            // Comparaison insensible à la casse et aux accents : l'admin tape au
            // clavier du téléphone, pas au copier-coller.
            if ($this->normalise($option) === $this->normalise($answer)) {
                return $option;
            }
        }

        return null;
    }

    private function normalise(string $value): string
    {
        return Words::normalise($value);
    }
}
