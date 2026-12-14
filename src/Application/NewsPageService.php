<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\ClockInterface;
use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use App\Domain\NewsItem;
use App\Domain\NewsRepositoryInterface;
use App\Domain\NewsStatus;
use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;
use App\Infrastructure\MarkdownRendererInterface;
use App\Infrastructure\SystemClock;

/**
 * @phpstan-import-type EventArray from Event
 * @phpstan-import-type NewsItemArray from NewsItem
 * @phpstan-import-type SiteConfigArray from SiteConfig
 * @phpstan-type OgpMeta array{
 *     type: string,
 *     title: string,
 *     description: string,
 *     url: string,
 *     image: string|null
 * }
 * @phpstan-type NewsListPayload array{
 *     site: SiteConfigArray,
 *     newsItems: list<NewsItemArray>,
 *     ogp: OgpMeta
 * }
 * @phpstan-type NewsDetailPayload array{
 *     site: SiteConfigArray,
 *     newsItem: NewsItemArray,
 *     bodyHtml: string,
 *     relatedEvent: EventArray|null,
 *     ogp: OgpMeta
 * }
 */
final readonly class NewsPageService
{
    private ClockInterface $clock;

    public function __construct(
        private NewsRepositoryInterface $news,
        private EventRepositoryInterface $events,
        private SiteConfigRepositoryInterface $siteConfig,
        private MarkdownRendererInterface $markdownRenderer,
        ?ClockInterface $clock = null,
    ) {
        $this->clock = $clock ?? new SystemClock();
    }

    /**
     * @return list<NewsItem>
     */
    public function findPublished(): array
    {
        $now = $this->clock->now();
        $published = array_values(array_filter(
            $this->news->findAll(),
            static fn (NewsItem $item): bool => $item->isPublishedAt($now),
        ));

        usort($published, [NewsItem::class, 'compareByPublishedAtDesc']);

        return $published;
    }

    /**
     * @return NewsListPayload
     */
    public function buildListPayload(string $baseUrl): array
    {
        $site = $this->siteConfig->get()->toArray();
        $published = $this->findPublished();
        $normalizedBaseUrl = rtrim($baseUrl, '/');

        $latestOgpImage = $published !== []
            ? $this->resolveAbsoluteUrl($normalizedBaseUrl, $published[0]->ogpImage)
            : null;

        return [
            'site' => $site,
            'newsItems' => array_map(
                static fn (NewsItem $item): array => $item->toArray(),
                $published,
            ),
            'ogp' => [
                'type' => 'website',
                'title' => sprintf('お知らせ一覧 — %s', $site['name']),
                'description' => sprintf('%s の最新のお知らせ・イベント告知一覧です。', $site['name']),
                'url' => $normalizedBaseUrl . '/news',
                'image' => $latestOgpImage,
            ],
        ];
    }

    /**
     * @return NewsDetailPayload|null
     */
    public function buildDetailPayload(string $slug, string $baseUrl): ?array
    {
        $target = null;
        foreach ($this->findPublished() as $item) {
            if ($item->slug === $slug) {
                $target = $item;
                break;
            }
        }

        if ($target === null) {
            return null;
        }

        $site = $this->siteConfig->get()->toArray();
        $normalizedBaseUrl = rtrim($baseUrl, '/');

        $relatedEvent = null;
        if ($target->relatedEventId !== null) {
            foreach ($this->events->findAll() as $event) {
                if ($event->id === $target->relatedEventId) {
                    $relatedEvent = $event->toArray();
                    break;
                }
            }
        }

        return [
            'site' => $site,
            'newsItem' => $target->toArray(),
            'bodyHtml' => $this->markdownRenderer->render($target->body),
            'relatedEvent' => $relatedEvent,
            'ogp' => [
                'type' => 'article',
                'title' => sprintf('%s — %s', $target->title, $site['name']),
                'description' => $target->summary,
                'url' => $normalizedBaseUrl . '/news/' . $target->slug,
                'image' => $this->resolveAbsoluteUrl($normalizedBaseUrl, $target->ogpImage),
            ],
        ];
    }

    private function resolveAbsoluteUrl(string $baseUrl, string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }
}
