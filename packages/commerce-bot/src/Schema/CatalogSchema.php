<?php

namespace Douxelia\CommerceBot\Schema;

/**
 * Ce que l'hôte déclare de son catalogue : les champs d'un produit, et le
 * statut dans lequel un brouillon doit être créé.
 */
final class CatalogSchema
{
    /**
     * @param  list<FieldDefinition>  $fields
     */
    public function __construct(
        public readonly array $fields,
        public readonly string $draftStatus,
    ) {
    }

    public function field(string $key): ?FieldDefinition
    {
        foreach ($this->fields as $field) {
            if ($field->key === $key) {
                return $field;
            }
        }

        return null;
    }

    /**
     * Les champs sans lesquels un produit ne peut pas être créé.
     *
     * @return list<FieldDefinition>
     */
    public function requiredFields(): array
    {
        return array_values(array_filter($this->fields, static fn (FieldDefinition $f): bool => $f->required));
    }

    /**
     * @return list<string>
     */
    public function missingRequiredKeys(array $values): array
    {
        $missing = [];

        foreach ($this->requiredFields() as $field) {
            if (! array_key_exists($field->key, $values) || $values[$field->key] === null || $values[$field->key] === []) {
                $missing[] = $field->key;
            }
        }

        return $missing;
    }
}
