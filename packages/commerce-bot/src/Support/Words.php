<?php

namespace Douxelia\CommerceBot\Support;

/**
 * Les quelques manipulations de texte dont le module a besoin pour comparer ce
 * que l'admin tape à ce que l'hôte déclare.
 *
 * Volontairement minimal : pas de lemmatisation, pas de dictionnaire. Un
 * administrateur tape au clavier d'un téléphone — l'essentiel est d'ignorer la
 * casse, les accents et le pluriel.
 */
final class Words
{
    private const ACCENTS = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'å' => 'a', 'ã' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n', 'ÿ' => 'y', 'œ' => 'oe', 'æ' => 'ae',
    ];

    /** Suffixes monétaires collés au montant : « 25000f », « 25000fcfa ». */
    private const CURRENCIES = ['f', 'fcfa', 'cfa', 'xof', 'franc', 'francs', '€', 'euro', 'euros', '$', 'usd', 'eur'];

    public static function normalise(string $value): string
    {
        return strtr(mb_strtolower(trim($value)), self::ACCENTS);
    }

    /**
     * Forme de comparaison d'un mot : sans accent, sans marque du pluriel.
     *
     * Le « s » n'est retiré qu'au-delà de trois lettres, pour ne pas confondre
     * « bas » et « ba », ni abîmer une taille (« XS »).
     */
    public static function singular(string $value): string
    {
        $value = self::normalise($value);

        if (mb_strlen($value) > 3 && str_ends_with($value, 's')) {
            return mb_substr($value, 0, -1);
        }

        return $value;
    }

    public static function isCurrency(string $token): bool
    {
        return in_array(self::normalise($token), self::CURRENCIES, true);
    }

    /**
     * Découpe une phrase en jetons comparables, en conservant le texte
     * d'origine — c'est lui qui sert à reconstituer un nom de produit.
     *
     * @return list<Token>
     */
    public static function tokenise(string $sentence): array
    {
        $tokens = [];

        // Les séparateurs forts (virgule, point, point-virgule, tiret cadratin)
        // marquent une rupture : un nom de produit ne les traverse pas.
        preg_match_all('/([^\s]+)(\s*)/u', $sentence, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $chunk = $match[1];
            $breaks = false;

            // Ponctuation de fin de groupe, détachée du mot qu'elle suit.
            if (preg_match('/^(.*?)([,;:.!?…]+)$/u', $chunk, $parts) === 1 && $parts[1] !== '') {
                $chunk = $parts[1];
                $breaks = true;
            }

            foreach (self::split($chunk) as $piece) {
                $tokens[] = new Token($piece, self::elide(self::normalise($piece)), false);
            }

            if ($breaks && $tokens !== []) {
                $last = array_pop($tokens);
                $tokens[] = new Token($last->raw, $last->norm, true);
            }
        }

        return $tokens;
    }

    /**
     * Retire l'article élidé pour la comparaison — « l'année » se compare à
     * « annee » — sans toucher au texte d'origine, qui sert à reconstituer un
     * nom de produit tel que l'admin l'a écrit (« bouteille d'huile »).
     */
    private static function elide(string $word): string
    {
        return preg_replace('/^(qu|[ldjncstm])[\'’]/u', '', $word) ?? $word;
    }

    /**
     * Sépare un montant de son sigle monétaire : « 25000fcfa » vaut deux
     * jetons. Toute autre suite chiffres/lettres reste intacte — une taille
     * « 3XL » n'est pas un montant.
     *
     * @return list<string>
     */
    private static function split(string $chunk): array
    {
        $clean = trim($chunk, "«»\"'()[]");

        if ($clean === '') {
            return [];
        }

        if (preg_match('/^([\d.,]+)([\p{L}€$]+)$/u', $clean, $parts) === 1 && self::isCurrency($parts[2])) {
            return [$parts[1], $parts[2]];
        }

        return [$clean];
    }
}
