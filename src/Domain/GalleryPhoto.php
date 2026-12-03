<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * @phpstan-type GalleryPhotoArray array{
 *     id: string,
 *     name: string,
 *     mimeType: string,
 *     imageUrl: string
 * }
 */
final readonly class GalleryPhoto
{
    public function __construct(
        public string $id,
        public string $name,
        public string $mimeType,
        public string $imageUrl,
    ) {}

    /**
     * @return GalleryPhotoArray
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'mimeType' => $this->mimeType,
            'imageUrl' => $this->imageUrl,
        ];
    }
}
