<?php

declare(strict_types=1);

namespace App\Domain;

use InvalidArgumentException;

/**
 * @phpstan-import-type SocialLinkArray from SocialLink
 * @phpstan-import-type TechStackItemArray from TechStackItem
 * @phpstan-import-type OfficialConferenceArray from OfficialConference
 * @phpstan-import-type PhotoGalleryConfigArray from PhotoGalleryConfig
 * @phpstan-type SiteConfigArray array{
 *     name: string,
 *     baseUrl: string,
 *     tagline: string,
 *     description: string,
 *     contactFormUrl: string,
 *     hashtag: string,
 *     relatedHashtags: list<string>,
 *     socialLinks: list<SocialLinkArray>,
 *     techStack: list<TechStackItemArray>,
 *     disclaimer: string,
 *     officialConference: OfficialConferenceArray|null,
 *     photoGallery: PhotoGalleryConfigArray|null
 * }
 */
final readonly class SiteConfig
{
    /**
     * @param list<string> $relatedHashtags
     * @param list<SocialLink> $socialLinks
     * @param list<TechStackItem> $techStack
     */
    public function __construct(
        public string $name,
        public string $tagline,
        public string $description,
        public string $contactFormUrl,
        public string $hashtag,
        public array $relatedHashtags,
        public array $socialLinks,
        public array $techStack,
        public string $disclaimer,
        public ?OfficialConference $officialConference = null,
        public ?PhotoGalleryConfig $photoGallery = null,
        public string $baseUrl = '',
    ) {
        if ($name === '' || $description === '') {
            throw new InvalidArgumentException('Site name and description are required.');
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $rawHashtags = $data['relatedHashtags'] ?? [];
        if (!is_array($rawHashtags)) {
            throw new InvalidArgumentException('relatedHashtags must be an array.');
        }
        $relatedHashtags = [];
        foreach ($rawHashtags as $tag) {
            if (!is_string($tag)) {
                throw new InvalidArgumentException('Each relatedHashtag must be a string.');
            }
            $relatedHashtags[] = $tag;
        }

        $rawSocialLinks = $data['socialLinks'] ?? [];
        if (!is_array($rawSocialLinks)) {
            throw new InvalidArgumentException('socialLinks must be an array.');
        }
        $socialLinks = [];
        foreach ($rawSocialLinks as $link) {
            if (!is_array($link)) {
                throw new InvalidArgumentException('Each socialLink must be an object.');
            }
            $socialLinks[] = new SocialLink(
                label: self::requireString($link, 'label'),
                url: self::requireString($link, 'url'),
            );
        }

        $rawTechStack = $data['techStack'] ?? [];
        if (!is_array($rawTechStack)) {
            throw new InvalidArgumentException('techStack must be an array.');
        }
        $techStack = [];
        foreach ($rawTechStack as $item) {
            if (!is_array($item)) {
                throw new InvalidArgumentException('Each techStack item must be an object.');
            }
            $techStack[] = new TechStackItem(
                name: self::requireString($item, 'name'),
                url: self::requireString($item, 'url'),
            );
        }

        $officialConference = null;
        if (isset($data['officialConference'])) {
            if (!is_array($data['officialConference'])) {
                throw new InvalidArgumentException('officialConference must be an object.');
            }
            /** @var array<string, mixed> $rawOfficial */
            $rawOfficial = $data['officialConference'];
            $officialConference = OfficialConference::fromArray($rawOfficial);
        }

        $photoGallery = null;
        if (isset($data['photoGallery'])) {
            if (!is_array($data['photoGallery'])) {
                throw new InvalidArgumentException('photoGallery must be an object.');
            }
            /** @var array<string, mixed> $rawGallery */
            $rawGallery = $data['photoGallery'];
            $photoGallery = PhotoGalleryConfig::fromArray($rawGallery);
        }

        $baseUrl = '';
        if (isset($data['baseUrl'])) {
            if (!is_string($data['baseUrl'])) {
                throw new InvalidArgumentException('SiteConfig field "baseUrl" must be a string.');
            }
            $baseUrl = rtrim($data['baseUrl'], '/');
        }

        return new self(
            name: self::requireString($data, 'name'),
            tagline: self::requireString($data, 'tagline'),
            description: self::requireString($data, 'description'),
            contactFormUrl: self::requireString($data, 'contactFormUrl'),
            hashtag: self::requireString($data, 'hashtag'),
            relatedHashtags: $relatedHashtags,
            socialLinks: $socialLinks,
            techStack: $techStack,
            disclaimer: self::requireString($data, 'disclaimer'),
            officialConference: $officialConference,
            photoGallery: $photoGallery,
            baseUrl: $baseUrl,
        );
    }

    /**
     * @return SiteConfigArray
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'baseUrl' => $this->baseUrl,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'contactFormUrl' => $this->contactFormUrl,
            'hashtag' => $this->hashtag,
            'relatedHashtags' => $this->relatedHashtags,
            'socialLinks' => array_map(
                static fn (SocialLink $link): array => $link->toArray(),
                $this->socialLinks,
            ),
            'techStack' => array_map(
                static fn (TechStackItem $item): array => $item->toArray(),
                $this->techStack,
            ),
            'disclaimer' => $this->disclaimer,
            'officialConference' => $this->officialConference?->toArray(),
            'photoGallery' => $this->photoGallery?->toArray(),
        ];
    }

    /**
     * @param array<mixed> $data
     */
    private static function requireString(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('SiteConfig field "%s" must be a string.', $key));
        }

        return $value;
    }
}
