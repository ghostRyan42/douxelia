<?php

namespace Douxelia\CommerceBot\Laravel\Adapters;

use Douxelia\CommerceBot\Contracts\MediaStorePort;
use Douxelia\CommerceBot\Data\IncomingImage;
use Douxelia\CommerceBot\Data\MediaRef;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Support\Str;

/**
 * Range les images sur un disque Laravel.
 *
 * Le chemin renvoyé est relatif au disque : c'est exactement ce que les
 * modèles de l'hôte stockent déjà.
 */
final class FilesystemMediaStore implements MediaStorePort
{
    public function __construct(
        private readonly FilesystemFactory $filesystem,
        private readonly string $disk = 'public',
        private readonly string $directory = 'products',
    ) {
    }

    public function store(IncomingImage $image): MediaRef
    {
        $extension = pathinfo($image->filename, PATHINFO_EXTENSION) ?: 'jpg';
        $path = trim($this->directory, '/').'/'.Str::uuid()->toString().'.'.$extension;

        $this->filesystem->disk($this->disk)->put($path, $image->contents);

        return new MediaRef($path);
    }
}
