<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;
use JsonException;
use RuntimeException;

final readonly class JsonSiteConfigRepository implements SiteConfigRepositoryInterface
{
    public function __construct(
        private string $filePath,
    ) {}

    public function get(): SiteConfig
    {
        if (!is_file($this->filePath) || !is_readable($this->filePath)) {
            throw new RuntimeException(sprintf('Site config file not found: %s', $this->filePath));
        }

        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException(sprintf('Failed to read site config file: %s', $this->filePath));
        }

        try {
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException(sprintf('Invalid JSON in site config file: %s', $e->getMessage()), 0, $e);
        }

        if (!is_array($decoded)) {
            throw new RuntimeException('Site config JSON root must be an object.');
        }

        /** @var array<string, mixed> $decoded */
        return SiteConfig::fromArray($decoded);
    }
}
