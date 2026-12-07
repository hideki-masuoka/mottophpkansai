<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\NewsItem;
use App\Domain\NewsRepositoryInterface;
use JsonException;
use RuntimeException;

final readonly class JsonNewsRepository implements NewsRepositoryInterface
{
    public function __construct(
        private string $filePath,
    ) {}

    public function findAll(): array
    {
        if (!is_file($this->filePath) || !is_readable($this->filePath)) {
            throw new RuntimeException(sprintf('News data file not found: %s', $this->filePath));
        }

        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException(sprintf('Failed to read news data file: %s', $this->filePath));
        }

        try {
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException(sprintf('Invalid JSON in news data file: %s', $e->getMessage()), 0, $e);
        }

        if (!is_array($decoded)) {
            throw new RuntimeException('News JSON root must be an array.');
        }

        $items = [];
        foreach ($decoded as $entry) {
            if (!is_array($entry)) {
                throw new RuntimeException('Each news entry must be a JSON object.');
            }
            /** @var array<string, mixed> $entry */
            $items[] = NewsItem::fromArray($entry);
        }

        return $items;
    }
}
