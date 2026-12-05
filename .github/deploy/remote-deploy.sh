#!/usr/bin/env bash
# Runs ON the Hostinger server (piped over SSH by .github/workflows/deploy.yml).
# Usage: bash -s -- <deploy_path> <branch> <php_bin> [public_path]
#   deploy_path  the Laravel app (contains artisan), e.g. ~/domains/vtapp.com.ng/website
#   public_path  optional web root that holds a COPY of public/ (e.g. ~/domains/vtapp.com.ng/public_html);
#                public files are synced into it on every deploy, keeping its own index.php.
set -euo pipefail

DEPLOY_PATH="${1:?deploy path required}"
BRANCH="${2:-master}"
PHP="${3:-php}"
PUBLIC_PATH="${4:-}"

cd "$DEPLOY_PATH"
echo "→ Deploying '$BRANCH' to $DEPLOY_PATH with $($PHP -r 'echo PHP_VERSION;')"

# Always bring the site back up, even if a step fails.
trap '$PHP artisan up >/dev/null 2>&1 || true' EXIT

$PHP artisan down --retry=15 || true

echo "→ Updating code"
git fetch --prune origin "$BRANCH"
git reset --hard "origin/$BRANCH"

# vendor/ is committed but bootstrap/cache is not: rebuild the package manifest
# so newly added packages (service providers, routes) are registered.
echo "→ Discovering packages"
$PHP artisan package:discover --ansi

# OAuth signing keys for the MCP server (generated once, kept out of git).
if [ ! -f storage/oauth-private.key ]; then
    echo "→ Generating Passport keys"
    $PHP artisan passport:keys --no-interaction
fi
chmod 600 storage/oauth-private.key 2>/dev/null || true

echo "→ Running database migrations"
# Record migrations whose tables already exist (databases built outside `migrate`).
$PHP artisan migrate:baseline --force
$PHP artisan migrate --force

echo "→ Refreshing caches"
$PHP artisan optimize:clear
$PHP artisan optimize
$PHP artisan storage:link >/dev/null 2>&1 || true

if [ -n "$PUBLIC_PATH" ]; then
    echo "→ Syncing public/ to $PUBLIC_PATH (keeping its index.php)"
    if command -v rsync >/dev/null 2>&1; then
        rsync -a --exclude 'index.php' --exclude 'storage' public/ "$PUBLIC_PATH/"
    else
        (cd public && find . -path ./storage -prune -o -type f ! -name index.php -print | while read -r f; do
            mkdir -p "$PUBLIC_PATH/$(dirname "$f")" && cp -p "$f" "$PUBLIC_PATH/$f"; done)
    fi
fi

$PHP artisan up
echo "✓ Deployed $(git rev-parse --short HEAD): $(git log -1 --pretty=%s)"
