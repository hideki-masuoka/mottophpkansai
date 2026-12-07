<?php

declare(strict_types=1);

/**
 * @var array{
 *     name: string,
 *     disclaimer: string
 * } $site
 */

$e = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ページが見つかりません — <?= $e($site['name']) ?></title>
    <meta name="robots" content="noindex">
    <style>
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Noto Sans JP', sans-serif;
            color: #111827;
            background: #ffffff;
            line-height: 1.7;
        }
        main {
            max-width: 640px;
            margin: 5rem auto;
            padding: 0 1.25rem;
            text-align: center;
        }
        h1 { font-size: 1.75rem; margin-bottom: 0.75rem; }
        p { color: #4b5563; margin-bottom: 1.5rem; }
        .links { display: flex; justify-content: center; gap: 1.25rem; }
        a { color: #4f5b93; font-weight: 600; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <main>
        <h1>404 — ページが見つかりません</h1>
        <p>お探しのお知らせは削除されたか、まだ公開されていない可能性があります。</p>
        <div class="links">
            <a href="/news">お知らせ一覧へ</a>
            <a href="/">トップページへ</a>
        </div>
    </main>
</body>
</html>
