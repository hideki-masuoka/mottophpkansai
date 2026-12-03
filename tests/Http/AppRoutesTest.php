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
}
