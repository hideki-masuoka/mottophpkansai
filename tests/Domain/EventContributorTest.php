<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\EventContributor;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class EventContributorTest extends TestCase
{
    public function testFromArrayWithExternalUrlAndLocalIcon(): void
    {
        $contributor = EventContributor::fromArray([
            'name' => 'Example Corp',
            'url' => 'https://example.com/',
            'iconUrl' => '/images/sponsors/example.png',
        ]);

        self::assertSame('Example Corp', $contributor->name);
        self::assertSame('https://example.com/', $contributor->url);
        self::assertSame('/images/sponsors/example.png', $contributor->iconUrl);
        self::assertSame([
            'name' => 'Example Corp',
            'url' => 'https://example.com/',
            'iconUrl' => '/images/sponsors/example.png',
        ], $contributor->toArray());
    }

    public function testFromArrayAllowsOptionalUrlAndIconUrl(): void
    {
        $contributor = EventContributor::fromArray([
            'name' => 'Kansai PHPer',
        ]);

        self::assertSame('Kansai PHPer', $contributor->name);
        self::assertNull($contributor->url);
        self::assertNull($contributor->iconUrl);
    }

    public function testFromArrayAllowsExternalHttpsIconUrl(): void
    {
        $contributor = EventContributor::fromArray([
            'name' => 'GitHub User',
            'iconUrl' => 'https://avatars.githubusercontent.com/u/1?v=4',
        ]);

        self::assertSame('https://avatars.githubusercontent.com/u/1?v=4', $contributor->iconUrl);
    }

    public function testFromArrayRejectsInvalidUrlScheme(): void
    {
        $this->expectException(InvalidArgumentException::class);

        EventContributor::fromArray([
            'name' => 'Bad Link',
            'url' => 'javascript:alert(1)',
        ]);
    }

    public function testFromArrayRejectsInvalidIconUrl(): void
    {
        $this->expectException(InvalidArgumentException::class);

        EventContributor::fromArray([
            'name' => 'Bad Icon',
            'iconUrl' => 'data:image/svg+xml,<svg/>',
        ]);
    }

    public function testFromArrayRejectsProtocolRelativeIconUrl(): void
    {
        $this->expectException(InvalidArgumentException::class);

        EventContributor::fromArray([
            'name' => 'Protocol Relative',
            'iconUrl' => '//evil.example.com/icon.png',
        ]);
    }
}
