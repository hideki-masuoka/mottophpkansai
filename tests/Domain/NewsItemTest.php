<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\NewsItem;
use App\Domain\NewsStatus;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class NewsItemTest extends TestCase
{
    public function testFromArrayCreatesValidNewsItem(): void
    {
        $item = NewsItem::fromArray([
            'slug' => '2026-12-07-announcement',
            'title' => '開催告知',
            'publishedAt' => '2026-12-07',
            'category' => '開催告知',
            'status' => 'published',
            'summary' => '要約テキスト',
            'body' => '本文テキスト',
            'ogpImage' => '/images/ogp/2026-12-07-announcement.png',
            'relatedEventId' => '414496',
            'hashtag' => '#mottophpkansai',
        ]);

        self::assertSame('2026-12-07-announcement', $item->slug);
        self::assertSame(NewsStatus::Published, $item->status);
        self::assertSame('414496', $item->relatedEventId);
        self::assertSame('#mottophpkansai', $item->hashtag);
        self::assertSame('published', $item->toArray()['status']);
    }

    public function testInvalidSlugThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        NewsItem::fromArray([
            'slug' => '../invalid slug',
            'title' => '開催告知',
            'publishedAt' => '2026-12-07',
            'category' => '開催告知',
            'status' => 'published',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/test.png',
        ]);
    }

    public function testInvalidStatusThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        NewsItem::fromArray([
            'slug' => 'valid-slug',
            'title' => '開催告知',
            'publishedAt' => '2026-12-07',
            'category' => '開催告知',
            'status' => 'archived',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/test.png',
        ]);
    }

    public function testPublishAtValidationAndBoundaryChecks(): void
    {
        $item = NewsItem::fromArray([
            'slug' => '2026-12-15-scheduled',
            'title' => '予約投稿',
            'publishedAt' => '2026-12-15',
            'publishAt' => '2026-12-15T12:00:00+09:00',
            'category' => '開催告知',
            'status' => 'published',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/test.png',
        ]);

        self::assertSame('2026-12-15T12:00:00+09:00', $item->toArray()['publishAt']);
        self::assertFalse($item->isPublishedAt(new DateTimeImmutable('2026-12-15T11:59:59+09:00')));
        self::assertTrue($item->isPublishedAt(new DateTimeImmutable('2026-12-15T12:00:00+09:00')));
        self::assertTrue($item->isPublishedAt(new DateTimeImmutable('2026-12-15T03:00:00Z')));
    }

    public function testDraftIsNeverPublishedEvenAfterPublishAt(): void
    {
        $item = NewsItem::fromArray([
            'slug' => '2026-12-15-draft',
            'title' => '下書き',
            'publishedAt' => '2026-12-15',
            'publishAt' => '2026-12-15T12:00:00+09:00',
            'category' => '開催告知',
            'status' => 'draft',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/test.png',
        ]);

        self::assertFalse($item->isPublishedAt(new DateTimeImmutable('2026-12-16T00:00:00+09:00')));
    }

    public function testInvalidPublishAtWithoutTimezoneThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        NewsItem::fromArray([
            'slug' => 'invalid-publish-at',
            'title' => '不正日時',
            'publishedAt' => '2026-12-15',
            'publishAt' => '2026-12-15T12:00:00',
            'category' => '開催告知',
            'status' => 'published',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/test.png',
        ]);
    }

    public function testCompareByPublishedAtDescOrdersSameDayItemsByTime(): void
    {
        $morning = NewsItem::fromArray([
            'slug' => '2027-01-15-morning',
            'title' => '朝',
            'publishedAt' => '2027-01-15',
            'publishAt' => '2027-01-15T11:45:00+09:00',
            'category' => '当日案内',
            'status' => 'published',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/morning.png',
        ]);
        $evening = NewsItem::fromArray([
            'slug' => '2027-01-15-evening',
            'title' => '夕方',
            'publishedAt' => '2027-01-15',
            'publishAt' => '2027-01-15T17:45:00+09:00',
            'category' => '当日案内',
            'status' => 'published',
            'summary' => '要約',
            'body' => '本文',
            'ogpImage' => '/images/ogp/evening.png',
        ]);

        $items = [$morning, $evening];
        usort($items, [NewsItem::class, 'compareByPublishedAtDesc']);

        self::assertSame('2027-01-15-evening', $items[0]->slug);
        self::assertSame('2027-01-15-morning', $items[1]->slug);
    }
}
