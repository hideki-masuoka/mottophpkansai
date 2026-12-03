<?php

declare(strict_types=1);

namespace Tests\Infrastructure;

use App\Infrastructure\GoogleDriveGalleryRepository;
use App\Infrastructure\HttpClientInterface;
use PHPUnit\Framework\TestCase;

final class GoogleDriveGalleryRepositoryTest extends TestCase
{
    private string $cacheDir;

    protected function setUp(): void
    {
        $this->cacheDir = sys_get_temp_dir() . '/mottophpkansai-test-' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        if (is_dir($this->cacheDir)) {
            $files = glob($this->cacheDir . '/*');
            if (is_array($files)) {
                foreach ($files as $file) {
                    @unlink($file);
                }
            }
            @rmdir($this->cacheDir);
        }
    }

    public function testReturnsEmptyListWhenUnconfigured(): void
    {
        $client = new class implements HttpClientInterface {
            public int $calls = 0;

            public function get(string $url, int $timeoutSeconds = 5): ?array
            {
                $this->calls++;
                return null;
            }
        };

        $repo = new GoogleDriveGalleryRepository(
            apiKey: null,
            httpClient: $client,
            cacheDir: $this->cacheDir,
        );

        self::assertSame([], $repo->listPhotos('folder123'));
        self::assertSame(0, $client->calls);

        $repoWithKey = new GoogleDriveGalleryRepository(
            apiKey: 'test-key',
            httpClient: $client,
            cacheDir: $this->cacheDir,
        );

        self::assertSame([], $repoWithKey->listPhotos(null));
        self::assertSame(0, $client->calls);
    }

    public function testListsPhotosAndCachesResult(): void
    {
        $client = new class implements HttpClientInterface {
            public int $calls = 0;

            /**
             * @return array{status: int, body: string, contentType: string|null}
             */
            public function get(string $url, int $timeoutSeconds = 5): array
            {
                $this->calls++;
                return [
                    'status' => 200,
                    'contentType' => 'application/json',
                    'body' => (string) json_encode([
                        'files' => [
                            ['id' => 'img_01', 'name' => 'venue.jpg', 'mimeType' => 'image/jpeg'],
                            ['id' => 'bad/id', 'name' => 'ignored.jpg', 'mimeType' => 'image/jpeg'],
                            ['id' => 'doc_01', 'name' => 'notes.pdf', 'mimeType' => 'application/pdf'],
                        ],
                    ]),
                ];
            }
        };

        $repo = new GoogleDriveGalleryRepository(
            apiKey: 'test-key',
            httpClient: $client,
            cacheDir: $this->cacheDir,
        );

        $photos = $repo->listPhotos('folder_abc');
        self::assertCount(1, $photos);
        self::assertSame('img_01', $photos[0]->id);
        self::assertSame('venue.jpg', $photos[0]->name);
        self::assertSame('/api/gallery/image/img_01', $photos[0]->imageUrl);
        self::assertSame(1, $client->calls);

        // Second call should hit cache
        $cachedPhotos = $repo->listPhotos('folder_abc');
        self::assertCount(1, $cachedPhotos);
        self::assertSame(1, $client->calls);
    }

    public function testFetchImageContentRejectsIdsOutsideFolder(): void
    {
        $client = new class implements HttpClientInterface {
            public int $mediaCalls = 0;

            /**
             * @return array{status: int, body: string, contentType: string|null}
             */
            public function get(string $url, int $timeoutSeconds = 5): array
            {
                if (str_contains($url, 'alt=media')) {
                    $this->mediaCalls++;
                    return [
                        'status' => 200,
                        'contentType' => 'image/jpeg',
                        'body' => 'JPEG_BINARY',
                    ];
                }

                return [
                    'status' => 200,
                    'contentType' => 'application/json',
                    'body' => (string) json_encode([
                        'files' => [
                            ['id' => 'allowed_1', 'name' => 'photo.jpg', 'mimeType' => 'image/jpeg'],
                        ],
                    ]),
                ];
            }
        };

        $repo = new GoogleDriveGalleryRepository(
            apiKey: 'test-key',
            httpClient: $client,
            cacheDir: $this->cacheDir,
        );

        self::assertNull($repo->fetchImageContent('folder_abc', 'other_file_id'));
        self::assertSame(0, $client->mediaCalls);

        $image = $repo->fetchImageContent('folder_abc', 'allowed_1');
        self::assertNotNull($image);
        self::assertSame('JPEG_BINARY', $image['content']);
        self::assertSame('image/jpeg', $image['mimeType']);
        self::assertSame(1, $client->mediaCalls);

        // Second fetch should hit image cache
        $cachedImage = $repo->fetchImageContent('folder_abc', 'allowed_1');
        self::assertNotNull($cachedImage);
        self::assertSame(1, $client->mediaCalls);
    }
}
