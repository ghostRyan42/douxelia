<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Ce que l'admin a fourni pour un produit, avant écriture par l'hôte.
 *
 * Les clés de `values` sont celles déclarées par CatalogPort::describe() :
 * le bot ne présuppose aucun champ.
 */
final class ProductDraft
{
    /**
     * @param  array<string, mixed>  $values
     * @param  list<MediaRef>  $media
     */
    public function __construct(
        public readonly array $values = [],
        public readonly array $media = [],
    ) {
    }

    public function with(string $key, mixed $value): self
    {
        return new self([...$this->values, $key => $value], $this->media);
    }

    public function withMedia(MediaRef $media): self
    {
        return new self($this->values, [...$this->media, $media]);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->values[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->values) && $this->values[$key] !== null;
    }

    public function mainMedia(): ?MediaRef
    {
        foreach ($this->media as $media) {
            if ($media->isMain) {
                return $media;
            }
        }

        return $this->media[0] ?? null;
    }

    public function toArray(): array
    {
        return [
            'values' => $this->values,
            'media' => array_map(
                static fn (MediaRef $m): array => ['path' => $m->path, 'is_main' => $m->isMain],
                $this->media,
            ),
        ];
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            $payload['values'] ?? [],
            array_map(
                static fn (array $m): MediaRef => new MediaRef($m['path'], $m['is_main'] ?? false),
                $payload['media'] ?? [],
            ),
        );
    }
}
