<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type OfficialConferenceArray array{
 *     title: string,
 *     date: string,
 *     venue: string,
 *     summary: string,
 *     url: string
 * }
 */
final readonly class OfficialConference
{
    public function __construct(
        public string $title,
        public string $date,
        public string $venue,
        public string $summary,
        public string $url,
    ) {
        if ($title === '' || $date === '' || $venue === '' || $summary === '') {
            throw new InvalidArgumentException('OfficialConference fields must not be empty.');
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (filter_var($url, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException(sprintf('Invalid OfficialConference URL: %s', $url));
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: self::requireString($data, 'title'),
            date: self::requireString($data, 'date'),
            venue: self::requireString($data, 'venue'),
            summary: self::requireString($data, 'summary'),
            url: self::requireString($data, 'url'),
        );
    }

    /**
     * @return OfficialConferenceArray
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'date' => $this->date,
            'venue' => $this->venue,
            'summary' => $this->summary,
            'url' => $this->url,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    private static function requireString(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('OfficialConference field "%s" must be a string.', $key));
        }

        return $value;
    }
}
