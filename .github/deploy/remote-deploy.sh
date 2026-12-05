#!/usr/bin/env bash
# Runs ON the Hostinger server (piped over SSH by .github/workflows/deploy.yml).
# Usage: bash -s -- <deploy_path> <branch> <php_bin>
set -euo pipefail

DEPLOY_PATH="${1:?deploy path required}"
BRANCH="${2:-master}"
PHP="${3:-php}"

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

$PHP artisan up
echo "✓ Deployed $(git rev-parse --short HEAD): $(git log -1 --pretty=%s)"
