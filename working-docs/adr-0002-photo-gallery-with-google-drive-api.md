# ADR-0002: フォトギャラリー機能における Google Drive API v3 + PHP プロキシ採用

- **日付**: 2026-12-03
- **ステータス**: 承認済

## 1. 背景と課題 (Context)
- 過去の開催の様子を収めた Google フォト共有アルバム（`https://photos.app.goo.gl/63Sg6zENjd1Yj4eN8`）を Web サイト内で有効活用したい。
- しかし、Google Photos Library API は 2025年3月31日をもって `photoslibrary.readonly` および `photoslibrary.sharing` スコープが廃止され、既存の共有アルバム内の写真を公式 API で自動取得することが不可能となった。
- 一方で、サイト全体のトーン（モダン・ミニマルな 1px 罫線ベース UI）に統一したフォトギャラリーを表示したいという要件がある。

## 2. 決定事項 (Decision)
- 共有用の写真ソースとして **Google ドライブの公開フォルダ** を併用し、PHP バックエンド経由で **Google Drive API v3 (`files.list` / `alt=media`)** を利用して画像一覧と画像バイナリを取得・キャッシュするアーキテクチャを採用する。
- 設定管理：
  - フォルダ ID（`driveFolderId`）およびフォールバック用の Google フォト共有 URL（`albumUrl`）は `data/site.json` で管理する。
  - API キーは環境変数 `GOOGLE_DRIVE_API_KEY` で注入する。
- セキュリティおよび可用性（フェイルセーフ）：
  - Google Drive API の `thumbnailLink` は期限付きかつ認可制約で 403/404 になるケースがあるため、PHP 側のプロキシエンドポイント（`GET /api/gallery/image/@id`）経由で配信し、`Cache-Control` ヘッダとローカルファイルキャッシュを付与する。
  - プロキシ対象は `listPhotos()` が返却した対象フォルダ内の画像 ID のみに限定し、オープンプロキシを防止する。
  - `driveFolderId` または `GOOGLE_DRIVE_API_KEY` が未設定・取得エラー時は空リストを返し、Google フォト共有アルバムへの案内リンクに自動フォールバックする。

## 3. 検討した代替案 (Alternatives Considered)
- **代替案 A（Google フォトへの外部リンクのみ）**: 実装は最も軽量だが、サイト上で開催の雰囲気を直接見せる体験に劣るため、フォールバック手段として残しつつ動的ギャラリーを主案とした。
- **代替案 B（Google ドライブ `embeddedfolderview` の `iframe` 埋め込み）**: API キー不要で手軽だが、Google 側のレガシー UI がそのまま表示され、サイト全体のデザインシステムと調和しないため不採用。
- **代替案 C（リポジトリへの静的画像コミット）**: 写真追加のたびにデプロイが必要になり運用負荷が高いため不採用。

## 4. 影響とトレードオフ (Consequences)
- **メリット（Positive）**:
  - サイトのデザインに完全に統一されたフォトギャラリーとモーダル拡大表示を実現できる。
  - 運用者は Google ドライブの公開フォルダに画像を追加・削除するだけでサイトに反映できる。
  - API キー未設定環境や障害時もフォールバック表示によりサイト全体が停止しない。
- **デメリット・リスク（Negative / Risks）**:
  - Google ドライブ公開フォルダの準備と Cloud Run への環境変数（`GOOGLE_DRIVE_API_KEY`）設定が必要。
  - Cloud Run のインスタンスローカルキャッシュ（`/tmp`）はインスタンス再起動で消えるが、TTL 再取得により自己回復する。
- **フォローアップ**:
  - 公開用 Google ドライブフォルダの用意後、`data/site.json` の `photoGallery.driveFolderId` と環境変数 `GOOGLE_DRIVE_API_KEY` を設定して本番反映する。
