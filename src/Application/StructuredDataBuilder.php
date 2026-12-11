<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Event;
use App\Domain\NewsItem;
use App\Domain\SiteConfig;

/**
 * @phpstan-import-type EventArray from Event
 * @phpstan-import-type NewsItemArray from NewsItem
 * @phpstan-import-type SiteConfigArray from SiteConfig
 * @phpstan-import-type OgpMeta from NewsPageService
 */
final readonly class StructuredDataBuilder
{
    private const int JSON_FLAGS = JSON_THROW_ON_ERROR
        | JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT;

    /**
     * @param SiteConfigArray $site
     * @param list<EventArray> $upcomingEvents
     */
    public function buildHomeJsonLd(array $site, array $upcomingEvents, string $baseUrl): string
    {
        $homeUrl = rtrim($baseUrl, '/') . '/';

        $graph = [
            [
                '@type' => 'WebSite',
                'name' => $site['name'],
                'url' => $homeUrl,
                'description' => $site['description'],
                'inLanguage' => 'ja',
            ],
        ];

        foreach ($upcomingEvents as $event) {
            $graph[] = [
                '@type' => 'Event',
                'name' => $event['title'],
                'startDate' => $event['date'],
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'eventStatus' => 'https://schema.org/EventScheduled',
                'location' => [
                    '@type' => 'Place',
                    'name' => $event['venue'],
                ],
                'description' => $event['summary'],
                'url' => $event['url'],
                'organizer' => [
                    '@type' => 'Organization',
                    'name' => $site['name'],
                    'url' => $homeUrl,
                ],
            ];
        }

        return $this->encodeGraph($graph);
    }

    /**
     * @param SiteConfigArray $site
     */
    public function buildNewsListJsonLd(array $site, string $baseUrl): string
    {
        $normalizedBaseUrl = rtrim($baseUrl, '/');
        $homeUrl = $normalizedBaseUrl . '/';
        $newsUrl = $normalizedBaseUrl . '/news';

        $graph = [
            [
                '@type' => 'CollectionPage',
                'name' => sprintf('お知らせ一覧 — %s', $site['name']),
                'url' => $newsUrl,
                'description' => sprintf('%s の最新のお知らせ・イベント告知一覧です。', $site['name']),
                'inLanguage' => 'ja',
            ],
            $this->buildBreadcrumbList([
                ['name' => 'トップ', 'item' => $homeUrl],
                ['name' => 'お知らせ', 'item' => $newsUrl],
            ]),
        ];

        return $this->encodeGraph($graph);
    }

    /**
     * @param SiteConfigArray $site
     * @param NewsItemArray $newsItem
     * @param OgpMeta $ogp
     */
    public function buildNewsDetailJsonLd(array $site, array $newsItem, array $ogp, string $baseUrl): string
    {
        $normalizedBaseUrl = rtrim($baseUrl, '/');
        $homeUrl = $normalizedBaseUrl . '/';
        $newsUrl = $normalizedBaseUrl . '/news';

        $article = [
            '@type' => 'NewsArticle',
            'headline' => $newsItem['title'],
            'datePublished' => $newsItem['publishedAt'],
            'description' => $newsItem['summary'],
        ];

        if ($ogp['image'] !== null) {
            $article['image'] = $ogp['image'];
        }

        $article['mainEntityOfPage'] = $ogp['url'];
        $article['inLanguage'] = 'ja';
        $article['publisher'] = [
            '@type' => 'Organization',
            'name' => $site['name'],
            'url' => $homeUrl,
        ];

        $graph = [
            $article,
            $this->buildBreadcrumbList([
                ['name' => 'トップ', 'item' => $homeUrl],
                ['name' => 'お知らせ', 'item' => $newsUrl],
                ['name' => $newsItem['title'], 'item' => $ogp['url']],
            ]),
        ];

        return $this->encodeGraph($graph);
    }

    /**
     * @param list<array{name: string, item: string}> $items
     * @return array<string, mixed>
     */
    private function buildBreadcrumbList(array $items): array
    {
        $elements = [];
        foreach ($items as $index => $entry) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $entry['name'],
                'item' => $entry['item'],
            ];
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    /**
     * @param list<array<string, mixed>> $graph
     */
    private function encodeGraph(array $graph): string
    {
        return json_encode(
            [
                '@context' => 'https://schema.org',
                '@graph' => $graph,
            ],
            self::JSON_FLAGS,
        );
    }
}
