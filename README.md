# mottophpkansai

PHPカンファレンス関西の来場者体験をさらに良くするための非公式コミュニティイベント公式サイトです。

## 技術スタック

- **Backend**: PHP 8.6 / Flight PHP 3 / FrankenPHP
- **Frontend**: Svelte 5 / TypeScript / Vite / Scoped CSS
- **Hosting**: Google Cloud Run（完全ステートレス・DB レス構成）
- **Data**: `data/events.json` / `data/site.json`（Git 管理）
- **Quality**: PHPUnit, PHPStan (Level 8), Vitest, Testing Library, svelte-check, ESLint, Prettier

## セットアップ

```bash
composer install
npm install
```

## ローカル開発（ハイブリッド運用）

### 1. ホットリロード付き開発（ローカル PHP + Vite dev server）

ターミナル 1（Vite HMR）:

```bash
npm run dev
```

ターミナル 2（Flight PHP）:

```bash
VITE_DEV_SERVER_URL=http://127.0.0.1:5173 composer dev
```

ブラウザで `http://127.0.0.1:8080` を開きます。

### 2. 本番相当コンテナ確認（Docker Compose + FrankenPHP / PHP 8.6）

```bash
docker compose up --build
```

ブラウザで `http://localhost:8080`（ヘルスチェック: `http://localhost:8080/health`）を開きます。

## テスト・静的解析・リンター

```bash
# バックエンド
composer test
composer analyse

# フロントエンド
npm test
npm run check
npm run lint
npm run format:check
npm run build
```

## イベント・サイト情報の更新方法

- **イベント追加・ステータス変更**: `data/events.json` を編集します（`status`: `"upcoming"` または `"past"`）。
- **スポンサー・開催支援者の掲載**: 各イベントに省略可能な `sponsors` / `supporters` 配列を追加します。ローカル画像は `public/images/` 配下に配置し、`/images/...` で指定できます（`iconUrl` 省略時は頭文字アバターが表示されます）。
  ```json
  "sponsors": [
    { "name": "Example Inc.", "url": "https://example.com/", "iconUrl": "/images/sponsors/example.png" }
  ],
  "supporters": [
    { "name": "PHPer Name", "url": "https://x.com/example", "iconUrl": "https://avatars.githubusercontent.com/u/1?v=4" }
  ]
  ```
- **Google フォーム URL・SNS リンク等の変更**: `data/site.json` を編集します。

## デプロイ（Google Cloud Run）

詳細は `working-docs/deploy-plan.md` を参照してください。

```bash
# ドライラン（品質チェック + コマンド確認）
GCP_PROJECT_ID=<YOUR_GCP_PROJECT_ID> ./scripts/deploy.sh --dry-run

# 本番デプロイ実行
GCP_PROJECT_ID=<YOUR_GCP_PROJECT_ID> ./scripts/deploy.sh
```
