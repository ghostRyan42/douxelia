<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\MediaStorePort;
use Douxelia\CommerceBot\Data\IncomingImage;
use Douxelia\CommerceBot\Data\MediaRef;

final class FakeMediaStore implements MediaStorePort
{
    /** @var list<IncomingImage> */
    public array $stored = [];

    public function store(IncomingImage $image): MediaRef
    {
        $this->stored[] = $image;

        return new MediaRef('products/image-'.count($this->stored).'.jpg');
    }
}
