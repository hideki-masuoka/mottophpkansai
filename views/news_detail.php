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
 * @var array{
 *     slug: string,
 *     title: string,
 *     publishedAt: string,
 *     category: string,
 *     summary: string,
 *     ogpImage: string,
 *     hashtag: string|null
 * } $newsItem
 * @var string $bodyHtml
 * @var array{
 *     id: string,
 *     title: string,
 *     displayDate: string,
 *     venue: string,
 *     url: string
 * }|null $relatedEvent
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
$hashtag = $newsItem['hashtag'] ?? $site['hashtag'];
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
            line-height: 1.75;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        .container { max-width: 780px; margin: 0 auto; padding: 0 1.25rem; }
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
        .nav a:hover { color: var(--color-primary); }
        main { padding: 2.5rem 0 4.5rem; }
        .breadcrumb {
            font-size: 0.85rem;
            color: var(--color-text-subtle);
            margin-bottom: 1.5rem;
        }
        .breadcrumb a { color: var(--color-primary); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .article-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            font-size: 0.85rem;
        }
        .article-date { font-family: var(--font-mono); color: var(--color-text-subtle); }
        .article-category {
            display: inline-block;
            padding: 0.14rem 0.65rem;
            border-radius: 9999px;
            background: var(--color-primary-light);
            color: var(--color-primary);
            font-weight: 600;
            font-size: 0.78rem;
        }
        h1 { margin: 0 0 1.5rem; font-size: clamp(1.4rem, 3vw, 1.9rem); line-height: 1.35; }
        .ogp-banner {
            width: 100%;
            height: auto;
            display: block;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .article-body { font-size: 1rem; color: var(--color-text); }
        .article-body h2 {
            margin: 2rem 0 0.75rem;
            font-size: 1.25rem;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid var(--color-border);
        }
        .article-body p { margin: 0 0 1rem; }
        .article-body ul { margin: 0 0 1.25rem; padding-left: 1.4rem; }
        .article-body li { margin-bottom: 0.35rem; }
        .article-body a { color: var(--color-primary); text-decoration: underline; }
        .article-body code {
            font-family: var(--font-mono);
            font-size: 0.9em;
            background: var(--color-primary-light);
            color: var(--color-primary-dark);
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
        }
        .related-event {
            margin-top: 2.25rem;
            padding: 1.25rem 1.5rem;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            background: var(--color-primary-light);
        }
        .related-event-label {
            font-family: var(--font-mono);
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--color-primary);
            margin: 0 0 0.35rem;
        }
        .related-event-title { margin: 0 0 0.35rem; font-size: 1.05rem; font-weight: 700; }
        .related-event-meta { margin: 0 0 0.9rem; font-size: 0.9rem; color: var(--color-text-muted); }
        .cta-button {
            display: inline-block;
            padding: 0.55rem 1.2rem;
            border-radius: 6px;
            background: var(--color-primary);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .cta-button:hover { background: var(--color-primary-dark); }
        .hashtag-bar {
            margin-top: 2rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            font-size: 0.9rem;
        }
        .hashtag-pill {
            display: inline-block;
            padding: 0.2rem 0.75rem;
            border-radius: 9999px;
            background: var(--color-primary);
            color: #ffffff;
            font-family: var(--font-mono);
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .back-link { color: var(--color-primary); text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
        .share-actions {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.65rem;
        }
        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.95rem;
            border-radius: 6px;
            font-family: var(--font-sans);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid var(--color-border);
            background: #ffffff;
            color: var(--color-text);
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .share-btn:hover {
            border-color: var(--color-primary);
            background: var(--color-primary-light);
            color: var(--color-primary-dark);
        }
        .share-btn-x {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }
        .share-btn-x:hover {
            background: #1f2937;
            border-color: #1f2937;
            color: #ffffff;
        }
        .share-btn-bluesky {
            background: #0285ff;
            border-color: #0285ff;
            color: #ffffff;
        }
        .share-btn-bluesky:hover {
            background: #006ce0;
            border-color: #006ce0;
            color: #ffffff;
        }
        .share-btn-facebook {
            background: #1877f2;
            border-color: #1877f2;
            color: #ffffff;
        }
        .share-btn-facebook:hover {
            background: #145dbf;
            border-color: #145dbf;
            color: #ffffff;
        }
        .share-btn-hatena {
            background: #00a4de;
            border-color: #00a4de;
            color: #ffffff;
        }
        .share-btn-hatena:hover {
            background: #0089ba;
            border-color: #0089ba;
            color: #ffffff;
        }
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
                <a href="/news">お知らせ</a>
            </nav>
        </div>
    </header>

    <main>
        <article class="container">
            <nav class="breadcrumb" aria-label="パンくずリスト">
                <a href="/">トップ</a> / <a href="/news">お知らせ</a>
            </nav>

            <div class="article-meta">
                <time class="article-date" datetime="<?= $e($newsItem['publishedAt']) ?>"><?= $e($newsItem['publishedAt']) ?></time>
                <span class="article-category"><?= $e($newsItem['category']) ?></span>
            </div>

            <h1><?= $e($newsItem['title']) ?></h1>

            <img
                src="<?= $e($newsItem['ogpImage']) ?>"
                alt="<?= $e($newsItem['title']) ?>"
                width="1200"
                height="630"
                class="ogp-banner"
            >

            <div class="article-body">
                <?= $bodyHtml ?>
            </div>

            <?php if ($relatedEvent !== null): ?>
                <section class="related-event" aria-label="関連イベント">
                    <p class="related-event-label">RELATED EVENT</p>
                    <h2 class="related-event-title"><?= $e($relatedEvent['title']) ?></h2>
                    <p class="related-event-meta">
                        <?= $e($relatedEvent['displayDate']) ?> / <?= $e($relatedEvent['venue']) ?>
                    </p>
                    <a href="<?= $e($relatedEvent['url']) ?>" target="_blank" rel="noopener noreferrer" class="cta-button">
                        connpass でイベント詳細を見る
                    </a>
                </section>
            <?php endif; ?>

            <div class="share-actions" aria-label="SNS共有">
                <?php
                $shareText = sprintf('%s %s', $newsItem['title'], $hashtag);
                $xIntentUrl = 'https://twitter.com/intent/tweet?text='
                    . rawurlencode($shareText)
                    . '&url='
                    . rawurlencode($ogp['url']);
                $bskyIntentUrl = 'https://bsky.app/intent/compose?text='
                    . rawurlencode($shareText . "\n" . $ogp['url']);
                $fbShareUrl = 'https://www.facebook.com/sharer/sharer.php?u='
                    . rawurlencode($ogp['url']);
                $hatenaUrl = 'https://b.hatena.ne.jp/entry/panel/?url='
                    . rawurlencode($ogp['url'])
                    . '&btitle='
                    . rawurlencode($newsItem['title']);
                ?>
                <a
                    href="<?= $e($xIntentUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="share-btn share-btn-x"
                >X でポスト</a>
                <a
                    href="<?= $e($bskyIntentUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="share-btn share-btn-bluesky"
                >Bluesky</a>
                <a
                    href="<?= $e($fbShareUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="share-btn share-btn-facebook"
                >Facebook</a>
                <a
                    href="<?= $e($hatenaUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="share-btn share-btn-hatena"
                >はてブ</a>
                <button
                    type="button"
                    class="share-btn"
                    id="web-share-btn"
                    data-share-title="<?= $e($newsItem['title']) ?>"
                    data-share-text="<?= $e($shareText) ?>"
                    data-share-url="<?= $e($ogp['url']) ?>"
                >共有</button>
                <button
                    type="button"
                    class="share-btn"
                    id="copy-link-btn"
                    data-copy-url="<?= $e($ogp['url']) ?>"
                >リンクをコピー</button>
            </div>

            <div class="hashtag-bar">
                <div>
                    ハッシュタグ:
                    <a
                        href="https://x.com/search?q=<?= rawurlencode($hashtag) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hashtag-pill"
                    ><?= $e($hashtag) ?></a>
                </div>
                <a href="/news" class="back-link">&larr; お知らせ一覧へ戻る</a>
            </div>
        </article>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p class="footer-disclaimer"><?= $e($site['disclaimer']) ?></p>
            <div class="footer-links">
                <a href="/">トップページ</a>
                <a href="/news">お知らせ一覧</a>
                <a href="<?= $e($site['contactFormUrl']) ?>" target="_blank" rel="noopener noreferrer">お問い合わせ</a>
            </div>
        </div>
    </footer>
    <script>
        (() => {
            const copyUrl = async (btn, url) => {
                if (!url || !navigator.clipboard) return;
                try {
                    await navigator.clipboard.writeText(url);
                    const original = btn.textContent;
                    btn.textContent = 'コピーしました';
                    setTimeout(() => {
                        btn.textContent = original;
                    }, 2000);
                } catch {
                    // ignore clipboard errors
                }
            };

            const copyBtn = document.getElementById('copy-link-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    copyUrl(copyBtn, copyBtn.getAttribute('data-copy-url'));
                });
            }

            const shareBtn = document.getElementById('web-share-btn');
            if (shareBtn) {
                shareBtn.addEventListener('click', async () => {
                    const title = shareBtn.getAttribute('data-share-title') ?? '';
                    const text = shareBtn.getAttribute('data-share-text') ?? '';
                    const url = shareBtn.getAttribute('data-share-url') ?? '';
                    if (navigator.share) {
                        try {
                            await navigator.share({ title, text, url });
                            return;
                        } catch (err) {
                            if (err instanceof Error && err.name === 'AbortError') return;
                        }
                    }
                    await copyUrl(shareBtn, url);
                });
            }
        })();
    </script>
</body>
</html>
