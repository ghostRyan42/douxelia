<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Data\MediaRef;
use Douxelia\CommerceBot\Data\ProductDraft;
use Douxelia\CommerceBot\Data\ProductRef;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;

final class FakeCatalog implements CatalogPort
{
    /** @var list<array{draft: ProductDraft, key: string}> */
    public array $created = [];

    /** @var list<MediaRef> */
    public array $attached = [];

    /** @var list<ProductRef> */
    public array $published = [];

    /** @var list<ProductRef> */
    public array $searchResults = [];

    public function __construct(private ?CatalogSchema $schema = null)
    {
    }

    public function describe(): CatalogSchema
    {
        return $this->schema ??= new CatalogSchema(
            fields: [
                new FieldDefinition('name', 'Nom du produit', FieldType::Text, required: true),
                new FieldDefinition('category', 'Catégorie', FieldType::Choice, required: true, options: ['Robes', 'Sacs']),
                new FieldDefinition('price', 'Prix', FieldType::Number, required: true),
                new FieldDefinition('sizes', 'Tailles', FieldType::ValueList),
            ],
            draftStatus: 'inactive',
        );
    }

    public function useSchema(CatalogSchema $schema): void
    {
        $this->schema = $schema;
    }

    public function createDraft(ProductDraft $draft, string $idempotencyKey): ProductRef
    {
        foreach ($this->created as $index => $previous) {
            if ($previous['key'] === $idempotencyKey) {
                return new ProductRef($index + 1, (string) $previous['draft']->get('name'));
            }
        }

        $this->created[] = ['draft' => $draft, 'key' => $idempotencyKey];

        return new ProductRef(count($this->created), (string) $draft->get('name'));
    }

    public function attachMedia(ProductRef $product, MediaRef $media): void
    {
        $this->attached[] = $media;
    }

    public function publish(ProductRef $product): void
    {
        $this->published[] = $product;
    }

    public function search(string $query, int $limit = 10): array
    {
        return $this->searchResults;
    }
}
