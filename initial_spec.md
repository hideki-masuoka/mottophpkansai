# プロジェクト技術選定・アーキテクチャ設計書（引き継ぎ用）

## 1. プロジェクト概要・要件
* **用途**: コーポレートサイト・LP（静的ページ中心）
  * 運営する複数のイベントの公式サイトとして作成
  * イベント自体への参加登録は事前作成済みのconnpassページで行う
  * お問い合わせなどはGoogleフォームを想定
  * Webサイト名
    * mottophpkansai
  * 目的
    * PHPカンファレンス関西の来場者体験をさらに良くするための非公式コミュニティイベントです。カンファレンス参加者も、そうでないかたも、どなたでも参加することができます。
  * 紹介するイベント
    * 現在募集中
      * [非公式闇前夜祭->PHPカンファレンス関西2026 - connpass](https://phphiunkaku.connpass.com/event/414496/)
      * [非公式アフター御苑ハック->PHPカンファレンス関西2026 - connpass](https://phphiunkaku.connpass.com/event/414499/)
    * 過去の開催イベント
    * [【祝日】PHPer酒巡り2025 vol1 神戸・灘の日本酒 - connpass](https://connpass.com/event/360306/)
    * [PHPer vs 六甲山 （PHPer以外も可、最小催行人数3人） - connpass](https://mt-it.connpass.com/event/363150/)
    * [PHP Lovers Meetup vol.9 after phpkansai OSS Gate - connpass](https://php-lovers-meetup.connpass.com/event/354724/)
      * [PHP Lovers Meetup vol.4 + OSS Gate in 関西 - connpass](https://php-lovers-meetup.connpass.com/event/299869/)
      * [【非公式！前夜祭】 PHPカンファレンス関西2024 - connpass](https://connpass.com/event/309163/)
* **機能要件**:
  * ページ表示（イベント紹介）
  * お問い合わせフォーム: **なし**
  * ログイン・管理画面: **なし**
  * データベース: **原則なし**（静的ファイル/JSON/Markdown管理）。将来的に動的コンテンツ（お知らせ等）が必要になった場合のみ **Cloud Firestore** を検討。

---

## 2. 採用技術スタック（Google Cloud統一構成）
* **言語 / フレームワーク**: PHP 8.6 / **Flight PHP**（軽量マイクロフレームワーク）
* **Webサーバー / ランタイム**: **FrankenPHP**（単一バイナリで高速起動・動作）
* **ホスティング / 実行環境**: **Google Cloud Run**（リージョン: `asia-northeast1` 東京）
* **データ管理**:
  * 基本: ローカルファイル（PHP配列 / JSON / Markdown）によるGit管理
  * 拡張時: Cloud Firestore（従量課金・無料枠活用）
* **静的アセット・画像**: Dockerイメージ内に同梱（更新頻度が高い場合のみ Cloud Storage を利用）

---

## 3. アーキテクチャ選定の理由と設計方針
1. **超低コスト・ほぼ無料枠運用**
   * Cloud SQL（常時稼働DB）やメール送信基盤を持たないため固定費がゼロ。
   * Cloud Runの最小インスタンス数を `0` に設定し、リクエスト時のみ起動させることで維持費を最小化。
2. **コールドスタート遅延の極小化**
   * 重量級フレームワーク（Laravel等）ではなく **Flight PHP** を採用し、さらに **FrankenPHP** で動かすことで起動速度とメモリ効率を最大化。
3. **完全ステートレス設計**
   * コンテナの再起動・破棄を前提とし、コンテナ内のファイルシステムへの書き込みやPHP標準セッション（`session_start()`）は使用しない。
4. **高いセキュリティ**
   * DB・フォーム・認証機能を持たないため、SQLインジェクションや不正アクセス、スパム等の攻撃対象面が極めて小さい。

---

## 4. ベースとなるディレクトリ構成・Dockerfile案

### 推奨ディレクトリ構成
```text
project-root/
├── public/               # ドキュメントルート（ここだけ外部公開）
│   ├── index.php         # Flight PHP エントリポイント
│   └── assets/           # CSS / JS / 画像
├── views/                # テンプレートファイル（.php）
├── data/                 # 静的データ（news.json 等）
├── composer.json
└── Dockerfile
```

### ベース `Dockerfile`（DBなし・FrankenPHP構成）
```dockerfile
FROM dunglas/frankenphp:1-php8.3-alpine

# 必要なPHP拡張をインストール
RUN install-php-extensions opcache

WORKDIR /app

# Composer依存関係のインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader --no-interaction

# アプリケーションコードをコピー
COPY . .

# Cloud Runのデフォルトポート（8080）でpublicディレクトリを配信
ENV SERVER_NAME=:8080
CMD ["frankenphp", "php-server", "--root", "public/", "--listen", ":8080"]
```

---

## 5. 次のステップ（Antigravityへの依頼事項）
1. Flight PHPの初期プロジェクトセットアップ（`composer.json`、`public/index.php`、ルーティング・テンプレート設計）
2. コーポレートサイト・LPの具体的なページ構成およびUI/フロントエンド実装
3. （必要に応じて）Cloud Build / GitHub Actions を用いた Cloud Run へのCI/CDパイプライン構築
4. （必要に応じて）`Cache-Control` ヘッダの設定や Cloud CDN / Cloudflare 連携によるキャッシュ最適化
