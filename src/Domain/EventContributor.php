<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type EventContributorArray array{
 *     name: string,
 *     url: ?string,
 *     iconUrl: ?string
 * }
 */
final readonly class EventContributor
{
    public function __construct(
        public string $name,
        public ?string $url = null,
        public ?string $iconUrl = null,
    ) {
        if ($name === '') {
            throw new InvalidArgumentException('EventContributor name must not be empty.');
        }

        if ($url !== null && !self::isValidHttpUrl($url)) {
            throw new InvalidArgumentException(sprintf('Invalid EventContributor URL: %s', $url));
        }

        if ($iconUrl !== null && !self::isValidIconUrl($iconUrl)) {
            throw new InvalidArgumentException(sprintf('Invalid EventContributor iconUrl: %s', $iconUrl));
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $name = $data['name'] ?? null;
        if (!is_string($name)) {
            throw new InvalidArgumentException('EventContributor field "name" must be a string.');
        }

        $url = self::optionalString($data, 'url');
        $iconUrl = self::optionalString($data, 'iconUrl');

        return new self(
            name: $name,
            url: $url,
            iconUrl: $iconUrl,
        );
    }

    /**
     * @return EventContributorArray
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'url' => $this->url,
            'iconUrl' => $this->iconUrl,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function optionalString(array $data, string $key): ?string
    {
        if (!array_key_exists($key, $data) || $data[$key] === null || $data[$key] === '') {
            return null;
        }

        if (!is_string($data[$key])) {
            throw new InvalidArgumentException(sprintf('EventContributor field "%s" must be a string or null.', $key));
        }

        return $data[$key];
    }

    private static function isValidHttpUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true);
    }

    private static function isValidIconUrl(string $iconUrl): bool
    {
        if (str_starts_with($iconUrl, '/')) {
            return !str_starts_with($iconUrl, '//') && !str_contains($iconUrl, '..');
        }

        return self::isValidHttpUrl($iconUrl);
    }
}
