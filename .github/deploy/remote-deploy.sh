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

# The app needs PHP 8.3+. Hostinger's default CLI `php` can be older than the
# version the website runs, so fall back to the newest installed binary.
php_ok() { "$1" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' >/dev/null 2>&1; }
if ! php_ok "$PHP"; then
    for candidate in         /opt/alt/php85/usr/bin/php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php         /usr/bin/php85 /usr/bin/php8.5 /usr/bin/php84 /usr/bin/php8.4 /usr/bin/php83 /usr/bin/php8.3         "$(command -v php85 2>/dev/null)" "$(command -v php84 2>/dev/null)" "$(command -v php83 2>/dev/null)"; do
        if [ -n "$candidate" ] && [ -x "$candidate" ] && php_ok "$candidate"; then
            PHP="$candidate"
            break
        fi
    done
fi
if ! php_ok "$PHP"; then
    echo "✗ No PHP 8.3+ binary found. Set the HOSTINGER_PHP_BIN variable to one (e.g. /opt/alt/php85/usr/bin/php)." >&2
    exit 1
fi

echo "→ Deploying '$BRANCH' to $DEPLOY_PATH with $PHP ($($PHP -r 'echo PHP_VERSION;'))"

# Always bring the site back up, even if a step fails.
trap '$PHP artisan up >/dev/null 2>&1 || true' EXIT

$PHP artisan down --retry=15 || true

echo "→ Updating code"
# Reset to exactly what was fetched (works even when the clone has no
# origin/<branch> tracking ref, as with Hostinger Git deployments).
PREVIOUS_REV=$(git rev-parse HEAD 2>/dev/null || true)
git fetch --prune origin "$BRANCH"
git reset --hard FETCH_HEAD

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

    # The web root also holds things this app does not own, so never mirror-delete.
    # Remove only files git deleted from public/ since the previous deploy...
    if [ -n "$PREVIOUS_REV" ] && [ "$PREVIOUS_REV" != "$(git rev-parse HEAD)" ]; then
        git diff --name-only --diff-filter=D "$PREVIOUS_REV" HEAD -- public/ | while read -r f; do
            rel="${f#public/}"
            case "$rel" in index.php|storage|storage/*|''|*..*) continue ;; esac
            rm -f "${PUBLIC_PATH:?}/${rel:?}" && echo "  removed $rel"
        done
    fi
    # ...and old build files that no deploy references any more.
    find "$PUBLIC_PATH/build/assets" -type f -mtime +7 2>/dev/null | while read -r f; do
        name="$(basename "$f")"
        grep -q "$name" public/build/manifest.json || rm -f "${f:?}"
    done
    # One-time cleanup of files removed before this cleanup step existed
    # (old Bootstrap template, unused images): everything deleted since 089b01ad.
    if [ ! -f storage/app/.public-cleanup-089b01ad ] && git cat-file -e 089b01ad3b357fa61c9d415e85de944dea080b42 2>/dev/null; then
        git diff --name-only --diff-filter=D 089b01ad3b357fa61c9d415e85de944dea080b42 HEAD -- public/ | while read -r f; do
            rel="${f#public/}"
            case "$rel" in index.php|storage|storage/*|''|*..*) continue ;; esac
            rm -f "${PUBLIC_PATH:?}/${rel:?}"
        done
        echo "  removed files retired since 089b01ad"
        touch storage/app/.public-cleanup-089b01ad
    fi
    find "$PUBLIC_PATH/home" "$PUBLIC_PATH/portfolio" -type d -empty -delete 2>/dev/null || true
fi

$PHP artisan up
echo "✓ Deployed $(git rev-parse --short HEAD): $(git log -1 --pretty=%s)"
