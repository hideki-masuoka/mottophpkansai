<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use App\Domain\EventStatus;
use App\Domain\GalleryPhoto;
use App\Domain\GalleryRepositoryInterface;
use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;

/**
 * @phpstan-import-type EventArray from Event
 * @phpstan-import-type GalleryPhotoArray from GalleryPhoto
 * @phpstan-import-type SiteConfigArray from SiteConfig
 * @phpstan-type HomePagePayload array{
 *     site: SiteConfigArray,
 *     upcomingEvents: list<EventArray>,
 *     pastEvents: list<EventArray>,
 *     galleryPhotos: list<GalleryPhotoArray>
 * }
 */
final readonly class HomePageService
{
    private string $phpVersion;

    public function __construct(
        private EventRepositoryInterface $events,
        private SiteConfigRepositoryInterface $siteConfig,
        ?string $phpVersion = null,
        private ?GalleryRepositoryInterface $gallery = null,
    ) {
        $this->phpVersion = $phpVersion ?? sprintf('%d.%d', PHP_MAJOR_VERSION, PHP_MINOR_VERSION);
    }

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

        $siteConfig = $this->siteConfig->get();
        $site = $siteConfig->toArray();
        $site['techStack'] = array_map(
            fn (array $item): array => [
                'name' => $item['name'] === 'PHP' ? sprintf('PHP %s', $this->phpVersion) : $item['name'],
                'url' => $item['url'],
            ],
            $site['techStack'],
        );

        $galleryPhotos = $this->gallery !== null
            ? $this->gallery->listPhotos($siteConfig->photoGallery?->driveFolderId)
            : [];

        return [
            'site' => $site,
            'upcomingEvents' => array_map(
                static fn (Event $event): array => $event->toArray(),
                $upcoming,
            ),
            'pastEvents' => array_map(
                static fn (Event $event): array => $event->toArray(),
                $past,
            ),
            'galleryPhotos' => array_map(
                static fn (GalleryPhoto $photo): array => $photo->toArray(),
                $galleryPhotos,
            ),
        ];
    }
}
