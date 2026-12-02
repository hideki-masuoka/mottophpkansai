<?php

declare(strict_types=1);

namespace Tests\Application;

use App\Application\HomePageService;
use App\Domain\Event;
use App\Domain\EventRepositoryInterface;
use App\Domain\SiteConfig;
use App\Domain\SiteConfigRepositoryInterface;
use App\Domain\SocialLink;
use App\Domain\TechStackItem;
use PHPUnit\Framework\TestCase;

final class HomePageServiceTest extends TestCase
{
    public function testGroupsAndSortsUpcomingAscendingAndPastDescending(): void
    {
        $events = [
            Event::fromArray([
                'id' => 'u2',
                'title' => 'Upcoming Later',
                'status' => 'upcoming',
                'date' => '2027-01-17',
                'displayDate' => '2027年1月17日',
                'venue' => '京都',
                'area' => '京都',
                'summary' => 'later',
                'url' => 'https://connpass.com/event/2/',
                'tags' => ['京都'],
            ]),
            Event::fromArray([
                'id' => 'u1',
                'title' => 'Upcoming Earlier',
                'status' => 'upcoming',
                'date' => '2027-01-15',
                'displayDate' => '2027年1月15日',
                'venue' => '京都',
                'area' => '京都',
                'summary' => 'earlier',
                'url' => 'https://connpass.com/event/1/',
                'tags' => ['京都'],
            ]),
            Event::fromArray([
                'id' => 'p1',
                'title' => 'Past Older',
                'status' => 'past',
                'date' => '2024-02-10',
                'displayDate' => '2024年2月10日',
                'venue' => '大阪',
                'area' => '大阪',
                'summary' => 'older',
                'url' => 'https://connpass.com/event/3/',
                'tags' => ['大阪'],
            ]),
            Event::fromArray([
                'id' => 'p2',
                'title' => 'Past Newer',
                'status' => 'past',
                'date' => '2025-07-21',
                'displayDate' => '2025年7月21日',
                'venue' => '神戸',
                'area' => '神戸',
                'summary' => 'newer',
                'url' => 'https://connpass.com/event/4/',
                'tags' => ['神戸'],
            ]),
        ];

        $eventRepo = new class ($events) implements EventRepositoryInterface {
            /** @param list<Event> $events */
            public function __construct(private readonly array $events) {}

            public function findAll(): array
            {
                return $this->events;
            }
        };

        $siteRepo = new class implements SiteConfigRepositoryInterface {
            public function get(): SiteConfig
            {
                return new SiteConfig(
                    name: 'mottophpkansai',
                    tagline: 'Tagline',
                    description: 'Description',
                    contactFormUrl: 'https://forms.gle/example',
                    hashtag: '#mottophpkansai',
                    relatedHashtags: ['#phpkansai'],
                    socialLinks: [new SocialLink('X', 'https://x.com/')],
                    techStack: [
                        new TechStackItem('PHP', 'https://www.php.net/'),
                        new TechStackItem('Flight PHP', 'https://docs.flightphp.com/'),
                    ],
                    disclaimer: 'Disclaimer',
                );
            }
        };

        $service = new HomePageService($eventRepo, $siteRepo, phpVersion: '8.6');
        $payload = $service->buildPayload();

        self::assertSame('mottophpkansai', $payload['site']['name']);
        self::assertSame(['u1', 'u2'], array_column($payload['upcomingEvents'], 'id'));
        self::assertSame(['p2', 'p1'], array_column($payload['pastEvents'], 'id'));
        self::assertSame('PHP 8.6', $payload['site']['techStack'][0]['name']);
        self::assertSame('Flight PHP', $payload['site']['techStack'][1]['name']);
    }
}
