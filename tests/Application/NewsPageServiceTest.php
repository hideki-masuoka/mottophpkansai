<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\NewsPageService;
use App\Domain\ClockInterface;
use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use App\Domain\NewsItem;
use App\Domain\NewsRepositoryInterface;
use App\Domain\NewsStatus;
use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;
use App\Infrastructure\CommonMarkRenderer;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class NewsPageServiceTest extends TestCase
{
    public function testBuildListPayloadExcludesDraftsAndSortsDescending(): void
    {
        $service = $this->createService([
            $this->makeNews('old-post', '2026-12-07', NewsStatus::Published),
            $this->makeNews('draft-post', '2026-12-12', NewsStatus::Draft),
            $this->makeNews('new-post', '2026-12-11', NewsStatus::Published),
        ]);

        $payload = $service->buildListPayload('https://example.com');

        self::assertCount(2, $payload['newsItems']);
        self::assertSame('new-post', $payload['newsItems'][0]['slug']);
        self::assertSame('old-post', $payload['newsItems'][1]['slug']);
        self::assertSame('https://example.com/news', $payload['ogp']['url']);
    }

    public function testBuildDetailPayloadReturnsNullForDraftOrMissing(): void
    {
        $service = $this->createService([
            $this->makeNews('draft-post', '2026-12-12', NewsStatus::Draft),
        ]);

        self::assertNull($service->buildDetailPayload('draft-post', 'https://example.com'));
        self::assertNull($service->buildDetailPayload('non-existent', 'https://example.com'));
    }

    public function testBuildDetailPayloadRendersMarkdownAndResolvesOgpAndRelatedEvent(): void
    {
        $service = $this->createService([
            new NewsItem(
                slug: '2026-12-07-announcement',
                title: '開催します',
                publishedAt: '2026-12-07',
                category: '開催告知',
                status: NewsStatus::Published,
                summary: 'イベント開催のお知らせ',
                body: "**太字** と <script>alert(1)</script> テキスト",
                ogpImage: '/images/ogp/2026-12-07-announcement.png',
                relatedEventId: '414496',
                hashtag: '#mottophpkansai',
            ),
        ]);

        $payload = $service->buildDetailPayload('2026-12-07-announcement', 'https://example.com/');

        self::assertNotNull($payload);
        self::assertStringContainsString('<strong>太字</strong>', $payload['bodyHtml']);
        self::assertStringNotContainsString('<script>', $payload['bodyHtml']);
        self::assertSame('https://example.com/news/2026-12-07-announcement', $payload['ogp']['url']);
        self::assertSame('https://example.com/images/ogp/2026-12-07-announcement.png', $payload['ogp']['image']);
        self::assertNotNull($payload['relatedEvent']);
        self::assertSame('414496', $payload['relatedEvent']['id']);
    }

    public function testScheduledNewsIsHiddenBeforePublishAtAndVisibleAfter(): void
    {
        $items = [
            new NewsItem(
                slug: '2026-12-15-scheduled',
                title: '予約記事',
                publishedAt: '2026-12-15',
                category: '開催告知',
                status: NewsStatus::Published,
                summary: '要約',
                body: '本文',
                ogpImage: '/images/ogp/test.png',
                publishAt: '2026-12-15T12:00:00+09:00',
            ),
        ];

        $beforeClock = new class () implements ClockInterface {
            public function now(): DateTimeImmutable
            {
                return new DateTimeImmutable('2026-12-15T11:59:59+09:00');
            }
        };
        $serviceBefore = $this->createService($items, $beforeClock);
        self::assertSame([], $serviceBefore->buildListPayload('https://example.com')['newsItems']);
        self::assertNull($serviceBefore->buildDetailPayload('2026-12-15-scheduled', 'https://example.com'));

        $afterClock = new class () implements ClockInterface {
            public function now(): DateTimeImmutable
            {
                return new DateTimeImmutable('2026-12-15T12:00:00+09:00');
            }
        };
        $serviceAfter = $this->createService($items, $afterClock);
        self::assertCount(1, $serviceAfter->buildListPayload('https://example.com')['newsItems']);
        self::assertNotNull($serviceAfter->buildDetailPayload('2026-12-15-scheduled', 'https://example.com'));
    }

    /**
     * @param list<NewsItem> $items
     */
    private function createService(array $items, ?ClockInterface $clock = null): NewsPageService
    {
        $newsRepo = new class ($items) implements NewsRepositoryInterface {
            /** @param list<NewsItem> $items */
            public function __construct(private array $items) {}
            public function findAll(): array
            {
                return $this->items;
            }
        };

        $eventRepo = new class () implements EventRepositoryInterface {
            public function findAll(): array
            {
                return [
                    Event::fromArray([
                        'id' => '414496',
                        'title' => '非公式闇前夜祭',
                        'status' => 'upcoming',
                        'date' => '2027-01-15',
                        'displayDate' => '2027年1月15日(金) 18:30〜',
                        'venue' => 'キャンパスプラザ京都',
                        'area' => '京都',
                        'summary' => '概要',
                        'url' => 'https://phphiunkaku.connpass.com/event/414496/',
                        'tags' => ['前夜祭'],
                    ]),
                ];
            }
        };

        $siteRepo = new class () implements SiteConfigRepositoryInterface {
            public function get(): SiteConfig
            {
                return new SiteConfig(
                    name: 'mottophpkansai',
                    tagline: 'tagline',
                    description: 'desc',
                    contactFormUrl: 'https://example.com/contact',
                    hashtag: '#mottophpkansai',
                    relatedHashtags: ['#phpkansai'],
                    socialLinks: [],
                    techStack: [],
                    disclaimer: '非公式です',
                    baseUrl: 'https://example.com',
                );
            }
        };

        return new NewsPageService($newsRepo, $eventRepo, $siteRepo, new CommonMarkRenderer(), $clock);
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
