<?php

namespace Douxelia\CommerceBot\Conversation;

/**
 * Où en est la création d'un produit.
 */
enum Step: string
{
    /** En attente de la première photo. */
    case AwaitingImage = 'awaiting_image';
    /** En train de répondre aux questions dérivées du schéma de l'hôte. */
    case AwaitingField = 'awaiting_field';
    /** Récapitulatif affiché, en attente de la décision de l'admin. */
    case AwaitingConfirmation = 'awaiting_confirmation';
}
