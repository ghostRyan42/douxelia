<?php

namespace Douxelia\CommerceBot\Schema;

/**
 * Nature d'un champ du catalogue. Détermine la question posée à l'admin et la
 * façon dont sa réponse est interprétée.
 */
enum FieldType: string
{
    case Text = 'text';
    case Number = 'number';
    /** Liste de valeurs libres, saisies séparées par des virgules. */
    case ValueList = 'list';
    /** Choix unique parmi des options imposées. */
    case Choice = 'choice';
}
