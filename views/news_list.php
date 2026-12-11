<?php

declare(strict_types=1);

/**
 * @var array{
 *     name: string,
 *     baseUrl: string,
 *     tagline: string,
 *     description: string,
 *     contactFormUrl: string,
 *     hashtag: string,
 *     disclaimer: string
 * } $site
 * @var list<array{
 *     slug: string,
 *     title: string,
 *     publishedAt: string,
 *     category: string,
 *     summary: string,
 *     ogpImage: string
 * }> $newsItems
 * @var array{
 *     type: string,
 *     title: string,
 *     description: string,
 *     url: string,
 *     image: string|null
 * } $ogp
 * @var string $jsonLd
 * @var string|null $googleSiteVerification
 */

$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($ogp['title']) ?></title>
    <meta name="description" content="<?= $e($ogp['description']) ?>">
    <meta name="theme-color" content="#4f5b93">
    <link rel="canonical" href="<?= $e($ogp['url']) ?>">
    <?php if ($googleSiteVerification !== null): ?>
        <meta name="google-site-verification" content="<?= $e($googleSiteVerification) ?>">
    <?php endif; ?>

    <!-- OGP / SNS -->
    <meta property="og:type" content="<?= $e($ogp['type']) ?>">
    <meta property="og:site_name" content="<?= $e($site['name']) ?>">
    <meta property="og:title" content="<?= $e($ogp['title']) ?>">
    <meta property="og:description" content="<?= $e($ogp['description']) ?>">
    <meta property="og:url" content="<?= $e($ogp['url']) ?>">
    <meta property="og:locale" content="ja_JP">
    <?php if ($ogp['image'] !== null): ?>
        <meta property="og:image" content="<?= $e($ogp['image']) ?>">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $e($ogp['title']) ?>">
    <meta name="twitter:description" content="<?= $e($ogp['description']) ?>">
    <?php if ($ogp['image'] !== null): ?>
        <meta name="twitter:image" content="<?= $e($ogp['image']) ?>">
    <?php endif; ?>

    <script type="application/ld+json"><?= $jsonLd ?></script>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%234f5b93'/%3E%3Ctext x='50%25' y='53%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='ui-monospace,SFMono-Regular,Menlo,monospace' font-weight='700' font-size='28'%3EM%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #4f5b93;
            --color-primary-dark: #3b4574;
            --color-primary-light: #f1f3f9;
            --color-bg: #ffffff;
            --color-surface-muted: #f7f7f8;
            --color-border: #e4e4e7;
            --color-text: #111827;
            --color-text-muted: #4b5563;
            --color-text-subtle: #6b7280;
            --font-sans: 'Inter', 'Noto Sans JP', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: var(--font-sans);
            color: var(--color-text);
            background: var(--color-bg);
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        .container { max-width: 880px; margin: 0 auto; padding: 0 1.25rem; }
        .site-header {
            border-bottom: 1px solid var(--color-border);
            background: rgba(255, 255, 255, 0.96);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            gap: 1rem;
        }
        .brand {
            font-family: var(--font-mono);
            font-weight: 700;
            font-size: 1rem;
            color: var(--color-primary);
            text-decoration: none;
        }
        .nav { display: flex; gap: 1.25rem; font-size: 0.9rem; }
        .nav a { text-decoration: none; color: var(--color-text-muted); font-weight: 500; }
        .nav a:hover, .nav a[aria-current="page"] { color: var(--color-primary); }
        main { padding: 3rem 0 4.5rem; }
        .page-kicker {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--color-primary);
            letter-spacing: 0.06em;
            margin: 0 0 0.4rem;
        }
        h1 { margin: 0 0 0.5rem; font-size: clamp(1.5rem, 3vw, 2rem); line-height: 1.3; }
        .lead { margin: 0 0 2.25rem; color: var(--color-text-muted); font-size: 0.95rem; }
        .news-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 1.25rem; }
        .news-card {
            border: 1px solid var(--color-border);
            border-radius: 8px;
            padding: 1.35rem 1.5rem;
            transition: border-color 0.15s ease;
        }
        .news-card:hover { border-color: var(--color-primary); }
        .news-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
            font-size: 0.82rem;
        }
        .news-date { font-family: var(--font-mono); color: var(--color-text-subtle); }
        .news-category {
            display: inline-block;
            padding: 0.12rem 0.6rem;
            border-radius: 9999px;
            background: var(--color-primary-light);
            color: var(--color-primary);
            font-weight: 600;
            font-size: 0.75rem;
        }
        .news-title { margin: 0 0 0.5rem; font-size: 1.15rem; line-height: 1.45; }
        .news-title a { text-decoration: none; }
        .news-title a:hover { color: var(--color-primary); text-decoration: underline; }
        .news-summary { margin: 0; color: var(--color-text-muted); font-size: 0.92rem; }
        .site-footer {
            border-top: 1px solid var(--color-border);
            background: var(--color-surface-muted);
            padding: 2rem 0;
            font-size: 0.85rem;
            color: var(--color-text-muted);
        }
        .footer-disclaimer { margin: 0 0 0.75rem; }
        .footer-links { display: flex; gap: 1.25rem; flex-wrap: wrap; }
        .footer-links a { color: var(--color-primary); text-decoration: none; }
        .footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand"><?= $e($site['name']) ?></a>
            <nav class="nav" aria-label="メインナビゲーション">
                <a href="/">トップ</a>
                <a href="/news" aria-current="page">お知らせ</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <p class="page-kicker">NEWS</p>
            <h1>お知らせ一覧</h1>
            <p class="lead"><?= $e($site['name']) ?> に関する最新の開催告知・募集情報をお届けします。</p>

            <?php if ($newsItems === []): ?>
                <p>現在公開中のお知らせはありません。</p>
            <?php else: ?>
                <ul class="news-list">
                    <?php foreach ($newsItems as $item): ?>
                        <li class="news-card">
                            <div class="news-meta">
                                <time class="news-date" datetime="<?= $e($item['publishedAt']) ?>"><?= $e($item['publishedAt']) ?></time>
                                <span class="news-category"><?= $e($item['category']) ?></span>
                            </div>
                            <h2 class="news-title">
                                <a href="/news/<?= $e($item['slug']) ?>"><?= $e($item['title']) ?></a>
                            </h2>
                            <p class="news-summary"><?= $e($item['summary']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p class="footer-disclaimer"><?= $e($site['disclaimer']) ?></p>
            <div class="footer-links">
                <a href="/">トップページへ戻る</a>
                <a href="<?= $e($site['contactFormUrl']) ?>" target="_blank" rel="noopener noreferrer">お問い合わせ</a>
            </div>
        </div>
    </footer>
</body>
</html>
