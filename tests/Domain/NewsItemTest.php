<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\NewsItem;
use App\Domain\NewsStatus;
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
}
