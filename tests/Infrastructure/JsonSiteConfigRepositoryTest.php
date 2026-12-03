<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\JsonSiteConfigRepository;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class JsonSiteConfigRepositoryTest extends TestCase
{
    public function testLoadsProductionSiteJson(): void
    {
        $repo = new JsonSiteConfigRepository(__DIR__ . '/../../data/site.json');
        $config = $repo->get();

        self::assertSame('mottophpkansai', $config->name);
        self::assertNotEmpty($config->description);
        self::assertStringStartsWith('https://', $config->contactFormUrl);
        self::assertNotEmpty($config->socialLinks);
        self::assertCount(5, $config->techStack);
        self::assertSame('PHP', $config->techStack[0]->name);
        self::assertNotNull($config->officialConference);
        self::assertSame('PHPカンファレンス関西2026', $config->officialConference->title);
        self::assertSame('https://2026.kphpug.jp/', $config->officialConference->url);
        self::assertNotNull($config->photoGallery);
        self::assertSame('https://photos.app.goo.gl/63Sg6zENjd1Yj4eN8', $config->photoGallery->albumUrl);
        if ($config->photoGallery->driveFolderId !== null) {
            self::assertMatchesRegularExpression('/^[a-zA-Z0-9_-]+$/', $config->photoGallery->driveFolderId);
        }
    }

    public function testThrowsWhenFileDoesNotExist(): void
    {
        $this->expectException(RuntimeException::class);

        $repo = new JsonSiteConfigRepository(__DIR__ . '/missing-site.json');
        $repo->get();
    }
}
