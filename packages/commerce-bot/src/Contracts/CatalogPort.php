<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\MediaRef;
use Douxelia\CommerceBot\Data\ProductDraft;
use Douxelia\CommerceBot\Data\ProductRef;
use Douxelia\CommerceBot\Schema\CatalogSchema;

/**
 * Le contrat que l'application hôte implémente pour exposer son catalogue.
 *
 * C'est la seule chose que le bot connaît de la boutique. Tout le reste — le
 * schéma des produits, les catégories, le statut d'un brouillon — est découvert
 * à l'exécution via describe().
 */
interface CatalogPort
{
    /**
     * Décrit ce que l'hôte attend pour créer un produit.
     *
     * Appelé au début de chaque création : les catégories et les options
     * évoluent sans que le bot ait à être redéployé.
     */
    public function describe(): CatalogSchema;

    /**
     * Crée le produit à l'état de brouillon — jamais publié.
     *
     * La publication reste une action humaine explicite : voir publish().
     *
     * @param  string  $idempotencyKey  Deux appels avec la même clé ne doivent
     *                                  créer qu'un seul produit. Telegram
     *                                  redélivre, et l'admin double-tape.
     */
    public function createDraft(ProductDraft $draft, string $idempotencyKey): ProductRef;

    /**
     * Rattache une image à un produit existant.
     */
    public function attachMedia(ProductRef $product, MediaRef $media): void;

    /**
     * Rend le produit visible dans la boutique.
     */
    public function publish(ProductRef $product): void;

    /**
     * Recherche par nom, pour retrouver un produit à modifier.
     *
     * @return list<ProductRef>
     */
    public function search(string $query, int $limit = 10): array;
}
