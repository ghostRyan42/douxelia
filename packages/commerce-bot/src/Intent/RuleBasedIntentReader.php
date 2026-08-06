<?php

namespace Douxelia\CommerceBot\Intent;

use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Douxelia\CommerceBot\Support\Token;
use Douxelia\CommerceBot\Support\Words;

/**
 * Comprend les formulations courantes sans rien demander à personne.
 *
 * Gratuit, hors-ligne, déterministe : la même phrase donne toujours le même
 * résultat, et un test peut en faire le tour. C'est le lecteur par défaut ;
 * un modèle de langage ne sert qu'à rattraper ce qu'il ne comprend pas.
 *
 * Le vocabulaire des champs n'est pas écrit ici : il est déduit du schéma
 * déclaré par l'hôte. Une boutique qui expose « Contenance » comprend
 * « contenance 50 cl » sans que le module ait à connaître les épiceries.
 */
final class RuleBasedIntentReader implements IntentReader
{
    private const CAMPAIGN = ['campagne', 'newsletter', 'abonne', 'annonce', 'annoncer', 'diffuse', 'diffuser'];

    private const SUGGESTIONS = ['suggestion', 'suggere', 'suggerer', 'conseil', 'conseille', 'propose', 'proposition', 'idee', 'recommande', 'recommandation'];

    private const METRICS = ['chiffre', 'vente', 'vendu', 'bilan', 'activite', 'resultat', 'revenu', 'statistique', 'stat', 'performance'];

    private const CREATE = ['ajoute', 'ajouter', 'ajout', 'cree', 'creer', 'creation', 'enregistre', 'enregistrer', 'rentre', 'rentrer', 'nouveau', 'nouvelle', 'publie', 'publier', 'poste', 'poster'];

    private const SEARCH = ['cherche', 'chercher', 'recherche', 'rechercher', 'trouve', 'trouver', 'retrouve', 'retrouver'];

    /** Mots qui n'apportent rien au nom d'un produit ni à une recherche. */
    private const FILLERS = ['un', 'une', 'le', 'la', 'les', 'des', 'du', 'de', 'l', 'ce', 'cet', 'cette', 'mon', 'ma', 'mes', 'moi', 'nouveau', 'nouvelle', 'produit', 'article', 'stp', 'svp', 'please'];

    /** Sépare deux valeurs d'une même liste. */
    private const CONNECTORS = ['et', 'ou', 'puis', 'ainsi', 'que', 'en', 'de', 'du', 'des', 'a', ':', '-', '='];

    /** Introduit un montant sans le nommer : « à 25 000 ». */
    private const AMOUNT_PREPOSITIONS = ['a', 'au', 'pour', 'vaut', 'coute', 'facture'];

    /** Champs nombre auxquels un montant nu peut être attribué. */
    private const PRICE_WORDS = ['prix', 'tarif', 'montant', 'cout', 'price', 'amount'];

    /** Durée d'une période, en jours. */
    private const PERIODS = [
        'aujourdhui' => 1,
        'jour' => 1,
        'jours' => 1,
        'semaine' => 7,
        'semaines' => 7,
        'mois' => 30,
        'mensuel' => 30,
        'trimestre' => 90,
        'annee' => 365,
        'an' => 365,
        'ans' => 365,
        'annuel' => 365,
    ];

    public function read(string $message, CatalogSchema $schema): ?Intent
    {
        $tokens = Words::tokenise($message);

        if ($tokens === []) {
            return null;
        }

        // L'ordre compte : « crée une campagne » parle de campagne, pas de
        // produit, alors que les deux phrases portent un verbe de création.
        if ($this->matches($tokens, self::CAMPAIGN)) {
            return new Intent(IntentKind::Campaign);
        }

        if ($this->matches($tokens, self::SUGGESTIONS)) {
            return new Intent(IntentKind::Suggestions);
        }

        if ($this->matches($tokens, self::METRICS)) {
            return new Intent(IntentKind::ShowMetrics, days: $this->days($tokens));
        }

        $verb = $this->indexOf($tokens, self::CREATE);

        if ($verb !== null) {
            return $this->createProduct($tokens, $verb, $schema);
        }

        $verb = $this->indexOf($tokens, self::SEARCH);

        if ($verb !== null) {
            return new Intent(IntentKind::Search, query: $this->rest($tokens, $verb));
        }

        if ($this->isHelp($tokens)) {
            return new Intent(IntentKind::Help);
        }

        return null;
    }

    // -----------------------------------------------------------------------
    // Reconnaissance de l'intention
    // -----------------------------------------------------------------------

    /**
     * @param  list<Token>  $tokens
     * @param  list<string>  $lexicon
     */
    private function matches(array $tokens, array $lexicon): bool
    {
        return $this->indexOf($tokens, $lexicon) !== null;
    }

    /**
     * @param  list<Token>  $tokens
     * @param  list<string>  $lexicon
     */
    private function indexOf(array $tokens, array $lexicon): ?int
    {
        foreach ($tokens as $index => $token) {
            if (in_array($token->singular(), $lexicon, true) || in_array($token->norm, $lexicon, true)) {
                return $index;
            }
        }

        return null;
    }

    /**
     * @param  list<Token>  $tokens
     */
    private function isHelp(array $tokens): bool
    {
        $words = array_map(static fn (Token $t): string => $t->singular(), $tokens);

        if (array_intersect($words, ['aide', 'help', 'commande']) !== []) {
            return true;
        }

        // « que sais-tu faire ? », « tu peux faire quoi ? »
        return in_array('faire', $words, true)
            && array_intersect($words, ['sai', 'sais', 'peux', 'peut']) !== [];
    }

    /**
     * Fenêtre demandée, en jours. null laisse le bot appliquer son défaut.
     *
     * @param  list<Token>  $tokens
     */
    private function days(array $tokens): ?int
    {
        $count = count($tokens);

        foreach ($tokens as $index => $token) {
            $unit = $this->period($token);

            if ($unit === null) {
                continue;
            }

            // « les 7 derniers jours » : le nombre n'est pas toujours collé.
            for ($back = 1; $back <= 2; $back++) {
                $previous = $tokens[$index - $back] ?? null;

                if ($previous !== null && $previous->isNumeric()) {
                    return max(1, (int) $previous->norm * $unit);
                }
            }

            return $unit;
        }

        // « /chiffres sur 15 » ou « les chiffres des 15 »
        for ($index = 0; $index < $count; $index++) {
            if ($tokens[$index]->isNumeric()) {
                return max(1, (int) $tokens[$index]->norm);
            }
        }

        return null;
    }

    private function period(Token $token): ?int
    {
        $word = preg_replace('/-(ci|la)$/', '', $token->norm) ?? $token->norm;
        $word = str_replace("'", '', $word);

        return self::PERIODS[$word] ?? null;
    }

    /**
     * Ce qui reste d'une phrase après le verbe : la recherche proprement dite.
     *
     * @param  list<Token>  $tokens
     */
    private function rest(array $tokens, int $verb): ?string
    {
        $words = [];

        foreach (array_slice($tokens, $verb + 1) as $token) {
            if ($words === [] && in_array($token->singular(), self::FILLERS, true)) {
                continue;
            }

            $words[] = $token->raw;

            if ($token->breaksAfter) {
                break;
            }
        }

        return $words === [] ? null : implode(' ', $words);
    }

    // -----------------------------------------------------------------------
    // Extraction des champs déclarés par l'hôte
    // -----------------------------------------------------------------------

    /**
     * @param  list<Token>  $tokens
     */
    private function createProduct(array $tokens, int $verb, CatalogSchema $schema): Intent
    {
        $values = [];

        // Indices déjà attribués à un champ : le nom du produit ne les
        // traverse pas. Les catégories font exception — « ajoute une robe
        // rouge » nomme le produit *et* désigne sa catégorie.
        $taken = [];
        $markers = $this->markerIndexes($tokens, $schema);

        foreach ($schema->fields as $field) {
            $found = match ($field->type) {
                FieldType::Choice => $this->readChoice($tokens, $field),
                FieldType::Number => $this->readNumber($tokens, $field, $schema, $markers, $taken),
                FieldType::ValueList => $this->readList($tokens, $field, $markers, $taken),
                FieldType::Text => null,
            };

            if ($found === null) {
                continue;
            }

            [$value, $indexes] = $found;
            $values[$field->key] = $value;

            if ($field->type !== FieldType::Choice) {
                $taken = [...$taken, ...$indexes];
            }
        }

        $name = $this->readName($tokens, $verb, $schema, $markers, $taken);

        if ($name !== null) {
            $values = [$name[0] => $name[1]] + $values;
        }

        return new Intent(IntentKind::CreateProduct, $values);
    }

    /**
     * Où chaque champ est nommé dans la phrase : « prix », « couleurs »…
     *
     * @param  list<Token>  $tokens
     * @return array<int, string>  index du jeton => clé du champ désigné
     */
    private function markerIndexes(array $tokens, CatalogSchema $schema): array
    {
        $indexes = [];

        foreach ($schema->fields as $field) {
            $markers = $this->markersOf($field);

            foreach ($tokens as $index => $token) {
                if (in_array($token->singular(), $markers, true)) {
                    $indexes[$index] ??= $field->key;
                }
            }
        }

        return $indexes;
    }

    /**
     * Les mots sous lesquels l'hôte désigne un champ : le premier mot de son
     * intitulé, et sa clé. Rien n'est codé en dur — « Contenance » se désigne
     * par « contenance ».
     *
     * @return list<string>
     */
    private function markersOf(FieldDefinition $field): array
    {
        $label = Words::normalise($field->label);
        $first = explode(' ', $label)[0] ?? $label;

        $markers = array_filter(
            array_unique([Words::singular($first), Words::singular($field->key)]),
            static fn (string $word): bool => mb_strlen($word) >= 3,
        );

        return array_values($markers);
    }

    /**
     * @param  list<Token>  $tokens
     * @return array{0: string, 1: list<int>}|null
     */
    private function readChoice(array $tokens, FieldDefinition $field): ?array
    {
        foreach ($field->options as $option) {
            $words = array_values(array_filter(array_map(
                static fn (string $word): string => Words::singular($word),
                explode(' ', $option),
            )));

            if ($words === []) {
                continue;
            }

            $indexes = $this->locate($tokens, $words);

            if ($indexes !== null) {
                // parse() garantit qu'on rend l'option telle que l'hôte l'écrit.
                $value = $field->parse($option);

                if ($value !== null) {
                    return [$value, $indexes];
                }
            }
        }

        return null;
    }

    /**
     * @param  list<Token>  $tokens
     * @param  list<string>  $words  déjà normalisés au singulier
     * @return list<int>|null
     */
    private function locate(array $tokens, array $words): ?array
    {
        $count = count($tokens);
        $length = count($words);

        for ($start = 0; $start + $length <= $count; $start++) {
            $indexes = [];

            for ($offset = 0; $offset < $length; $offset++) {
                if ($tokens[$start + $offset]->singular() !== $words[$offset]) {
                    continue 2;
                }

                $indexes[] = $start + $offset;
            }

            return $indexes;
        }

        return null;
    }

    /**
     * @param  list<Token>  $tokens
     * @param  array<int, string>  $markers
     * @param  list<int>  $taken
     * @return array{0: float, 1: list<int>}|null
     */
    private function readNumber(array $tokens, FieldDefinition $field, CatalogSchema $schema, array $markers, array $taken): ?array
    {
        // 1. Le champ est nommé : « prix 25 000 », « stock : 4 ».
        foreach ($markers as $index => $key) {
            if ($key !== $field->key) {
                continue;
            }

            $number = $this->numberAfter($tokens, $index, $taken);

            if ($number !== null) {
                [$value, $indexes] = $number;

                return [$value, [$index, ...$indexes]];
            }
        }

        // 2. Un montant nu ne peut revenir qu'à un champ de prix : « à 25 000 »,
        //    « 25000 F ». Le stock, lui, doit être nommé.
        if (! $this->isPriceField($field)) {
            return null;
        }

        foreach ($tokens as $index => $token) {
            if (! $token->isNumeric() || in_array($index, $taken, true) || isset($markers[$index])) {
                continue;
            }

            $previous = $tokens[$index - 1] ?? null;
            $introduced = $previous !== null && in_array($previous->singular(), self::AMOUNT_PREPOSITIONS, true);

            [$value, $indexes] = $this->numberAt($tokens, $index);
            $followed = $this->currencyAfter($tokens, (int) end($indexes));

            if (! $introduced && $followed === null) {
                continue;
            }

            if ($followed !== null) {
                $indexes[] = $followed;
            }

            if ($previous !== null && $introduced) {
                $indexes[] = $index - 1;
            }

            return [$value, $indexes];
        }

        return null;
    }

    private function isPriceField(FieldDefinition $field): bool
    {
        return array_intersect($this->markersOf($field), self::PRICE_WORDS) !== [];
    }

    /**
     * Premier nombre suivant un marqueur, à deux mots de liaison près.
     *
     * @param  list<Token>  $tokens
     * @param  list<int>  $taken
     * @return array{0: float, 1: list<int>}|null
     */
    private function numberAfter(array $tokens, int $marker, array $taken): ?array
    {
        for ($index = $marker + 1; $index <= $marker + 3; $index++) {
            $token = $tokens[$index] ?? null;

            if ($token === null || in_array($index, $taken, true)) {
                return null;
            }

            if ($token->isNumeric()) {
                return $this->numberAt($tokens, $index);
            }

            if (! in_array($token->singular(), self::CONNECTORS, true)) {
                return null;
            }
        }

        return null;
    }

    /**
     * Un montant peut s'écrire en groupes : « 25 000 » vaut un seul nombre.
     *
     * @param  list<Token>  $tokens
     * @return array{0: float, 1: list<int>}
     */
    private function numberAt(array $tokens, int $index): array
    {
        $digits = $tokens[$index]->norm;
        $indexes = [$index];

        while (($next = $tokens[$index + 1] ?? null) !== null
            && $next->isNumeric()
            && preg_match('/^\d{3}$/', $next->norm) === 1
            && ! $tokens[$index]->breaksAfter
        ) {
            $digits .= $next->norm;
            $index++;
            $indexes[] = $index;
        }

        // FieldDefinition sait déjà lire « 25 000,50 » : on lui laisse la main.
        return [(float) str_replace(',', '.', $digits), $indexes];
    }

    /**
     * @param  list<Token>  $tokens
     */
    private function currencyAfter(array $tokens, int $index): ?int
    {
        $next = $tokens[$index + 1] ?? null;

        return $next !== null && Words::isCurrency($next->norm) ? $index + 1 : null;
    }

    /**
     * « tailles S et M », « couleurs rouge, noir ».
     *
     * @param  list<Token>  $tokens
     * @param  array<int, string>  $markers
     * @param  list<int>  $taken
     * @return array{0: list<string>, 1: list<int>}|null
     */
    private function readList(array $tokens, FieldDefinition $field, array $markers, array $taken): ?array
    {
        $known = array_map(static fn (string $value): string => Words::singular($value), $field->knownValues);

        foreach ($markers as $marker => $key) {
            if ($key !== $field->key) {
                continue;
            }

            $values = [];
            $indexes = [$marker];

            for ($index = $marker + 1, $count = count($tokens); $index < $count; $index++) {
                $token = $tokens[$index];

                if (in_array($index, $taken, true) || isset($markers[$index])) {
                    break;
                }

                if (in_array($token->singular(), self::CONNECTORS, true)) {
                    // Un mot de liaison entre deux valeurs ne rompt pas la liste,
                    // mais ne la commence pas non plus.
                    $indexes[] = $index;

                    if ($token->breaksAfter && $values !== []) {
                        break;
                    }

                    continue;
                }

                // Quand l'hôte fournit les valeurs de sa boutique, on s'y tient :
                // c'est ce qui empêche « tailles S et livraison demain » de
                // prendre « livraison » pour une taille.
                if ($known !== [] && ! in_array($token->singular(), $known, true)) {
                    break;
                }

                $values[] = $token->raw;
                $indexes[] = $index;

                if ($token->breaksAfter) {
                    break;
                }
            }

            if ($values !== []) {
                $parsed = $field->parse(implode(', ', $values));

                if (is_array($parsed)) {
                    return [$parsed, $indexes];
                }
            }
        }

        return null;
    }

    /**
     * Le nom du produit : ce qui suit le verbe, jusqu'au premier élément qui
     * appartient visiblement à un autre champ.
     *
     * @param  list<Token>  $tokens
     * @param  array<int, string>  $markers
     * @param  list<int>  $taken
     * @return array{0: string, 1: string}|null  [clé du champ, nom]
     */
    private function readName(array $tokens, int $verb, CatalogSchema $schema, array $markers, array $taken): ?array
    {
        $field = null;

        foreach ($schema->fields as $candidate) {
            if ($candidate->type === FieldType::Text) {
                $field = $candidate;
                break;
            }
        }

        if ($field === null) {
            return null;
        }

        $words = [];

        for ($index = $verb + 1, $count = count($tokens); $index < $count; $index++) {
            $token = $tokens[$index];

            if ($words === [] && in_array($token->singular(), self::FILLERS, true)) {
                continue;
            }

            if (in_array($index, $taken, true) || isset($markers[$index])) {
                break;
            }

            if ($token->isNumeric() || Words::isCurrency($token->norm)) {
                break;
            }

            if (in_array($token->singular(), self::AMOUNT_PREPOSITIONS, true) && $words !== []) {
                break;
            }

            $words[] = $token->raw;

            if ($token->breaksAfter || count($words) >= 8) {
                break;
            }
        }

        if ($words === []) {
            return null;
        }

        $name = $field->parse(implode(' ', $words));

        return is_string($name) ? [$field->key, $name] : null;
    }
}
