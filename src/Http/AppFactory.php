<?php

declare(strict_types=1);

namespace App\Http;

use App\Application\HomePageService;
use App\Application\NewsPageService;
use App\Application\SitemapService;
use App\Application\StructuredDataBuilder;
use App\Domain\ClockInterface;
use App\Domain\GalleryRepositoryInterface;
use App\Infrastructure\CommonMarkRenderer;
use App\Infrastructure\CurlHttpClient;
use App\Infrastructure\GoogleDriveGalleryRepository;
use App\Infrastructure\JsonEventRepository;
use App\Infrastructure\JsonNewsRepository;
use App\Infrastructure\JsonSiteConfigRepository;
use App\Infrastructure\SystemClock;
use App\Infrastructure\ViteAssetResolver;
use flight\Engine;

final class AppFactory
{
    public static function create(
        string $rootDir,
        ?string $devServerUrl = null,
        ?GalleryRepositoryInterface $galleryRepository = null,
        ?ClockInterface $clock = null,
    ): Engine {
        $app = new Engine();
        $app->set('flight.views.path', $rootDir . '/views');

        $eventRepo = new JsonEventRepository($rootDir . '/data/events.json');
        $siteRepo = new JsonSiteConfigRepository($rootDir . '/data/site.json');
        $newsRepo = new JsonNewsRepository($rootDir . '/data/news.json');

        $apiKey = self::resolveEnv('GOOGLE_DRIVE_API_KEY');
        $galleryRepo = $galleryRepository ?? new GoogleDriveGalleryRepository(
            apiKey: $apiKey,
            httpClient: new CurlHttpClient(),
        );

        $resolvedClock = $clock ?? new SystemClock();
        $homeService = new HomePageService($eventRepo, $siteRepo, gallery: $galleryRepo, news: $newsRepo, clock: $resolvedClock);
        $newsService = new NewsPageService($newsRepo, $eventRepo, $siteRepo, new CommonMarkRenderer(), $resolvedClock);
        $sitemapService = new SitemapService($newsRepo, $resolvedClock);
        $structuredDataBuilder = new StructuredDataBuilder();
        $baseUrl = rtrim(self::resolveEnv('SITE_BASE_URL') ?? $siteRepo->get()->baseUrl, '/');
        $googleSiteVerification = self::resolveEnv('GOOGLE_SITE_VERIFICATION');

        $resolvedDevServer = $devServerUrl ?? self::resolveEnv('VITE_DEV_SERVER_URL');

        $assetResolver = new ViteAssetResolver(
            manifestPath: $rootDir . '/public/assets/.vite/manifest.json',
            entryPoint: 'frontend/src/main.ts',
            devServerUrl: $resolvedDevServer,
        );

        $app->route('GET /health', static function () use ($app): void {
            $app->response()->header('Cache-Control', 'no-store');
            $app->json(['status' => 'ok']);
        });

        $app->route('GET /robots.txt', static function () use ($app, $baseUrl): void {
            $response = $app->response();
            $response->header('Content-Type', 'text/plain; charset=UTF-8');
            $response->header('Cache-Control', 'public, max-age=3600');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->write(
                "User-agent: *\n"
                . "Allow: /\n"
                . "Disallow: /api/\n"
                . "Disallow: /health\n\n"
                . "Sitemap: {$baseUrl}/sitemap.xml\n",
            );
        });

        $app->route('GET /sitemap.xml', static function () use ($app, $sitemapService, $baseUrl): void {
            $response = $app->response();
            $response->header('Content-Type', 'application/xml; charset=UTF-8');
            $response->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=600');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->write($sitemapService->renderXml($baseUrl));
        });

        $app->route('GET /api/gallery/image/@id', static function (string $id) use ($app, $siteRepo, $galleryRepo): void {
            $folderId = $siteRepo->get()->photoGallery?->driveFolderId;
            $image = $galleryRepo->fetchImageContent($folderId, $id);
            if ($image === null) {
                $app->response()->status(404);
                $app->json(['error' => 'Not found']);
                return;
            }

            $response = $app->response();
            $response->header('Content-Type', $image['mimeType']);
            $response->header('Cache-Control', 'public, max-age=3600, stale-while-revalidate=7200');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->write($image['content']);
        });

        $app->route('GET /news', static function () use ($app, $newsService, $structuredDataBuilder, $baseUrl, $googleSiteVerification): void {
            $payload = $newsService->buildListPayload($baseUrl);

            $response = $app->response();
            $response->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=600');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-Frame-Options', 'DENY');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

            $app->render('news_list', [
                ...$payload,
                'jsonLd' => $structuredDataBuilder->buildNewsListJsonLd($payload['site'], $baseUrl),
                'googleSiteVerification' => $googleSiteVerification,
            ]);
        });

        $app->route('GET /news/@slug', static function (string $slug) use ($app, $newsService, $structuredDataBuilder, $baseUrl, $googleSiteVerification): void {
            $payload = $newsService->buildDetailPayload($slug, $baseUrl);
            if ($payload === null) {
                $app->notFound();
                return;
            }

            $response = $app->response();
            $response->header('Cache-Control', 'public, max-age=300, stale-while-revalidate=600');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-Frame-Options', 'DENY');
            $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

            $app->render('news_detail', [
                ...$payload,
                'jsonLd' => $structuredDataBuilder->buildNewsDetailJsonLd(
                    $payload['site'],
                    $payload['newsItem'],
                    $payload['ogp'],
                    $baseUrl,
                ),
                'googleSiteVerification' => $googleSiteVerification,
            ]);
        });

        $app->route('GET /', static function () use ($app, $homeService, $assetResolver, $structuredDataBuilder, $baseUrl, $googleSiteVerification): void {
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
                'latestNews' => $payload['latestNews'],
                'baseUrl' => $baseUrl,
                'jsonLd' => $structuredDataBuilder->buildHomeJsonLd(
                    $payload['site'],
                    $payload['upcomingEvents'],
                    $baseUrl,
                ),
                'googleSiteVerification' => $googleSiteVerification,
                'initialDataJson' => $initialDataJson,
                'viteAssetTags' => $assetResolver->renderTags(),
            ]);
        });

        $app->map('notFound', static function () use ($app, $siteRepo): void {
            $response = $app->response();
            $response->status(404);
            $response->header('Cache-Control', 'no-store');
            $response->header('X-Content-Type-Options', 'nosniff');
            $response->header('X-Frame-Options', 'DENY');
            $app->render('not_found', [
                'site' => $siteRepo->get()->toArray(),
            ]);
        });

        return $app;
    }

    private static function resolveEnv(string $name): ?string
    {
        $value = getenv($name);
        if (is_string($value) && $value !== '') {
            return $value;
        }

        $envVal = $_ENV[$name] ?? $_SERVER[$name] ?? null;
        return is_string($envVal) && $envVal !== '' ? $envVal : null;
    }
}
