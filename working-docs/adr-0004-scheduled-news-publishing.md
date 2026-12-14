# ADR-0004: お知らせ記事の時刻ベース予約公開（自動公開）の設計

- **日付**: 2026-12-15
- **ステータス**: 承認済

## 1. 背景と課題 (Context)
- [20261214告知計画（全体版）.md](./20261214告知計画（全体版）.md) に基づき、2026-12-14〜2027-01-17 にかけて全22件のお知らせを段階的に公開する必要がある。
- 従来の `data/news.json` は `status`（`published` / `draft`）と日付のみの `publishedAt`（`YYYY-MM-DD`）しか持たず、特定時刻（12:15 や 20:30 など）に合わせた自動公開ができなかった。
- 本番環境である Cloud Run（FrankenPHP Alpine）はデフォルトが UTC であるため、日本時間（JST / `+09:00`）を明示的に扱わないと公開タイミングが9時間ずれるリスクがある。

## 2. 決定事項 (Decision)
1. **オプショナルな `publishAt` フィールドの導入**:
   - `data/news.json` にオプショナルな `publishAt`（タイムゾーン付き ISO 8601 形式、例: `2026-12-15T12:00:00+09:00`）を追加する。
   - 既存の `publishedAt`（`YYYY-MM-DD`）は画面表示・JSON-LD・`sitemap.xml` の日付として維持し、後方互換性を保つ。
   - `publishAt` が省略された場合は `publishedAt` の JST `00:00:00+09:00` とみなす。
2. **ドメインロジックへの集約と `ClockInterface` 導入**:
   - `App\Domain\ClockInterface` と `App\Infrastructure\SystemClock`（デフォルト `Asia/Tokyo`）を導入し、Application 層および `AppFactory` へ DI する。
   - `NewsItem::isPublishedAt(DateTimeImmutable $now)` および `NewsItem::compareByPublishedAtDesc()` に公開判定と降順ソート（同日複数記事対応）を集約する。
3. **公開タイミングのオフセット**:
   - SNS 投稿予定時刻の **15分前** を `publishAt` に設定し、投稿前の OGP プレビュー確認および HTTP キャッシュ（`Cache-Control: max-age=300`）の反映余裕を確保する。

## 3. 検討した代替案 (Alternatives Considered)
- **代替案 A: GitHub Actions による定期デプロイで `status` を書き換える**
  - 不採用理由: 投稿時刻のたびにビルド・デプロイが走りコストと運用複雑性が増すため。
- **代替案 B: `publishedAt` 自体のフォーマットを日時文字列に変更する**
  - 不採用理由: 既存の PHP ビュー、Svelte コンポーネント、`StructuredDataBuilder`、`SitemapService` の表示・型定義への影響範囲が広がるため。

## 4. 影響とトレードオフ (Consequences)
- **メリット（Positive）**:
  - デプロイ不要で分単位の自動公開が可能になり、事前一括登録ができる。
  - `ClockInterface` により、境界値（1秒前 404 / 公開時刻 200）や UTC/JST 時差をユニットテストで決定論的に検証できる。
- **デメリット・リスク（Negative / Risks）**:
  - `Cache-Control: public, max-age=300` により、公開時刻直後は最大5分間のキャッシュが残る可能性がある（15分前公開により実運用上の影響を吸収する）。
- **フォローアップ**:
  - 動的情報（申込数・タイムテーブル・LT一覧）を含む記事は汎用文面で予約公開しつつ、確定後に `data/news.json` を更新して反映する。
