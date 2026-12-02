<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\ViteAssetResolver;
use PHPUnit\Framework\TestCase;

final class ViteAssetResolverTest extends TestCase
{
    public function testResolvesDevServerAssetsWhenConfigured(): void
    {
        $resolver = new ViteAssetResolver(
            manifestPath: __DIR__ . '/missing-manifest.json',
            entryPoint: 'frontend/src/main.ts',
            devServerUrl: 'http://127.0.0.1:5173',
        );

        $tags = $resolver->renderTags();

        self::assertStringContainsString('http://127.0.0.1:5173/assets/@vite/client', $tags);
        self::assertStringContainsString('http://127.0.0.1:5173/assets/frontend/src/main.ts', $tags);
    }

    public function testResolvesBuiltAssetsFromManifest(): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'vite-manifest-');
        self::assertIsString($tmpFile);

        $manifest = [
            'frontend/src/main.ts' => [
                'file' => 'assets/main-abc123.js',
                'css' => ['assets/main-def456.css'],
                'isEntry' => true,
            ],
        ];
        file_put_contents($tmpFile, json_encode($manifest, JSON_THROW_ON_ERROR));

        try {
            $resolver = new ViteAssetResolver(
                manifestPath: $tmpFile,
                entryPoint: 'frontend/src/main.ts',
                devServerUrl: null,
            );

            $tags = $resolver->renderTags();

            self::assertStringContainsString('<link rel="stylesheet" href="/assets/assets/main-def456.css">', $tags);
            self::assertStringContainsString('<script type="module" src="/assets/assets/main-abc123.js"></script>', $tags);
        } finally {
            @unlink($tmpFile);
        }
    }
}
