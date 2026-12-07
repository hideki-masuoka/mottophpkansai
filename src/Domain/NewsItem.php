<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type NewsItemArray array{
 *     slug: string,
 *     title: string,
 *     publishedAt: string,
 *     category: string,
 *     status: string,
 *     summary: string,
 *     body: string,
 *     ogpImage: string,
 *     relatedEventId: string|null,
 *     hashtag: string|null
 * }
 */
final readonly class NewsItem
{
    public function __construct(
        public string $slug,
        public string $title,
        public string $publishedAt,
        public string $category,
        public NewsStatus $status,
        public string $summary,
        public string $body,
        public string $ogpImage,
        public ?string $relatedEventId = null,
        public ?string $hashtag = null,
    ) {
        if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid news slug: %s', $slug));
        }
        if ($title === '' || $summary === '' || $body === '') {
            throw new InvalidArgumentException('News title, summary, and body are required.');
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $publishedAt) !== 1) {
            throw new InvalidArgumentException(sprintf('Invalid publishedAt format (expected YYYY-MM-DD): %s', $publishedAt));
        }
        if ($category === '') {
            throw new InvalidArgumentException('News category is required.');
        }
        if ($ogpImage === '') {
            throw new InvalidArgumentException('News ogpImage is required.');
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $rawStatus = self::requireString($data, 'status');
        $status = NewsStatus::tryFrom($rawStatus);
        if ($status === null) {
            throw new InvalidArgumentException(sprintf('Invalid news status: %s', $rawStatus));
        }

        $relatedEventId = null;
        if (isset($data['relatedEventId'])) {
            if (!is_string($data['relatedEventId'])) {
                throw new InvalidArgumentException('News field "relatedEventId" must be a string or null.');
            }
            $relatedEventId = $data['relatedEventId'] !== '' ? $data['relatedEventId'] : null;
        }

        $hashtag = null;
        if (isset($data['hashtag'])) {
            if (!is_string($data['hashtag'])) {
                throw new InvalidArgumentException('News field "hashtag" must be a string or null.');
            }
            $hashtag = $data['hashtag'] !== '' ? $data['hashtag'] : null;
        }

        return new self(
            slug: self::requireString($data, 'slug'),
            title: self::requireString($data, 'title'),
            publishedAt: self::requireString($data, 'publishedAt'),
            category: self::requireString($data, 'category'),
            status: $status,
            summary: self::requireString($data, 'summary'),
            body: self::requireString($data, 'body'),
            ogpImage: self::requireString($data, 'ogpImage'),
            relatedEventId: $relatedEventId,
            hashtag: $hashtag,
        );
    }

    /**
     * @return NewsItemArray
     */
    public function toArray(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'publishedAt' => $this->publishedAt,
            'category' => $this->category,
            'status' => $this->status->value,
            'summary' => $this->summary,
            'body' => $this->body,
            'ogpImage' => $this->ogpImage,
            'relatedEventId' => $this->relatedEventId,
            'hashtag' => $this->hashtag,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    private static function requireString(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('News field "%s" must be a string.', $key));
        }

        return $value;
    }
}
