<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-import-type EventContributorArray from EventContributor
 * @phpstan-type EventArray array{
 *     id: string,
 *     title: string,
 *     status: string,
 *     date: string,
 *     displayDate: string,
 *     venue: string,
 *     area: string,
 *     summary: string,
 *     url: string,
 *     tags: list<string>,
 *     sponsors: list<EventContributorArray>,
 *     supporters: list<EventContributorArray>
 * }
 */
final readonly class Event
{
    /**
     * @param list<string> $tags
     * @param list<EventContributor> $sponsors
     * @param list<EventContributor> $supporters
     */
    public function __construct(
        public string $id,
        public string $title,
        public EventStatus $status,
        public string $date,
        public string $displayDate,
        public string $venue,
        public string $area,
        public string $summary,
        public string $url,
        public array $tags,
        public array $sponsors = [],
        public array $supporters = [],
    ) {
        if ($id === '' || $title === '' || $date === '') {
            throw new InvalidArgumentException('Event id, title, and date are required.');
        }

        if (!self::isValidHttpUrl($url)) {
            throw new InvalidArgumentException(sprintf('Invalid event URL: %s', $url));
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $statusRaw = self::requireString($data, 'status');
        $status = EventStatus::tryFrom($statusRaw);
        if ($status === null) {
            throw new InvalidArgumentException(sprintf('Invalid event status: %s', $statusRaw));
        }

        $rawTags = $data['tags'] ?? [];
        if (!is_array($rawTags)) {
            throw new InvalidArgumentException('Event tags must be an array.');
        }

        $tags = [];
        foreach ($rawTags as $tag) {
            if (!is_string($tag)) {
                throw new InvalidArgumentException('Each event tag must be a string.');
            }
            $tags[] = $tag;
        }

        return new self(
            id: self::requireString($data, 'id'),
            title: self::requireString($data, 'title'),
            status: $status,
            date: self::requireString($data, 'date'),
            displayDate: self::requireString($data, 'displayDate'),
            venue: self::requireString($data, 'venue'),
            area: self::requireString($data, 'area'),
            summary: self::requireString($data, 'summary'),
            url: self::requireString($data, 'url'),
            tags: $tags,
            sponsors: self::parseContributors($data, 'sponsors'),
            supporters: self::parseContributors($data, 'supporters'),
        );
    }

    /**
     * @return EventArray
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'date' => $this->date,
            'displayDate' => $this->displayDate,
            'venue' => $this->venue,
            'area' => $this->area,
            'summary' => $this->summary,
            'url' => $this->url,
            'tags' => $this->tags,
            'sponsors' => array_map(
                static fn (EventContributor $item): array => $item->toArray(),
                $this->sponsors,
            ),
            'supporters' => array_map(
                static fn (EventContributor $item): array => $item->toArray(),
                $this->supporters,
            ),
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return list<EventContributor>
     */
    private static function parseContributors(array $data, string $key): array
    {
        $raw = $data[$key] ?? [];
        if (!is_array($raw)) {
            throw new InvalidArgumentException(sprintf('Event field "%s" must be an array.', $key));
        }

        $contributors = [];
        foreach ($raw as $item) {
            if (!is_array($item)) {
                throw new InvalidArgumentException(sprintf('Each entry in "%s" must be an object.', $key));
            }
            /** @var array<string, mixed> $item */
            $contributors[] = EventContributor::fromArray($item);
        }

        return $contributors;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function requireString(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Event field "%s" must be a string.', $key));
        }

        return $value;
    }

    private static function isValidHttpUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true);
    }
}
