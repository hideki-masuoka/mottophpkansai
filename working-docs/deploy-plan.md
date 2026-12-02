# デプロイ計画書 — mottophpkansai (Google Cloud Run)

- **作成日**: 2026-12-03
- **対象バージョン**: `v1.0.0` 以降
- **対象環境**: Google Cloud Run（既存汎用 Google Cloud プロジェクト内・本番 1 環境）

---

## 1. デプロイ方針・構成サマリー

| 項目 | 設定値 |
| :--- | :--- |
| **デプロイ方式** | ローカル `gcloud` CLI による手動デプロイ（`gcloud run deploy --source .`） |
| **サービス名** | `mottophpkansai` |
| **リージョン** | `asia-northeast1`（東京） |
| **公開範囲** | 一般公開（`--allow-unauthenticated`） |
| **公開 URL** | Cloud Run デフォルト URL（`https://mottophpkansai-xxxx-an.a.run.app`） |
| **スケーリング** | 最小インスタンス `0` / 最大インスタンス `3`（無料枠維持・課金暴走防止） |
| **リソース** | `1 vCPU` / メモリ `512Mi` / CPU 割当: リクエスト処理中のみ（`--cpu-throttling`） |
| **ポート** | `8080`（FrankenPHP + PHP 8.6） |
| **アップロード除外** | `.gcloudignore` により `vendor/`, `node_modules/`, `tests/` 等を除外 |

---

## 2. 事前準備（初回のみ）

### 2.1 `gcloud` 認証とプロジェクト確認

```bash
gcloud auth login
gcloud config set project <YOUR_GCP_PROJECT_ID>
gcloud config list
```

### 2.2 必要な Google Cloud API の有効化

`gcloud run deploy --source .` を利用するため、以下の 3 つの API を有効化します。

```bash
gcloud services enable \
  run.googleapis.com \
  cloudbuild.googleapis.com \
  artifactregistry.googleapis.com
```

### 2.3 コンテンツの最終確認

- `data/site.json` の `contactFormUrl` がプレースホルダー（`PLACEHOLDER-CONTACT-FORM`）のままになっていないか確認し、Google フォーム URL が確定していれば差し替えます。
- `data/events.json` の募集中 / 過去イベントのステータスと URL に誤りがないか確認します。

---

## 3. デプロイ手順

### 推奨: デプロイスクリプトによる実行

`scripts/deploy.sh` は「ローカル品質チェック（PHPUnit / PHPStan / Vitest / svelte-check / ESLint / Prettier）→ Cloud Run デプロイ → `/health` および `/` のスモークテスト」を一括実行します。

```bash
# 事前確認（ドライラン：品質チェックと実行コマンド表示のみ）
GCP_PROJECT_ID=<YOUR_GCP_PROJECT_ID> ./scripts/deploy.sh --dry-run

# 本番デプロイ実行
GCP_PROJECT_ID=<YOUR_GCP_PROJECT_ID> ./scripts/deploy.sh
```

※ `gcloud config set project` 済みの場合は `GCP_PROJECT_ID=...` を省略できます。

### 参考: 手動コマンドで直接実行する場合

```bash
gcloud run deploy mottophpkansai \
  --project=<YOUR_GCP_PROJECT_ID> \
  --region=asia-northeast1 \
  --source=. \
  --allow-unauthenticated \
  --port=8080 \
  --cpu=1 \
  --memory=512Mi \
  --min-instances=0 \
  --max-instances=3 \
  --cpu-throttling
```

---

## 4. デプロイ後の確認チェックリスト

- [ ] `GET <SERVICE_URL>/health` が HTTP `200`・`{"status":"ok"}`・`Cache-Control: no-store` を返すこと
- [ ] `GET <SERVICE_URL>/` が HTTP `200` で表示され、募集中 2 件・過去 5 件のイベントカードが描画されること
- [ ] 過去イベントのエリア別フィルタ（「すべて / 神戸 / 大阪」）が正常に動作すること
- [ ] 各 connpass リンク・Google フォームリンクが新しいタブで正しく開くこと
- [ ] スマートフォン幅（375px）でレイアウト崩れがないこと
- [ ] レスポンスヘッダに `X-Content-Type-Options: nosniff` / `X-Frame-Options: DENY` / `Cache-Control` が付与されていること

---

## 5. ロールバック手順

万一デプロイ後に不具合が発生した場合は、Cloud Run のトラフィックを直前の正常なリビジョンへ即時切り戻します。

```bash
# リビジョン一覧を確認
gcloud run revisions list \
  --service=mottophpkansai \
  --region=asia-northeast1

# 正常なリビジョンへ 100% トラフィックを戻す
gcloud run services update-traffic mottophpkansai \
  --region=asia-northeast1 \
  --to-revisions=<PREVIOUS_REVISION_NAME>=100
```

---

## 6. コスト管理・運用ガードレール

1. **予算アラートの設定（推奨）**
   - Google Cloud Console の「お支払い → 予算とアラート」で、月額しきい値（例: 500円 / 1,000円）のアラート通知を設定します。
2. **Artifact Registry のクリーンアップポリシー（推奨）**
   - `--source .` によるデプロイを重ねると `cloud-run-source-deploy` リポジトリに古いコンテナイメージが蓄積し、無料枠（0.5 GB）を超える可能性があります。
   - Artifact Registry のクリーンアップポリシーで「最新 3 世代のみ保持・それ以外は削除」を設定しておくとストレージ課金を防げます。
3. **ログ確認**
   ```bash
   gcloud run services logs read mottophpkansai --region=asia-northeast1 --limit=50
   ```

---

## 7. 今後の拡張パス（フェーズ 2 以降）

1. **独自ドメイン・CDN 導入**
   - Cloud Run のカスタムドメインマッピング、または Cloudflare（無料プラン）を前段に配置してエッジキャッシュを有効化します。
2. **CI/CD 自動化（GitHub Actions）**
   - Workload Identity Federation（キーレス認証）を構成し、PR 時の自動テスト・`main`（または `v*` タグ）push 時の Cloud Run 自動デプロイへ移行します。
