# Deployment: dev → master → vtapp.com.ng

Merging `dev` into `master` (pull request or direct push) runs
[`.github/workflows/deploy.yml`](../.github/workflows/deploy.yml). The workflow connects to Hostinger
over SSH and runs [`.github/deploy/remote-deploy.sh`](../.github/deploy/remote-deploy.sh) on the server, which:

1. puts the site in maintenance mode,
2. resets the server checkout to `origin/master`,
3. runs `php artisan migrate --force`,
4. clears and rebuilds the config, route, view and event caches,
5. brings the site back up (also on failure), then the workflow checks that https://vtapp.com.ng responds.

`vendor/` and `public/build/` are committed, so the server needs neither Composer nor npm.
Run `npm run build` and commit `public/build` on `dev` before merging front-end changes.

You can also deploy manually: **GitHub → Actions → Deploy to production → Run workflow**.

---

## One-time setup

### 1. Enable SSH on Hostinger

hPanel → **Websites → vtapp.com.ng → Advanced → SSH Access** → enable it and note the
**IP**, **port** (usually `65002`) and **username** (`u123456789`).

### 2. Create a deploy key for GitHub Actions → Hostinger

On your computer:

```bash
ssh-keygen -t ed25519 -C "github-actions-vtapp" -f vtapp_deploy -N ""
```

In hPanel → **SSH Access → SSH keys → Add SSH key**, paste the contents of `vtapp_deploy.pub`.

### 3. Let the server pull from GitHub

Connect once: `ssh -p 65002 u123456789@YOUR_SERVER_IP`

If the repository is **private**, create a key on the server and add it to GitHub as a read-only
deploy key (**Repository → Settings → Deploy keys → Add deploy key**):

```bash
ssh-keygen -t ed25519 -C "hostinger-vtapp" -f ~/.ssh/id_ed25519 -N ""
cat ~/.ssh/id_ed25519.pub
```

### 4. Put the application on the server

Skip this if the site already runs from a git checkout of this repository: just note its path.

```bash
cd ~/domains/vtapp.com.ng
git clone git@github.com:SYLVESTER-OBIKWELU/vtapp.git app   # use the https URL if the repo is public
cd app && git checkout master
cp .env.example .env    # then edit: see below
php artisan key:generate
php artisan migrate --force
php artisan storage:link

# Serve Laravel's public/ folder as the web root (keep a backup of the old one)
cd ~/domains/vtapp.com.ng
mv public_html public_html.backup
ln -s ~/domains/vtapp.com.ng/app/public public_html
```

Production values in the server's `.env` (never commit this file):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://vtapp.com.ng
DB_HOST=127.0.0.1   # Hostinger MySQL runs on the same server
```

The deploy path for step 5 is then `/home/u123456789/domains/vtapp.com.ng/app`.

### 5. Add the GitHub secrets

**Repository → Settings → Secrets and variables → Actions**

| Secret | Value |
| --- | --- |
| `HOSTINGER_SSH_HOST` | Server IP from step 1 |
| `HOSTINGER_SSH_PORT` | `65002` |
| `HOSTINGER_SSH_USER` | `u123456789` |
| `HOSTINGER_SSH_KEY` | Full contents of the private key file `vtapp_deploy` |
| `HOSTINGER_DEPLOY_PATH` | Absolute path of the Laravel app (the folder with `artisan`), e.g. `/home/u145003857/domains/vtapp.com.ng/website` |
| `HOSTINGER_PUBLIC_PATH` | Only if `public_html` is a *copy* of `public/` (current setup): e.g. `/home/u145003857/domains/vtapp.com.ng/public_html`. Public files are synced there on each deploy; its `index.php` is left untouched. |

Optional **variable** `HOSTINGER_PHP_BIN`: this app needs PHP 8.3+. If `php -v` over SSH shows an
older version, set it to the matching binary, e.g. `/opt/alt/php83/usr/bin/php`.

Delete the local `vtapp_deploy` files once the secret is saved.

### 6. Test

GitHub → **Actions → Deploy to production → Run workflow**. The log ends with
`✓ Deployed <commit>: <message>` and the live-site check.
