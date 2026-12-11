#!/usr/bin/env bash
set -euo pipefail

# mottophpkansai — Google Cloud Run manual deploy script
# Usage:
#   GCP_PROJECT_ID=your-project-id ./scripts/deploy.sh
#   GCP_PROJECT_ID=your-project-id ./scripts/deploy.sh --dry-run

DRY_RUN=false
for arg in "$@"; do
  case "$arg" in
    --dry-run)
      DRY_RUN=true
      ;;
    -h|--help)
      cat <<'EOF'
Usage:
  GCP_PROJECT_ID=<project-id> ./scripts/deploy.sh [--dry-run]

Environment variables:
  GCP_PROJECT_ID          Target Google Cloud project ID (defaults to active gcloud config)
  SERVICE_NAME            Cloud Run service name (default: mottophpkansai)
  REGION                  Cloud Run region (default: asia-northeast1)
  CLOUD_RUN_MIN_INSTANCES Minimum instances (default: 0)
  CLOUD_RUN_MAX_INSTANCES Maximum instances (default: 3)
  CLOUD_RUN_MEMORY        Memory limit (default: 512Mi)
  CLOUD_RUN_CPU           CPU limit (default: 1)
  SKIP_CHECKS             Set to "true" to skip local test/lint checks (default: false)
EOF
      exit 0
      ;;
    *)
      echo "Error: Unknown option: $arg" >&2
      exit 1
      ;;
  esac
done

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "$ROOT_DIR"

require_cmd() {
  if ! command -v "$1" >/dev/null 2>&1; then
    echo "Error: Required command '$1' is not installed or not in PATH." >&2
    exit 1
  fi
}

require_cmd gcloud
require_cmd composer
require_cmd npm
require_cmd curl

PROJECT_ID="${GCP_PROJECT_ID:-$(gcloud config get-value project 2>/dev/null || true)}"
if [[ -z "$PROJECT_ID" || "$PROJECT_ID" == "(unset)" ]]; then
  echo "Error: GCP_PROJECT_ID is not set and no active gcloud project is configured." >&2
  echo "Run: gcloud config set project <PROJECT_ID>  or  GCP_PROJECT_ID=<PROJECT_ID> ./scripts/deploy.sh" >&2
  exit 1
fi

SERVICE_NAME="${SERVICE_NAME:-mottophpkansai}"
REGION="${REGION:-asia-northeast1}"
CLOUD_RUN_MIN_INSTANCES="${CLOUD_RUN_MIN_INSTANCES:-0}"
CLOUD_RUN_MAX_INSTANCES="${CLOUD_RUN_MAX_INSTANCES:-3}"
CLOUD_RUN_MEMORY="${CLOUD_RUN_MEMORY:-512Mi}"
CLOUD_RUN_CPU="${CLOUD_RUN_CPU:-1}"
SKIP_CHECKS="${SKIP_CHECKS:-false}"

echo "============================================================"
echo " Deploy target"
echo "   Project       : ${PROJECT_ID}"
echo "   Service       : ${SERVICE_NAME}"
echo "   Region        : ${REGION}"
echo "   Scaling       : min=${CLOUD_RUN_MIN_INSTANCES}, max=${CLOUD_RUN_MAX_INSTANCES}"
echo "   Resources     : cpu=${CLOUD_RUN_CPU}, memory=${CLOUD_RUN_MEMORY} (cpu-throttling)"
echo "   Dry run       : ${DRY_RUN}"
echo "============================================================"

if grep -q "PLACEHOLDER-CONTACT-FORM" data/site.json; then
  echo "[WARN] data/site.json still contains PLACEHOLDER-CONTACT-FORM." >&2
  echo "[WARN] Update contactFormUrl before public announcement." >&2
fi

if [[ "$SKIP_CHECKS" != "true" ]]; then
  echo "==> Running pre-deploy quality checks..."
  composer test
  composer analyse
  npm test
  npm run check
  npm run lint
  npm run format:check
  echo "==> All quality checks passed."
else
  echo "[WARN] Skipping local quality checks (SKIP_CHECKS=true)." >&2
fi

DEPLOY_CMD=(
  gcloud run deploy "$SERVICE_NAME"
  --project="$PROJECT_ID"
  --region="$REGION"
  --source=.
  --allow-unauthenticated
  --port=8080
  --cpu="$CLOUD_RUN_CPU"
  --memory="$CLOUD_RUN_MEMORY"
  --min-instances="$CLOUD_RUN_MIN_INSTANCES"
  --max-instances="$CLOUD_RUN_MAX_INSTANCES"
  --cpu-throttling
  --quiet
)

if [[ "$DRY_RUN" == "true" ]]; then
  echo "==> [DRY RUN] Would execute:"
  printf '  %q' "${DEPLOY_CMD[@]}"
  echo ""
  exit 0
fi

echo "==> Deploying to Cloud Run..."
"${DEPLOY_CMD[@]}"

SERVICE_URL="$(gcloud run services describe "$SERVICE_NAME" \
  --project="$PROJECT_ID" \
  --region="$REGION" \
  --format='value(status.url)')"

echo "==> Running post-deploy smoke tests against ${SERVICE_URL}..."
HEALTH_BODY="$(curl -fsS "${SERVICE_URL}/health")"
if [[ "$HEALTH_BODY" != *'"status":"ok"'* ]]; then
  echo "Error: Unexpected /health response: ${HEALTH_BODY}" >&2
  exit 1
fi

HOME_STATUS="$(curl -s -o /dev/null -w '%{http_code}' "${SERVICE_URL}/")"
if [[ "$HOME_STATUS" != "200" ]]; then
  echo "Error: GET / returned HTTP ${HOME_STATUS}" >&2
  exit 1
fi

ROBOTS_STATUS="$(curl -s -o /dev/null -w '%{http_code}' "${SERVICE_URL}/robots.txt")"
if [[ "$ROBOTS_STATUS" != "200" ]]; then
  echo "Error: GET /robots.txt returned HTTP ${ROBOTS_STATUS}" >&2
  exit 1
fi

SITEMAP_STATUS="$(curl -s -o /dev/null -w '%{http_code}' "${SERVICE_URL}/sitemap.xml")"
if [[ "$SITEMAP_STATUS" != "200" ]]; then
  echo "Error: GET /sitemap.xml returned HTTP ${SITEMAP_STATUS}" >&2
  exit 1
fi

echo "============================================================"
echo " Deploy succeeded!"
echo "   URL             : ${SERVICE_URL}"
echo "   Health          : ${HEALTH_BODY}"
echo "   GET /           : HTTP ${HOME_STATUS}"
echo "   GET /robots.txt : HTTP ${ROBOTS_STATUS}"
echo "   GET /sitemap.xml: HTTP ${SITEMAP_STATUS}"
echo "============================================================"
