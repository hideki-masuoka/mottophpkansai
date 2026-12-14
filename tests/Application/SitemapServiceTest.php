<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\SitemapService;
use App\Domain\ClockInterface;
use App\Domain\NewsItem;
use App\Domain\NewsRepositoryInterface;
use App\Domain\NewsStatus;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use SimpleXMLElement;

final class SitemapServiceTest extends TestCase
{
    public function testRenderXmlEmitsValidSitemapSortedDescendingAndExcludesDrafts(): void
    {
        $service = $this->createService([
            $this->makeNews('old-post', '2026-12-01', NewsStatus::Published),
            $this->makeNews('draft-post', '2026-12-20', NewsStatus::Draft),
            $this->makeNews('new-post', '2026-12-10', NewsStatus::Published),
        ]);

        $xmlString = $service->renderXml('https://example.com/');

        self::assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $xmlString);

        $xml = simplexml_load_string($xmlString);
        self::assertInstanceOf(SimpleXMLElement::class, $xml);
        self::assertSame('urlset', $xml->getName());

        $namespaces = $xml->getNamespaces();
        self::assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $namespaces[''] ?? null);

        $urls = [];
        foreach ($xml->url as $url) {
            $urls[] = [
                'loc' => (string) $url->loc,
                'lastmod' => isset($url->lastmod) ? (string) $url->lastmod : null,
                'priority' => (string) $url->priority,
            ];
        }

        self::assertSame([
            [
                'loc' => 'https://example.com/',
                'lastmod' => '2026-12-10',
                'priority' => '1.0',
            ],
            [
                'loc' => 'https://example.com/news',
                'lastmod' => '2026-12-10',
                'priority' => '0.8',
            ],
            [
                'loc' => 'https://example.com/news/new-post',
                'lastmod' => '2026-12-10',
                'priority' => '0.7',
            ],
            [
                'loc' => 'https://example.com/news/old-post',
                'lastmod' => '2026-12-01',
                'priority' => '0.7',
            ],
        ], $urls);
        self::assertStringNotContainsString('draft-post', $xmlString);
    }

    public function testRenderXmlOmitsLastmodWhenNoPublishedNewsExist(): void
    {
        $service = $this->createService([
            $this->makeNews('draft-only', '2026-12-20', NewsStatus::Draft),
        ]);

        $xmlString = $service->renderXml('https://example.com');

        $xml = simplexml_load_string($xmlString);
        self::assertInstanceOf(SimpleXMLElement::class, $xml);

        $urls = [];
        foreach ($xml->url as $url) {
            $urls[] = [
                'loc' => (string) $url->loc,
                'hasLastmod' => isset($url->lastmod),
                'priority' => (string) $url->priority,
            ];
        }

        self::assertSame([
            [
                'loc' => 'https://example.com/',
                'hasLastmod' => false,
                'priority' => '1.0',
            ],
            [
                'loc' => 'https://example.com/news',
                'hasLastmod' => false,
                'priority' => '0.8',
            ],
        ], $urls);
    }

    public function testRenderXmlEscapesXmlSpecialCharactersInBaseUrl(): void
    {
        $service = $this->createService([]);

        $xmlString = $service->renderXml('https://example.com/?a=1&b=2');

        self::assertStringContainsString('&amp;', $xmlString);

        $xml = simplexml_load_string($xmlString);
        self::assertInstanceOf(SimpleXMLElement::class, $xml);
        self::assertSame('https://example.com/?a=1&b=2/', (string) $xml->url[0]->loc);
    }

    public function testRenderXmlExcludesScheduledNewsBeforePublishAt(): void
    {
        $clock = new class () implements ClockInterface {
            public function now(): DateTimeImmutable
            {
                return new DateTimeImmutable('2026-12-15T11:59:59+09:00');
            }
        };

        $service = $this->createService([
            $this->makeNews('published-post', '2026-12-10', NewsStatus::Published),
            new NewsItem(
                slug: 'future-post',
                title: 'Future',
                publishedAt: '2026-12-15',
                category: '開催告知',
                status: NewsStatus::Published,
                summary: 'Summary',
                body: 'Body',
                ogpImage: '/images/ogp/future.png',
                publishAt: '2026-12-15T12:00:00+09:00',
            ),
        ], $clock);

        $xmlString = $service->renderXml('https://example.com');
        self::assertStringContainsString('published-post', $xmlString);
        self::assertStringNotContainsString('future-post', $xmlString);
    }

    /**
     * @param list<NewsItem> $items
     */
    private function createService(array $items, ?ClockInterface $clock = null): SitemapService
    {
        $repo = new class ($items) implements NewsRepositoryInterface {
            /** @param list<NewsItem> $items */
            public function __construct(private array $items) {}

            public function findAll(): array
            {
                return $this->items;
            }
        };

        return new SitemapService($repo, $clock);
    }

    private function makeNews(string $slug, string $publishedAt, NewsStatus $status): NewsItem
    {
        return new NewsItem(
            slug: $slug,
            title: 'Title ' . $slug,
            publishedAt: $publishedAt,
            category: '開催告知',
            status: $status,
            summary: 'Summary ' . $slug,
            body: 'Body ' . $slug,
            ogpImage: '/images/ogp/' . $slug . '.png',
        );
    }
}
