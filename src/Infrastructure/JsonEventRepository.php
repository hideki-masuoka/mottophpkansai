<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use JsonException;
use RuntimeException;

final readonly class JsonEventRepository implements EventRepositoryInterface
{
    public function __construct(
        private string $filePath,
    ) {}

    public function findAll(): array
    {
        if (!is_file($this->filePath) || !is_readable($this->filePath)) {
            throw new RuntimeException(sprintf('Events data file not found: %s', $this->filePath));
        }

        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException(sprintf('Failed to read events data file: %s', $this->filePath));
        }

        try {
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException(sprintf('Invalid JSON in events data file: %s', $e->getMessage()), 0, $e);
        }

        if (!is_array($decoded)) {
            throw new RuntimeException('Events JSON root must be an array.');
        }

        $events = [];
        foreach ($decoded as $item) {
            if (!is_array($item)) {
                throw new RuntimeException('Each event entry must be a JSON object.');
            }
            /** @var array<string, mixed> $item */
            $events[] = Event::fromArray($item);
        }

        return $events;
    }
}
