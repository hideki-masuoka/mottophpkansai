<?php

declare(strict_types=1);

/**
 * @var array{
 *     name: string,
 *     tagline: string,
 *     description: string,
 *     contactFormUrl: string,
 *     hashtag: string,
 *     relatedHashtags: list<string>,
 *     socialLinks: list<array{label: string, url: string}>,
 *     disclaimer: string
 * } $site
 * @var list<array{id: string, title: string, displayDate: string, venue: string, url: string}> $upcomingEvents
 * @var list<array{id: string, title: string, displayDate: string, venue: string, url: string}> $pastEvents
 * @var string $initialDataJson
 * @var string $viteAssetTags
 */

$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$pageTitle = sprintf('%s — %s', $site['name'], $site['tagline']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle) ?></title>
    <meta name="description" content="<?= $e($site['description']) ?>">
    <meta name="theme-color" content="#4f46e5">

    <!-- OGP / SNS -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= $e($site['name']) ?>">
    <meta property="og:title" content="<?= $e($pageTitle) ?>">
    <meta property="og:description" content="<?= $e($site['description']) ?>">
    <meta property="og:locale" content="ja_JP">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $e($site['description']) ?>">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%234f46e5'/%3E%3Cstop offset='100%25' stop-color='%23f97316'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='sans-serif' font-weight='800' font-size='26'%3EM%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div id="app"></div>

    <noscript>
        <main style="max-width: 720px; margin: 2rem auto; padding: 0 1rem; font-family: sans-serif; line-height: 1.7;">
            <h1><?= $e($site['name']) ?></h1>
            <p><?= $e($site['description']) ?></p>

            <h2>現在募集中のイベント</h2>
            <ul>
                <?php foreach ($upcomingEvents as $event): ?>
                    <li>
                        <a href="<?= $e($event['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= $e($event['title']) ?>
                        </a>
                        （<?= $e($event['displayDate']) ?> / <?= $e($event['venue']) ?>）
                    </li>
                <?php endforeach; ?>
            </ul>

            <h2>過去の開催イベント</h2>
            <ul>
                <?php foreach ($pastEvents as $event): ?>
                    <li>
                        <a href="<?= $e($event['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= $e($event['title']) ?>
                        </a>
                        （<?= $e($event['displayDate']) ?> / <?= $e($event['venue']) ?>）
                    </li>
                <?php endforeach; ?>
            </ul>

            <p>
                <a href="<?= $e($site['contactFormUrl']) ?>" target="_blank" rel="noopener noreferrer">
                    お問い合わせ（Googleフォーム）
                </a>
            </p>
        </main>
    </noscript>

    <script id="initial-data" type="application/json"><?= $initialDataJson ?></script>
    <?= $viteAssetTags . "\n" ?>
</body>
</html>
