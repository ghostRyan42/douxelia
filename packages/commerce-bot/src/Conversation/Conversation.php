<?php

namespace Douxelia\CommerceBot\Conversation;

use Douxelia\CommerceBot\Data\ProductDraft;

/**
 * L'état d'une création de produit en cours, entre deux messages Telegram.
 *
 * Immuable : chaque transition renvoie une nouvelle instance, ce qui rend le
 * cheminement facile à suivre et à tester.
 */
final class Conversation
{
    /**
     * @param  list<string>  $pendingFieldKeys  Champs restant à demander, dans l'ordre.
     */
    private function __construct(
        public readonly int $chatId,
        public readonly Step $step,
        public readonly ProductDraft $draft,
        public readonly array $pendingFieldKeys = [],
    ) {
    }

    public static function start(int $chatId): self
    {
        return new self($chatId, Step::AwaitingImage, new ProductDraft());
    }

    public function withDraft(ProductDraft $draft): self
    {
        return new self($this->chatId, $this->step, $draft, $this->pendingFieldKeys);
    }

    /**
     * @param  list<string>  $fieldKeys
     */
    public function askFields(array $fieldKeys): self
    {
        return new self($this->chatId, Step::AwaitingField, $this->draft, array_values($fieldKeys));
    }

    public function currentFieldKey(): ?string
    {
        return $this->pendingFieldKeys[0] ?? null;
    }

    /**
     * Enregistre la réponse au champ courant et passe au suivant.
     */
    public function answerCurrentField(mixed $value): self
    {
        $key = $this->currentFieldKey();

        if ($key === null) {
            return $this;
        }

        $draft = $this->draft->with($key, $value);
        $remaining = array_slice($this->pendingFieldKeys, 1);

        return $remaining === []
            ? new self($this->chatId, Step::AwaitingConfirmation, $draft)
            : new self($this->chatId, Step::AwaitingField, $draft, $remaining);
    }

    /**
     * Saute le champ courant sans le renseigner. Refusé pour un champ requis :
     * c'est à l'appelant de vérifier avant.
     */
    public function skipCurrentField(): self
    {
        $remaining = array_slice($this->pendingFieldKeys, 1);

        return $remaining === []
            ? new self($this->chatId, Step::AwaitingConfirmation, $this->draft)
            : new self($this->chatId, Step::AwaitingField, $this->draft, $remaining);
    }

    public function awaitConfirmation(): self
    {
        return new self($this->chatId, Step::AwaitingConfirmation, $this->draft);
    }

    public function toArray(): array
    {
        return [
            'chat_id' => $this->chatId,
            'step' => $this->step->value,
            'draft' => $this->draft->toArray(),
            'pending' => $this->pendingFieldKeys,
        ];
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            $payload['chat_id'],
            Step::from($payload['step']),
            ProductDraft::fromArray($payload['draft'] ?? []),
            $payload['pending'] ?? [],
        );
    }
}
