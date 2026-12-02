<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use App\Domain\EventStatus;
use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;

/**
 * @phpstan-import-type EventArray from Event
 * @phpstan-import-type SiteConfigArray from SiteConfig
 * @phpstan-type HomePagePayload array{
 *     site: SiteConfigArray,
 *     upcomingEvents: list<EventArray>,
 *     pastEvents: list<EventArray>
 * }
 */
final readonly class HomePageService
{
    public function __construct(
        private EventRepositoryInterface $events,
        private SiteConfigRepositoryInterface $siteConfig,
    ) {}

    /**
     * @return HomePagePayload
     */
    public function buildPayload(): array
    {
        $allEvents = $this->events->findAll();

        $upcoming = [];
        $past = [];

        foreach ($allEvents as $event) {
            if ($event->status === EventStatus::Upcoming) {
                $upcoming[] = $event;
            } else {
                $past[] = $event;
            }
        }

        usort($upcoming, static fn (Event $a, Event $b): int => strcmp($a->date, $b->date));
        usort($past, static fn (Event $a, Event $b): int => strcmp($b->date, $a->date));

        return [
            'site' => $this->siteConfig->get()->toArray(),
            'upcomingEvents' => array_map(
                static fn (Event $event): array => $event->toArray(),
                $upcoming,
            ),
            'pastEvents' => array_map(
                static fn (Event $event): array => $event->toArray(),
                $past,
            ),
        ];
    }
}
