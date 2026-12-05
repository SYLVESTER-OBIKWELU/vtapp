# MCP access to the VTAPP database

Two MCP servers are configured for this project in [`.mcp.json`](../.mcp.json):

| Server | Database | Runs | Access |
| --- | --- | --- | --- |
| `laravel-boost` | Local dev (`vtapp` on 127.0.0.1) | On your machine (`php artisan boost:mcp`) | Schema, read-only queries, Tinker (read/write through models), logs, routes, docs |
| `vtapp-production` | Live site | `https://vtapp.com.ng/mcp` | Content tools, read-only SQL and raw SQL writes, after OAuth sign-in |

Open Claude Code in this folder and approve the project servers when prompted (or run `/mcp`).

---

## Production server (`vtapp-production`)

### Signing in

1. In Claude Code run `/mcp`, choose **vtapp-production → Authenticate**.
2. Your browser opens the VTAPP admin login (`/vtadmin`). Sign in with an **existing** account.
3. Review the consent screen and click **Approve**. Claude Code receives a token valid for 8 hours,
   renewed automatically for up to 30 days.

To use it from Claude.ai instead: **Settings → Connectors → Add custom connector** with the URL
`https://vtapp.com.ng/mcp`.

### Who can connect

- There is **no way to create accounts** through MCP. Only users already in the `users` table can sign in.
- The account must have `isAdmin = 1`. Anyone else sees a "not permitted" consent screen and `/mcp` returns 403.
- Tokens must carry the `mcp:use` scope (granted on the consent screen).
- `POST /oauth/register` registers the *client application* (e.g. "Claude Code"), not a user. Redirects are
  restricted to `http://localhost:<port>` / `127.0.0.1` and `https://claude.ai` / `https://claude.com`
  ([`config/mcp.php`](../config/mcp.php)), and the endpoint is rate-limited.

### Tools

| Tool | Effect |
| --- | --- |
| `describe-database` | Tables with row counts, or one table's columns and indexes |
| `list-records`, `get-record` | Read content: `projects`, `project_images`, `project_videos`, `project_guides`, `reviews`, `messages`, `responses`, `newsletter_subscribers`, `portfolio`, `site_settings`, `visitors` |
| `create-record`, `update-record` | Write content through each model's `$fillable` fields; updates record previous values |
| `delete-record` | Delete one record; requires `confirm: true`; the full record is logged first |
| `query-database` | Read-only SQL (SELECT/SHOW/DESCRIBE/EXPLAIN/WITH), max 500 rows, password hashes and tokens redacted |
| `execute-sql` | Any single SQL statement; requires `confirm: true`; `dry_run: true` runs INSERT/UPDATE/DELETE in a rolled-back transaction |
| `view-audit-log` | Recent changes: who, which client, what, and previous values |

Every write, SQL statement and failure is stored in the `mcp_audit_logs` table.

### Revoking access

- Sign-ins: delete rows from `oauth_access_tokens` / `oauth_refresh_tokens` (or set `revoked = 1`).
- A client app: delete it from `oauth_clients`.
- A person: set their `isAdmin` to `0`.

### Server requirements

The deploy script generates the OAuth signing keys (`storage/oauth-*.key`) on the first deployment
and runs the Passport and audit-log migrations. Production must have `APP_DEBUG=false` and
`APP_URL=https://vtapp.com.ng`. The PHP `sodium` extension is required (enabled on Hostinger by default).

---

## Local server (`laravel-boost`)

Needs PHP with `sodium` enabled and MySQL running (XAMPP). Boost only activates when
`APP_ENV=local` or `APP_DEBUG=true`, so it is inactive on production even though `vendor/` is deployed.
Code: [`app/Mcp`](../app/Mcp), routes: [`routes/ai.php`](../routes/ai.php), tests: [`tests/Feature/McpServerTest.php`](../tests/Feature/McpServerTest.php).
