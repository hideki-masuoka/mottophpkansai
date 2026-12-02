<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Domain\EventStatus;
use App\Infrastructure\JsonEventRepository;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class JsonEventRepositoryTest extends TestCase
{
    public function testLoadsProductionEventsJson(): void
    {
        $repo = new JsonEventRepository(__DIR__ . '/../../data/events.json');
        $events = $repo->findAll();

        self::assertCount(7, $events);

        $upcoming = array_filter($events, static fn ($e) => $e->status === EventStatus::Upcoming);
        $past = array_filter($events, static fn ($e) => $e->status === EventStatus::Past);

        self::assertCount(2, $upcoming);
        self::assertCount(5, $past);
    }

    public function testThrowsWhenFileDoesNotExist(): void
    {
        $this->expectException(RuntimeException::class);

        $repo = new JsonEventRepository(__DIR__ . '/non-existent.json');
        $repo->findAll();
    }
}
