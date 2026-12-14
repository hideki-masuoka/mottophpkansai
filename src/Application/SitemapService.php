<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\ClockInterface;
use App\Domain\NewsItem;
use App\Domain\NewsRepositoryInterface;
use App\Infrastructure\SystemClock;

final readonly class SitemapService
{
    private const string SITEMAP_NAMESPACE = 'http://www.sitemaps.org/schemas/sitemap/0.9';

    private ClockInterface $clock;

    public function __construct(
        private NewsRepositoryInterface $news,
        ?ClockInterface $clock = null,
    ) {
        $this->clock = $clock ?? new SystemClock();
    }

    public function renderXml(string $baseUrl): string
    {
        $normalizedBaseUrl = rtrim($baseUrl, '/');
        $published = $this->findPublishedSortedDescending();
        $latestPublishedAt = $published !== [] ? $published[0]->publishedAt : null;

        $entries = [
            $this->buildUrlEntry($normalizedBaseUrl . '/', '1.0', $latestPublishedAt),
            $this->buildUrlEntry($normalizedBaseUrl . '/news', '0.8', $latestPublishedAt),
        ];

        foreach ($published as $item) {
            $entries[] = $this->buildUrlEntry(
                $normalizedBaseUrl . '/news/' . $item->slug,
                '0.7',
                $item->publishedAt,
            );
        }

        return sprintf(
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"%s\">\n%s\n</urlset>\n",
            self::SITEMAP_NAMESPACE,
            implode("\n", $entries),
        );
    }

    /**
     * @return list<NewsItem>
     */
    private function findPublishedSortedDescending(): array
    {
        $now = $this->clock->now();
        $published = array_values(array_filter(
            $this->news->findAll(),
            static fn (NewsItem $item): bool => $item->isPublishedAt($now),
        ));

        usort($published, [NewsItem::class, 'compareByPublishedAtDesc']);

        return $published;
    }

    private function buildUrlEntry(string $loc, string $priority, ?string $lastmod): string
    {
        $lines = [
            '  <url>',
            sprintf('    <loc>%s</loc>', $this->escapeXml($loc)),
        ];

        if ($lastmod !== null) {
            $lines[] = sprintf('    <lastmod>%s</lastmod>', $this->escapeXml($lastmod));
        }

        $lines[] = sprintf('    <priority>%s</priority>', $this->escapeXml($priority));
        $lines[] = '  </url>';

        return implode("\n", $lines);
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
