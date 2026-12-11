<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Http\AppFactory;
use PHPUnit\Framework\TestCase;

final class AppRoutesTest extends TestCase
{
    public function testHealthRouteReturnsOkJson(): void
    {
        $app = AppFactory::create(
            rootDir: dirname(__DIR__, 2),
            devServerUrl: 'http://127.0.0.1:5173',
        );
        $app->set('flight.handle_errors', false);

        $app->request()->url = '/health';
        $app->request()->method = 'GET';

        ob_start();
        $app->start();
        $body = (string) ob_get_clean();

        $decoded = json_decode($body, true);
        self::assertIsArray($decoded);
        self::assertSame('ok', $decoded['status'] ?? null);
    }

    public function testHomeRouteRendersHtmlWithOgpAndInitialData(): void
    {
        $app = AppFactory::create(
            rootDir: dirname(__DIR__, 2),
            devServerUrl: 'http://127.0.0.1:5173',
        );
        $app->set('flight.handle_errors', false);

        $app->request()->url = '/';
        $app->request()->method = 'GET';

        ob_start();
        $app->start();
        $body = (string) ob_get_clean();

        self::assertStringContainsString('<title>mottophpkansai', $body);
        self::assertStringContainsString('property="og:title"', $body);
        self::assertStringContainsString('id="initial-data"', $body);
        self::assertStringContainsString('非公式闇前夜祭', $body);
        self::assertStringContainsString('<div id="app"></div>', $body);
    }

    public function testGalleryImageRouteReturns404WhenNotFound(): void
    {
        $app = AppFactory::create(
            rootDir: dirname(__DIR__, 2),
            devServerUrl: 'http://127.0.0.1:5173',
        );
        $app->set('flight.handle_errors', false);

        $app->request()->url = '/api/gallery/image/unknown';
        $app->request()->method = 'GET';

        ob_start();
        $app->start();
        $body = (string) ob_get_clean();

        $decoded = json_decode($body, true);
        self::assertIsArray($decoded);
        self::assertSame('Not found', $decoded['error'] ?? null);
    }

    public function testRobotsTxtRouteReturnsExpectedDirectives(): void
    {
        $result = $this->dispatchGet('/robots.txt');

        self::assertSame(200, $result['status']);
        self::assertStringContainsString('User-agent: *', $result['body']);
        self::assertStringContainsString('Allow: /', $result['body']);
        self::assertStringContainsString('Disallow: /api/', $result['body']);
        self::assertStringContainsString('Disallow: /health', $result['body']);
        self::assertStringContainsString('Sitemap: ', $result['body']);
        self::assertStringContainsString('/sitemap.xml', $result['body']);
    }

    public function testSitemapXmlRouteReturnsValidXmlWithPublishedUrls(): void
    {
        $result = $this->dispatchGet('/sitemap.xml');

        self::assertSame(200, $result['status']);

        $xml = simplexml_load_string($result['body']);
        self::assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $urlNode) {
            $locs[] = (string) $urlNode->loc;
        }

        self::assertNotEmpty($locs);
        self::assertTrue(
            array_any($locs, static fn (string $loc): bool => str_ends_with($loc, '/')),
            'Sitemap should include home URL ending with /',
        );
        self::assertTrue(
            array_any($locs, static fn (string $loc): bool => str_ends_with($loc, '/news')),
            'Sitemap should include /news URL',
        );
        self::assertTrue(
            array_any(
                $locs,
                static fn (string $loc): bool => str_ends_with($loc, '/news/2026-12-07-yami-zenyasai-announcement'),
            ),
            'Sitemap should include published news article URL',
        );
    }

    public function testHomeRouteIncludesSeoTagsJsonLdAndNoscriptNewsLinks(): void
    {
        $result = $this->dispatchGet('/');
        $body = $result['body'];

        self::assertSame(200, $result['status']);
        self::assertMatchesRegularExpression('/<link rel="canonical" href="https?:\/\/[^"]+\/">/', $body);
        self::assertMatchesRegularExpression('/<meta property="og:url" content="https?:\/\/[^"]+\/">/', $body);
        self::assertStringNotContainsString('property="og:image"', $body);
        self::assertStringNotContainsString('name="twitter:image"', $body);
        self::assertStringContainsString('<script type="application/ld+json">', $body);

        $matched = preg_match('/<noscript>(.*?)<\/noscript>/s', $body, $matches);
        self::assertSame(1, $matched);
        $noscript = $matches[1];
        self::assertStringContainsString('href="/news"', $noscript);
        self::assertStringContainsString('href="/news/', $noscript);
    }

    public function testNewsListAndDetailRoutesIncludeCanonicalAndJsonLd(): void
    {
        $listResult = $this->dispatchGet('/news');
        self::assertSame(200, $listResult['status']);
        self::assertMatchesRegularExpression(
            '/<link rel="canonical" href="https?:\/\/[^"]+\/news">/',
            $listResult['body'],
        );
        self::assertStringContainsString('<script type="application/ld+json">', $listResult['body']);

        $detailResult = $this->dispatchGet('/news/2026-12-07-yami-zenyasai-announcement');
        self::assertSame(200, $detailResult['status']);
        self::assertMatchesRegularExpression(
            '/<link rel="canonical" href="https?:\/\/[^"]+\/news\/2026-12-07-yami-zenyasai-announcement">/',
            $detailResult['body'],
        );
        self::assertStringContainsString('<script type="application/ld+json">', $detailResult['body']);
    }

    public function testGoogleSiteVerificationMetaTagFollowsEnvironmentVariable(): void
    {
        $originalGetenv = getenv('GOOGLE_SITE_VERIFICATION');
        $hadEnvKey = array_key_exists('GOOGLE_SITE_VERIFICATION', $_ENV);
        $originalEnv = $_ENV['GOOGLE_SITE_VERIFICATION'] ?? null;
        $hadServerKey = array_key_exists('GOOGLE_SITE_VERIFICATION', $_SERVER);
        $originalServer = $_SERVER['GOOGLE_SITE_VERIFICATION'] ?? null;

        try {
            putenv('GOOGLE_SITE_VERIFICATION');
            unset($_ENV['GOOGLE_SITE_VERIFICATION'], $_SERVER['GOOGLE_SITE_VERIFICATION']);

            $withoutToken = $this->dispatchGet('/');
            self::assertStringNotContainsString('name="google-site-verification"', $withoutToken['body']);

            putenv('GOOGLE_SITE_VERIFICATION=test-verification-token');

            $homeWithToken = $this->dispatchGet('/');
            self::assertStringContainsString(
                '<meta name="google-site-verification" content="test-verification-token">',
                $homeWithToken['body'],
            );

            $newsListWithToken = $this->dispatchGet('/news');
            self::assertStringContainsString(
                '<meta name="google-site-verification" content="test-verification-token">',
                $newsListWithToken['body'],
            );

            $newsDetailWithToken = $this->dispatchGet('/news/2026-12-07-yami-zenyasai-announcement');
            self::assertStringContainsString(
                '<meta name="google-site-verification" content="test-verification-token">',
                $newsDetailWithToken['body'],
            );
        } finally {
            if ($originalGetenv === false) {
                putenv('GOOGLE_SITE_VERIFICATION');
            } else {
                putenv('GOOGLE_SITE_VERIFICATION=' . $originalGetenv);
            }

            if ($hadEnvKey) {
                $_ENV['GOOGLE_SITE_VERIFICATION'] = $originalEnv;
            } else {
                unset($_ENV['GOOGLE_SITE_VERIFICATION']);
            }

            if ($hadServerKey) {
                $_SERVER['GOOGLE_SITE_VERIFICATION'] = $originalServer;
            } else {
                unset($_SERVER['GOOGLE_SITE_VERIFICATION']);
            }
        }
    }

    public function testUnmatchedRouteReturns404PageWithNoindex(): void
    {
        $result = $this->dispatchGet('/non-existent-page');

        self::assertSame(404, $result['status']);
        self::assertStringContainsString('<meta name="robots" content="noindex">', $result['body']);
        self::assertStringContainsString('お探しのページは削除されたか、URLが変更された可能性があります。', $result['body']);
    }

    /**
     * @return array{status: int, body: string}
     */
    private function dispatchGet(string $url): array
    {
        $app = AppFactory::create(
            rootDir: dirname(__DIR__, 2),
            devServerUrl: 'http://127.0.0.1:5173',
        );
        $app->set('flight.handle_errors', false);

        $app->request()->url = $url;
        $app->request()->method = 'GET';

        ob_start();
        $app->start();
        $body = (string) ob_get_clean();

        $status = $app->response()->status();
        self::assertIsInt($status);

        return [
            'status' => $status,
            'body' => $body,
        ];
    }
}
