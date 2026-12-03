<?php

declare(strict_types=1);

namespace App\Domain;

interface GalleryRepositoryInterface
{
    /**
     * @return list<GalleryPhoto>
     */
    public function listPhotos(?string $folderId, int $limit = 12): array;

    /**
     * @return array{content: string, mimeType: string}|null
     */
    public function fetchImageContent(?string $folderId, string $fileId): ?array;
}
