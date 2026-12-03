<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\GalleryPhoto;
use App\Domain\GalleryRepositoryInterface;
use JsonException;

final readonly class GoogleDriveGalleryRepository implements GalleryRepositoryInterface
{
    private const string DRIVE_FILES_ENDPOINT = 'https://www.googleapis.com/drive/v3/files';

    private string $cacheDir;

    public function __construct(
        private ?string $apiKey,
        private HttpClientInterface $httpClient,
        ?string $cacheDir = null,
        private int $listTtlSeconds = 600,
        private int $imageTtlSeconds = 3600,
    ) {
        $this->cacheDir = $cacheDir ?? (sys_get_temp_dir() . '/mottophpkansai-gallery');
    }

    /**
     * @return list<GalleryPhoto>
     */
    public function listPhotos(?string $folderId, int $limit = 12): array
    {
        if (!$this->isConfigured($folderId) || $limit < 1) {
            return [];
        }

        /** @var string $folderId */
        $cachePath = $this->cacheDir . '/list_' . hash('sha256', $folderId . ':' . $limit) . '.json';
        $cached = $this->readFreshCache($cachePath, $this->listTtlSeconds);
        if ($cached !== null) {
            return $this->hydratePhotos($cached);
        }

        $query = sprintf("'%s' in parents and mimeType contains 'image/' and trashed = false", $folderId);
        $url = self::DRIVE_FILES_ENDPOINT . '?' . http_build_query([
            'q' => $query,
            'orderBy' => 'createdTime desc',
            'pageSize' => $limit,
            'fields' => 'files(id,name,mimeType)',
            'supportsAllDrives' => 'true',
            'includeItemsFromAllDrives' => 'true',
            'key' => $this->apiKey,
        ]);

        $response = $this->httpClient->get($url);
        if ($response === null) {
            error_log('[GoogleDriveGalleryRepository] listPhotos: HTTP request failed.');
            return [];
        }
        if ($response['status'] !== 200) {
            error_log(sprintf(
                '[GoogleDriveGalleryRepository] listPhotos failed with HTTP %d: %s',
                $response['status'],
                substr($response['body'], 0, 300),
            ));
            return [];
        }

        try {
            $decoded = json_decode($response['body'], true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return [];
        }

        if (!is_array($decoded) || !isset($decoded['files']) || !is_array($decoded['files'])) {
            return [];
        }

        $records = [];
        foreach ($decoded['files'] as $file) {
            if (!is_array($file)) {
                continue;
            }
            $id = $file['id'] ?? null;
            $name = $file['name'] ?? null;
            $mimeType = $file['mimeType'] ?? null;
            if (!is_string($id) || !is_string($name) || !is_string($mimeType)) {
                continue;
            }
            if (!preg_match('/^[a-zA-Z0-9_-]+$/', $id) || !str_starts_with($mimeType, 'image/')) {
                continue;
            }
            $records[] = [
                'id' => $id,
                'name' => $name,
                'mimeType' => $mimeType,
            ];
        }

        $this->writeCache($cachePath, json_encode($records, JSON_THROW_ON_ERROR));

        return $this->mapRecordsToPhotos($records);
    }

    /**
     * @return array{content: string, mimeType: string}|null
     */
    public function fetchImageContent(?string $folderId, string $fileId): ?array
    {
        if (!$this->isConfigured($folderId) || !preg_match('/^[a-zA-Z0-9_-]+$/', $fileId)) {
            return null;
        }

        $allowedPhoto = null;
        foreach ($this->listPhotos($folderId) as $photo) {
            if ($photo->id === $fileId) {
                $allowedPhoto = $photo;
                break;
            }
        }

        if ($allowedPhoto === null) {
            return null;
        }

        $metaPath = $this->cacheDir . '/img_' . $fileId . '.meta';
        $dataPath = $this->cacheDir . '/img_' . $fileId . '.bin';
        $cachedMime = $this->readFreshCache($metaPath, $this->imageTtlSeconds);
        $cachedData = $this->readFreshCache($dataPath, $this->imageTtlSeconds);
        if ($cachedMime !== null && $cachedData !== null) {
            return [
                'content' => $cachedData,
                'mimeType' => $cachedMime,
            ];
        }

        $url = self::DRIVE_FILES_ENDPOINT . '/' . rawurlencode($fileId) . '?' . http_build_query([
            'alt' => 'media',
            'supportsAllDrives' => 'true',
            'key' => $this->apiKey,
        ]);

        $response = $this->httpClient->get($url, timeoutSeconds: 10);
        if ($response === null || $response['status'] !== 200 || $response['body'] === '') {
            error_log(sprintf(
                '[GoogleDriveGalleryRepository] fetchImageContent(%s) failed with status %s',
                $fileId,
                $response === null ? 'null' : (string) $response['status'],
            ));
            return null;
        }

        $mimeType = $response['contentType'] ?? $allowedPhoto->mimeType;
        if (!str_starts_with($mimeType, 'image/')) {
            return null;
        }

        $this->writeCache($metaPath, $mimeType);
        $this->writeCache($dataPath, $response['body']);

        return [
            'content' => $response['body'],
            'mimeType' => $mimeType,
        ];
    }

    private function isConfigured(?string $folderId): bool
    {
        return $folderId !== null
            && $folderId !== ''
            && preg_match('/^[a-zA-Z0-9_-]+$/', $folderId) === 1
            && $this->apiKey !== null
            && $this->apiKey !== '';
    }

    /**
     * @return list<GalleryPhoto>
     */
    private function hydratePhotos(string $json): array
    {
        try {
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return [];
        }

        if (!is_array($decoded)) {
            return [];
        }

        $records = [];
        foreach ($decoded as $item) {
            if (
                is_array($item)
                && is_string($item['id'] ?? null)
                && is_string($item['name'] ?? null)
                && is_string($item['mimeType'] ?? null)
            ) {
                $records[] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'mimeType' => $item['mimeType'],
                ];
            }
        }

        return $this->mapRecordsToPhotos($records);
    }

    /**
     * @param list<array{id: string, name: string, mimeType: string}> $records
     * @return list<GalleryPhoto>
     */
    private function mapRecordsToPhotos(array $records): array
    {
        return array_map(
            static fn (array $record): GalleryPhoto => new GalleryPhoto(
                id: $record['id'],
                name: $record['name'],
                mimeType: $record['mimeType'],
                imageUrl: '/api/gallery/image/' . rawurlencode($record['id']),
            ),
            $records,
        );
    }

    private function readFreshCache(string $path, int $ttlSeconds): ?string
    {
        if (!is_file($path)) {
            return null;
        }

        $mtime = filemtime($path);
        if ($mtime === false || (time() - $mtime) >= $ttlSeconds) {
            return null;
        }

        $content = file_get_contents($path);
        return is_string($content) ? $content : null;
    }

    private function writeCache(string $path, string $content): void
    {
        if (!is_dir($this->cacheDir)) {
            @mkdir($this->cacheDir, 0755, true);
        }

        if (is_dir($this->cacheDir)) {
            @file_put_contents($path, $content, LOCK_EX);
        }
    }
}
