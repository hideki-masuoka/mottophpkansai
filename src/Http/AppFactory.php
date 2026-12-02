<?php

declare(strict_types=1);

namespace App\Http;

use App\Application\HomePageService;
use App\Infrastructure\JsonEventRepository;
use App\Infrastructure\JsonSiteConfigRepository;
use App\Infrastructure\ViteAssetResolver;
use flight\Engine;

final class AppFactory
{
    public static function create(
        string $rootDir,
        ?string $devServerUrl = null,
    ): Engine {
        $app = new Engine();
        $app->set('flight.views.path', $rootDir . '/views');

        $eventRepo = new JsonEventRepository($rootDir . '/data/events.json');
        $siteRepo = new JsonSiteConfigRepository($rootDir . '/data/site.json');
        $homeService = new HomePageService($eventRepo, $siteRepo);

        $resolvedDevServer = $devServerUrl;
        if ($resolvedDevServer === null) {
            $envDevUrl = getenv('VITE_DEV_SERVER_URL');
            $resolvedDevServer = is_string($envDevUrl) && $envDevUrl !== '' ? $envDevUrl : null;
        }

        $assetResolver = new ViteAssetResolver(
            manifestPath: $rootDir . '/public/assets/.vite/manifest.json',
            entryPoint: 'frontend/src/main.ts',
            devServerUrl: $resolvedDevServer,
        );

        $app->route('GET /health', static function () use ($app): void {
            $app->response()->header('Cache-Control', 'no-store');
            $app->json(['status' => 'ok']);
        });

        $app->route('GET /', static function () use ($app, $homeService, $assetResolver): void {
            $payload = $homeService->buildPayload();
            $initialDataJson = json_encode(
                $payload,
                JSON_THROW_ON_ERROR
                | JSON_UNESCAPED_UNICODE
                | JSON_HEX_TAG
                | JSON_HEX_AMP
                | JSON_HEX_APOS
                | JSON_HEX_QUOT,
            );

            $response = $app->response();
            $response->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=600');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-Frame-Options', 'DENY');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

            $app->render('home', [
                'site' => $payload['site'],
                'upcomingEvents' => $payload['upcomingEvents'],
                'pastEvents' => $payload['pastEvents'],
                'initialDataJson' => $initialDataJson,
                'viteAssetTags' => $assetResolver->renderTags(),
            ]);
        });

        return $app;
    }
}
