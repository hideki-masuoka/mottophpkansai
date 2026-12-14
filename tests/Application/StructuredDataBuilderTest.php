<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\NewsPageService;
use App\Application\StructuredDataBuilder;
use App\Domain\Event;
use App\Domain\NewsItem;
use App\Domain\SiteConfig;
use PHPUnit\Framework\TestCase;

/**
 * @phpstan-import-type EventArray from Event
 * @phpstan-import-type NewsItemArray from NewsItem
 * @phpstan-import-type SiteConfigArray from SiteConfig
 * @phpstan-import-type OgpMeta from NewsPageService
 */
final class StructuredDataBuilderTest extends TestCase
{
    public function testBuildHomeJsonLdOutputsWebSiteAndEvents(): void
    {
        $builder = new StructuredDataBuilder();

        $json = $builder->buildHomeJsonLd(
            $this->sampleSite(),
            [$this->sampleEvent()],
            'https://example.com/',
        );

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('https://schema.org', $decoded['@context']);
        self::assertIsArray($decoded['@graph']);
        self::assertCount(2, $decoded['@graph']);

        self::assertSame([
            '@type' => 'WebSite',
            'name' => 'mottophpkansai',
            'url' => 'https://example.com/',
            'description' => 'PHPカンファレンス関西 非公式コミュニティイベント公式サイト',
            'inLanguage' => 'ja',
        ], $decoded['@graph'][0]);

        self::assertSame([
            '@type' => 'Event',
            'name' => '非公式闇前夜祭',
            'startDate' => '2027-01-15',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'location' => [
                '@type' => 'Place',
                'name' => 'キャンパスプラザ京都',
            ],
            'description' => '前夜祭の概要です',
            'url' => 'https://phphiunkaku.connpass.com/event/414496/',
            'organizer' => [
                '@type' => 'Organization',
                'name' => 'mottophpkansai',
                'url' => 'https://example.com/',
            ],
        ], $decoded['@graph'][1]);
    }

    public function testBuildHomeJsonLdEscapesHtmlSensitiveCharacters(): void
    {
        $builder = new StructuredDataBuilder();
        $site = $this->sampleSite();
        $site['description'] = '</script><script>alert("xss")</script> & \'test\'';

        $json = $builder->buildHomeJsonLd($site, [], 'https://example.com');

        self::assertStringNotContainsString('</script>', $json);
        self::assertStringNotContainsString('<script>', $json);
        self::assertStringContainsString('\u003C', $json);
        self::assertStringContainsString('\u003E', $json);
        self::assertStringContainsString('\u0026', $json);

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded['@graph']);
        /** @var array<string, mixed> $webSite */
        $webSite = $decoded['@graph'][0];
        self::assertSame($site['description'], $webSite['description']);
    }

    public function testBuildNewsListJsonLdOutputsCollectionPageAndBreadcrumbs(): void
    {
        $builder = new StructuredDataBuilder();

        $json = $builder->buildNewsListJsonLd($this->sampleSite(), 'https://example.com/');

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('https://schema.org', $decoded['@context']);
        self::assertIsArray($decoded['@graph']);
        self::assertCount(2, $decoded['@graph']);

        /** @var array<string, mixed> $collectionPage */
        $collectionPage = $decoded['@graph'][0];
        self::assertSame('CollectionPage', $collectionPage['@type']);
        self::assertSame('https://example.com/news', $collectionPage['url']);
        self::assertSame('ja', $collectionPage['inLanguage']);
        self::assertIsString($collectionPage['name']);
        self::assertNotSame('', $collectionPage['name']);
        self::assertIsString($collectionPage['description']);
        self::assertNotSame('', $collectionPage['description']);

        self::assertSame([
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'トップ',
                    'item' => 'https://example.com/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'お知らせ',
                    'item' => 'https://example.com/news',
                ],
            ],
        ], $decoded['@graph'][1]);
    }

    public function testBuildNewsDetailJsonLdOutputsNewsArticleWithImageAndBreadcrumbs(): void
    {
        $builder = new StructuredDataBuilder();
        $newsItem = $this->sampleNewsItem();
        $ogp = $this->sampleOgp('https://example.com/images/ogp/2026-12-07-announcement.png');

        $json = $builder->buildNewsDetailJsonLd(
            $this->sampleSite(),
            $newsItem,
            $ogp,
            'https://example.com/',
        );

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('https://schema.org', $decoded['@context']);
        self::assertIsArray($decoded['@graph']);
        self::assertCount(2, $decoded['@graph']);

        self::assertSame([
            '@type' => 'NewsArticle',
            'headline' => '開催します',
            'datePublished' => '2026-12-07',
            'description' => 'イベント開催のお知らせ',
            'image' => 'https://example.com/images/ogp/2026-12-07-announcement.png',
            'mainEntityOfPage' => 'https://example.com/news/2026-12-07-announcement',
            'inLanguage' => 'ja',
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'mottophpkansai',
                'url' => 'https://example.com/',
            ],
        ], $decoded['@graph'][0]);

        self::assertSame([
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'トップ',
                    'item' => 'https://example.com/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'お知らせ',
                    'item' => 'https://example.com/news',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => '開催します',
                    'item' => 'https://example.com/news/2026-12-07-announcement',
                ],
            ],
        ], $decoded['@graph'][1]);
    }

    public function testBuildNewsDetailJsonLdOmitsImageWhenOgpImageIsNull(): void
    {
        $builder = new StructuredDataBuilder();

        $json = $builder->buildNewsDetailJsonLd(
            $this->sampleSite(),
            $this->sampleNewsItem(),
            $this->sampleOgp(null),
            'https://example.com',
        );

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded['@graph']);
        /** @var array<string, mixed> $article */
        $article = $decoded['@graph'][0];

        self::assertArrayNotHasKey('image', $article);
    }

    /**
     * @return SiteConfigArray
     */
    private function sampleSite(): array
    {
        return [
            'name' => 'mottophpkansai',
            'baseUrl' => 'https://example.com',
            'tagline' => 'もっとPHP関西',
            'description' => 'PHPカンファレンス関西 非公式コミュニティイベント公式サイト',
            'contactFormUrl' => 'https://example.com/contact',
            'hashtag' => '#mottophpkansai',
            'relatedHashtags' => ['#phpkansai'],
            'socialLinks' => [],
            'techStack' => [],
            'disclaimer' => '非公式です',
            'officialConference' => null,
            'photoGallery' => null,
        ];
    }

    /**
     * @return EventArray
     */
    private function sampleEvent(): array
    {
        return [
            'id' => '414496',
            'title' => '非公式闇前夜祭',
            'status' => 'upcoming',
            'date' => '2027-01-15',
            'displayDate' => '2027年1月15日(金) 18:30〜',
            'venue' => 'キャンパスプラザ京都',
            'area' => '京都',
            'summary' => '前夜祭の概要です',
            'url' => 'https://phphiunkaku.connpass.com/event/414496/',
            'tags' => ['前夜祭'],
            'sponsors' => [],
            'supporters' => [],
        ];
    }

    /**
     * @return NewsItemArray
     */
    private function sampleNewsItem(): array
    {
        return [
            'slug' => '2026-12-07-announcement',
            'title' => '開催します',
            'publishedAt' => '2026-12-07',
            'category' => '開催告知',
            'status' => 'published',
            'summary' => 'イベント開催のお知らせ',
            'body' => '本文です',
            'ogpImage' => '/images/ogp/2026-12-07-announcement.png',
            'relatedEventId' => '414496',
            'hashtag' => '#mottophpkansai',
            'publishAt' => null,
        ];
    }

    /**
     * @return OgpMeta
     */
    private function sampleOgp(?string $image): array
    {
        return [
            'type' => 'article',
            'title' => '開催します — mottophpkansai',
            'description' => 'イベント開催のお知らせ',
            'url' => 'https://example.com/news/2026-12-07-announcement',
            'image' => $image,
        ];
    }
}
