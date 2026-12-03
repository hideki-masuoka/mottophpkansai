<?php

declare(strict_types=1);

namespace Tests\Domain;

use App\Domain\Event;
use App\Domain\EventStatus;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class EventTest extends TestCase
{
    public function testFromArrayCreatesValidEvent(): void
    {
        $event = Event::fromArray([
            'id' => '414496',
            'title' => '非公式闇前夜祭->PHPカンファレンス関西2026',
            'status' => 'upcoming',
            'date' => '2027-01-15',
            'displayDate' => '2027年1月15日(金) 18:30〜',
            'venue' => 'キャンパスプラザ京都',
            'area' => '京都',
            'summary' => '非公式前夜祭です。',
            'url' => 'https://phphiunkaku.connpass.com/event/414496/',
            'tags' => ['前夜祭', '京都'],
        ]);

        self::assertSame('414496', $event->id);
        self::assertSame(EventStatus::Upcoming, $event->status);
        self::assertSame(['前夜祭', '京都'], $event->tags);
        self::assertSame([], $event->sponsors);
        self::assertSame([], $event->supporters);
        self::assertSame('upcoming', $event->toArray()['status']);
    }

    public function testFromArrayParsesSponsorsAndSupporters(): void
    {
        $event = Event::fromArray([
            'id' => '414496',
            'title' => '非公式闇前夜祭->PHPカンファレンス関西2026',
            'status' => 'upcoming',
            'date' => '2027-01-15',
            'displayDate' => '2027年1月15日(金) 18:30〜',
            'venue' => 'キャンパスプラザ京都',
            'area' => '京都',
            'summary' => '非公式前夜祭です。',
            'url' => 'https://phphiunkaku.connpass.com/event/414496/',
            'tags' => ['前夜祭'],
            'sponsors' => [
                [
                    'name' => 'Sponsor Inc.',
                    'url' => 'https://sponsor.example.com/',
                    'iconUrl' => '/images/sponsors/sponsor.png',
                ],
            ],
            'supporters' => [
                [
                    'name' => 'Supporter A',
                    'url' => 'https://x.com/supporter_a',
                ],
            ],
        ]);

        self::assertCount(1, $event->sponsors);
        self::assertCount(1, $event->supporters);
        self::assertSame('Sponsor Inc.', $event->toArray()['sponsors'][0]['name']);
        self::assertSame('Supporter A', $event->toArray()['supporters'][0]['name']);
        self::assertNull($event->toArray()['supporters'][0]['iconUrl']);
    }

    public function testFromArrayRejectsInvalidUrl(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Event::fromArray([
            'id' => '1',
            'title' => 'Invalid Event',
            'status' => 'upcoming',
            'date' => '2027-01-15',
            'displayDate' => '2027年1月15日',
            'venue' => '京都',
            'area' => '京都',
            'summary' => '概要',
            'url' => 'javascript:alert(1)',
            'tags' => [],
        ]);
    }

    public function testFromArrayRejectsInvalidStatus(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Event::fromArray([
            'id' => '1',
            'title' => 'Invalid Status Event',
            'status' => 'cancelled',
            'date' => '2027-01-15',
            'displayDate' => '2027年1月15日',
            'venue' => '京都',
            'area' => '京都',
            'summary' => '概要',
            'url' => 'https://connpass.com/event/1/',
            'tags' => [],
        ]);
    }
}
