<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type TechStackItemArray array{name: string, url: string}
 */
final readonly class TechStackItem
{
    public function __construct(
        public string $name,
        public string $url,
    ) {
        if ($name === '') {
            throw new InvalidArgumentException('TechStackItem name must not be empty.');
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (filter_var($url, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException(sprintf('Invalid TechStackItem URL: %s', $url));
        }
    }

    /**
     * @return TechStackItemArray
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'url' => $this->url,
        ];
    }
}
