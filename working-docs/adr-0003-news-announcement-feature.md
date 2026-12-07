# ADR-0003: お知らせ（告知ページ）機能およびページ別 OGP の設計

- **日付**: 2026-12-07
- **ステータス**: 承認済

## 1. 背景と課題 (Context)
- `mottophpkansai` サイトではこれまでイベント告知を connpass と SNS のみで行っており、SNS 共有時に詳細や意図が伝わりきらない課題があった。
- サイト内に個別のお知らせページを設け、ページごとに専用の OGP メタタグと OGP 画像（1200×630、本文テキスト入り）を出力することで SNS での視認性と共有しやすさを高める必要がある。
- 既存のアーキテクチャは PHP 8.5+ (FlightPHP) + Svelte 5 + Vite + FrankenPHP (Cloud Run) であり、イベントやサイト設定は `data/*.json` で Git 管理されている。

## 2. 決定事項 (Decision)
1. **データ管理**: `data/news.json` に全お知らせを配列で管理し、既存の `data/events.json`・`JsonEventRepository` と同じパターン（`NewsItem` / `NewsStatus` / `NewsRepositoryInterface` / `JsonNewsRepository`）で実装する。
2. **公開制御**: `status`（`published` / `draft`）で公開状態を制御する。`draft` はトップ・一覧から除外し、個別 URL へのアクセスは 404 を返す。
3. **OGP 画像の配信**: 静的画像（1200×630 PNG）を `public/images/ogp/` に配置し、`data/news.json` の `ogpImage` フィールドから参照する。
4. **URL 構造と導線**:
   - `/news`（お知らせ一覧ページ）
   - `/news/{slug}`（お知らせ個別ページ）
   - トップページ（Svelte）に「最新のお知らせ」セクションおよびヘッダーナビへの「お知らせ」リンクを追加する。
5. **描画方式**:
   - `/news` および `/news/{slug}` は **PHP テンプレート（SSR）** のみで描画し、Svelte は使用しない。
   - ページ固有の OGP メタタグ（`og:title`, `og:description`, `og:url`, `og:image`, `twitter:card=summary_large_image`）をサーバーサイドで `<head>` に直接出力する。
6. **Markdown 変換**: Composer で `league/commonmark` を導入し、安全な設定（`html_input => 'strip'`, `allow_unsafe_links => false`）で本文を HTML 変換する。
7. **OGP 絶対 URL**: `data/site.json` に `baseUrl` を定義し、環境変数 `SITE_BASE_URL` が設定されている場合はそちらで上書きする。

## 3. 検討した代替案 (Alternatives Considered)
- **代替案 A: `data/news/*.md`（Frontmatter + Markdown ファイル）で1記事1ファイル管理**
  - 不採用理由: 既存の `data/events.json` / `data/site.json` との一貫性を優先し、Frontmatter パーサーの追加を避けるため。
- **代替案 B: OGP 画像のビルド時生成 / PHP 動的生成**
  - 不採用理由: コンテナへの Noto Sans CJK フォント同梱やレイアウト調整の保守コストが高く、作例画像をそのまま配置できる静的画像方式の方がシンプルかつ確実であるため。
- **代替案 C: `/news` 系ページも Svelte で描画**
  - 不採用理由: 記事閲覧ページはインタラクティブな状態管理が不要であり、PHP テンプレート（SSR）のみで描画する方がシンプルで軽量であるため。

## 4. 影響とトレードオフ (Consequences)
- **メリット（Positive）**:
  - 既存のクリーンアーキテクチャおよび JSON ベースのデータ管理と高い一貫性を保てる。
  - PHP SSR により SNS クローラーへの OGP 出力と SEO が確実かつ高速に動作する。
  - `league/commonmark` により安全にリッチな Markdown 表現が可能になる。
- **デメリット・リスク（Negative / Risks）**:
  - お知らせ記事が大量に増えた場合、`data/news.json` のサイズが大きくなる（現時点の告知スケジュール規模では問題ない）。
  - OGP 画像は記事追加時に静的ファイルとして別途用意・配置する必要がある。
- **フォローアップ**:
  - 初期コンテンツ3件（開催告知 / LTエントリー募集 / 開催支援枠 募集中）を登録し、X（Twitter）のカードプレビュー等で OGP 表示を確認する。
