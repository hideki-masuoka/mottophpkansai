<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type PhotoGalleryConfigArray array{
 *     albumUrl: string,
 *     driveFolderId: string|null
 * }
 */
final readonly class PhotoGalleryConfig
{
    public ?string $driveFolderId;

    public function __construct(
        public string $albumUrl,
        ?string $driveFolderId = null,
    ) {
        $scheme = parse_url($albumUrl, PHP_URL_SCHEME);
        if (filter_var($albumUrl, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException(sprintf('Invalid PhotoGalleryConfig albumUrl: %s', $albumUrl));
        }

        $trimmedFolderId = $driveFolderId !== null ? trim($driveFolderId) : null;
        $this->driveFolderId = $trimmedFolderId !== '' ? $trimmedFolderId : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $albumUrl = $data['albumUrl'] ?? null;
        if (!is_string($albumUrl)) {
            throw new InvalidArgumentException('PhotoGalleryConfig field "albumUrl" must be a string.');
        }

        $driveFolderId = $data['driveFolderId'] ?? null;
        if ($driveFolderId !== null && !is_string($driveFolderId)) {
            throw new InvalidArgumentException('PhotoGalleryConfig field "driveFolderId" must be a string or null.');
        }

        return new self(
            albumUrl: $albumUrl,
            driveFolderId: $driveFolderId,
        );
    }

    /**
     * @return PhotoGalleryConfigArray
     */
    public function toArray(): array
    {
        return [
            'albumUrl' => $this->albumUrl,
            'driveFolderId' => $this->driveFolderId,
        ];
    }
}
