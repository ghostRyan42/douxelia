<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Une image reçue par Telegram, avant traitement et rangement.
 */
final class IncomingImage
{
    public function __construct(
        public readonly string $contents,
        public readonly string $filename,
        /**
         * Telegram recompresse les images envoyées en « photo ». Une image
         * envoyée en « document » conserve sa résolution d'origine.
         */
        public readonly bool $compressed = false,
    ) {
    }

    public function withContents(string $contents): self
    {
        return new self($contents, $this->filename, $this->compressed);
    }
}
