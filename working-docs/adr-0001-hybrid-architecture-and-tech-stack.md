# ADR-0001: Flight PHP + Vite / Svelte 5 ハイブリッド構成と PHP 8.6 ターゲットの採用

- **日付**: 2026-12-03
- **ステータス**: 承認済

## 1. 背景と課題 (Context)
- 非公式コミュニティイベントサイト「mottophpkansai」を、Google Cloud Run 上で超低コスト・完全ステートレス・高速コールドスタートで運用する必要がある。
- 初期仕様書（`initial_spec.md`）ではバックエンドに Flight PHP + FrankenPHP を採用し、静的データ（JSON 等）を Git 管理する方針が示されている。
- 一方で、PHP バージョン記述の揺れ（PHP 8.6 vs Dockerfile の 8.3）の統一、フロントエンドへの Svelte 採用、および将来の Cloud Firestore 移行を見据えたデータアクセス設計と品質保証基盤の整備が課題となっていた。

## 2. 決定事項 (Decision)
1. **PHP 8.6 を基準ターゲットに統一する**
   - 本番コンテナイメージに `dunglas/frankenphp:1-php8.6-alpine` を採用する。
   - `composer.json` の PHP 要件は `>=8.5`（ローカル開発環境 PHP 8.5.12 と本番 PHP 8.6 の双方で動作可能）とし、PHPStan / PHPUnit で互換性と型安全性を担保する。
2. **Flight PHP + Vite / Svelte 5 ハイブリッド構成を採用する**
   - バックエンド（Flight PHP）は `/` で OGP・SEO メタタグ付きの HTML シェルと初期データ（`<script id="initial-data" type="application/json">`）を配信し、`/health` でヘルスチェック JSON を返す。
   - フロントエンドは Svelte 5 + TypeScript + Scoped CSS（CSS カスタムプロパティ活用）を採用し、Vite で `public/assets/` へビルドする。
   - 本番 `Dockerfile` はマルチステージビルド（Node.js ビルドステージ → FrankenPHP ランタイムステージ）とし、本番イメージに Node.js やソースを残さず軽量・高速起動を維持する。
3. **静的 JSON + リポジトリパターンによるデータ管理**
   - イベント情報を `data/events.json`、サイト設定（Google フォーム URL・SNS リンク等）を `data/site.json` で管理する。
   - `EventRepositoryInterface` / `SiteConfigRepositoryInterface` の抽象を定義し、`JsonEventRepository` / `JsonSiteConfigRepository` で実装することで、将来 Cloud Firestore 等へ切り替える際の変更範囲をインフラ層に局所化する。
4. **品質保証・テスト基盤をフル装備する**
   - バックエンド: PHPUnit + PHPStan
   - フロントエンド: Vitest + `@testing-library/svelte` + `svelte-check` + ESLint + Prettier

## 3. 検討した代替案 (Alternatives Considered)
- **代替案 A: PHP テンプレート + Vanilla CSS のみ**
  - 不採用理由: 依存は最小だが、イベントフィルタリングやコンポーネント単位の UI 開発・テストの拡張性において Svelte 5 に劣る。
- **代替案 B: Flight PHP を JSON API 専用にし Svelte SPA から非同期 fetch する**
  - 不採用理由: 初期表示に余分な HTTP ラウンドトリップが発生し、LCP やコールドスタート体感速度が悪化する。初期データを HTML に埋め込む方がシンプルで高速。
- **代替案 C: Flight PHP を外し SvelteKit (`adapter-static`) + FrankenPHP のみにする**
  - 不採用理由: `initial_spec.md` の技術要件（PHP / Flight PHP の採用）から逸脱し、将来的な Cloud Firestore 連携時のサーバーサイド拡張余地が狭まる。

## 4. 影響とトレードオフ (Consequences)
- **メリット（Positive）**:
  - SNS シェア時の OGP / SEO クローラー対応と、Svelte 5 による快適な UI 開発体験・テスト容易性を両立できる。
  - マルチステージビルドにより本番コンテナサイズと起動時間を最小化できる。
  - リポジトリパターンにより、静的 JSON から Firestore への移行コストが低い。
- **デメリット・リスク（Negative / Risks）**:
  - PHP（Composer）と Node.js（npm/Vite）の 2 つのツールチェーンを管理する必要がある。
  - ローカルの PHP（8.5）とコンテナの PHP（8.6）でマイナーバージョン差が 1 つあるため、Docker コンテナ上での結合検証を必ず行う必要がある。
- **フォローアップ**:
  - 将来的にイベント件数が増えた場合、ページネーションや詳細ページ（`/events/{slug}`）の追加を検討する。
  - CI/CD（GitHub Actions / Cloud Build）導入時に、PHPUnit / PHPStan / Vitest / svelte-check / ESLint を自動実行するパイプラインを構築する。
