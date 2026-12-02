<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-type SocialLinkArray array{label: string, url: string}
 */
final readonly class SocialLink
{
    public function __construct(
        public string $label,
        public string $url,
    ) {
        if ($label === '') {
            throw new InvalidArgumentException('SocialLink label must not be empty.');
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (filter_var($url, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            throw new InvalidArgumentException(sprintf('Invalid SocialLink URL: %s', $url));
        }
    }

    /**
     * @return SocialLinkArray
     */
    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'url' => $this->url,
        ];
    }
}
