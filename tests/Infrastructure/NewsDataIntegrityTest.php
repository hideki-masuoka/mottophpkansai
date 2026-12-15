<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\JsonNewsRepository;
use PHPUnit\Framework\TestCase;

final class NewsDataIntegrityTest extends TestCase
{
    /** @var list<string> */
    private const array ALLOWED_HONKE_SLUGS = [
        '2026-12-15-correction-and-apology',
    ];

    public function testAllNewsItemsAreValidAndHaveExistingOgpImages(): void
    {
        $rootDir = dirname(__DIR__, 2);
        $repository = new JsonNewsRepository($rootDir . '/data/news.json');
        $items = $repository->findAll();

        self::assertNotEmpty($items);

        foreach ($items as $item) {
            $ogpPath = $rootDir . '/public/' . ltrim($item->ogpImage, '/');
            self::assertFileExists(
                $ogpPath,
                sprintf('OGP image for "%s" does not exist at %s', $item->slug, $ogpPath),
            );
        }
    }

    public function testNoArticleExceptCorrectionNoticeContainsHonkeWording(): void
    {
        $rootDir = dirname(__DIR__, 2);
        $repository = new JsonNewsRepository($rootDir . '/data/news.json');
        $items = $repository->findAll();

        foreach ($items as $item) {
            if (in_array($item->slug, self::ALLOWED_HONKE_SLUGS, true)) {
                continue;
            }

            self::assertStringNotContainsString(
                '本家',
                $item->title,
                sprintf('Article "%s" title must not contain "本家".', $item->slug),
            );
            self::assertStringNotContainsString(
                '本家',
                $item->summary,
                sprintf('Article "%s" summary must not contain "本家".', $item->slug),
            );
            self::assertStringNotContainsString(
                '本家',
                $item->body,
                sprintf('Article "%s" body must not contain "本家".', $item->slug),
            );
        }
    }
}
