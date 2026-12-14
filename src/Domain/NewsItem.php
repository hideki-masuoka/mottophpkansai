<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;
use DateTimeInterface;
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
 *     hashtag: string|null,
 *     publishAt: string|null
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
        public ?string $publishAt = null,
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
        if ($publishAt !== null) {
            self::parsePublishAt($publishAt);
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

        $publishAt = null;
        if (isset($data['publishAt'])) {
            if (!is_string($data['publishAt'])) {
                throw new InvalidArgumentException('News field "publishAt" must be a string or null.');
            }
            $publishAt = $data['publishAt'] !== '' ? $data['publishAt'] : null;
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
            publishAt: $publishAt,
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
            'publishAt' => $this->publishAt,
        ];
    }

    public function effectivePublishAt(): DateTimeImmutable
    {
        if ($this->publishAt !== null) {
            return self::parsePublishAt($this->publishAt);
        }

        return new DateTimeImmutable($this->publishedAt . 'T00:00:00+09:00');
    }

    public function isPublishedAt(DateTimeImmutable $now): bool
    {
        return $this->status === NewsStatus::Published && $this->effectivePublishAt() <= $now;
    }

    public static function compareByPublishedAtDesc(self $a, self $b): int
    {
        $cmp = $b->effectivePublishAt() <=> $a->effectivePublishAt();
        if ($cmp !== 0) {
            return $cmp;
        }

        return strcmp($b->slug, $a->slug);
    }

    private static function parsePublishAt(string $publishAt): DateTimeImmutable
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/', $publishAt) !== 1) {
            throw new InvalidArgumentException(
                sprintf('Invalid publishAt format (expected ISO 8601 with timezone): %s', $publishAt),
            );
        }

        $parsed = DateTimeImmutable::createFromFormat(DateTimeInterface::ATOM, $publishAt);
        if ($parsed === false || $parsed->format('Y-m-d\TH:i:s') !== substr($publishAt, 0, 19)) {
            throw new InvalidArgumentException(sprintf('Invalid publishAt date/time: %s', $publishAt));
        }

        return $parsed;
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
