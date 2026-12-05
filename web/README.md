# BSG Karnataka website (Next.js)

The public website, moved from plain PHP to **Next.js 16 + MySQL**. Every page
keeps its URL (`/about_us.php`, `/notice.php?year=2025`, …) and its exact HTML,
CSS and JavaScript, so the site looks and behaves as before.

## What changed

| | Before (PHP) | Now (Next.js) |
|---|---|---|
| Pages | 186 `.php` files, each including header/footer | 182 HTML templates in `content/pages/`, one shared head/header/footer in `content/shell/` |
| Database | SQL built by pasting request values into queries (open to SQL injection, e.g. `result.php?unique_id=`) | Parameterized queries in `src/lib/data.ts`, with a connection pool and a short result cache |
| Request values shown on pages | Printed raw (e.g. `region_info.php?cubs=<script>…`) | HTML-escaped |
| Contact / subscribe forms | PHP `mail()` | SMTP via nodemailer; subject can't inject mail headers |
| Database down | PHP warnings in the page | Database pages answer 503 "try again"; other pages keep working |
| Tests | none | 196 tests (`npm test`) |

Not migrated yet; still served by the PHP server through a proxy (see
`next.config.ts`): the member portal **`/app/*`**, the Kannada site
**`/kannada/*`**, and `register_success.php`. The registration form and its
dropdowns post to `/app`, so they keep working through the proxy.

## Layout

```
content/shell/      head.html, header.html, footer.html (shared by every page)
content/pages/      one template per page; edit these to change page content
src/dynamic/        code for the 11 pages that read the database or the URL
src/lib/data.ts     all SQL
src/app/            routes: "/" and "/<page>.php" (GET; POST for the two forms)
scripts/            sync-public.mjs (copies ../assets etc. into public/),
                    migrate-from-php.mjs (the one-time conversion, kept for reference)
tests/              page, data and form tests
```

Database pages put `<!--slot:name-->` markers in their template; the matching
module in `src/dynamic/` fills them. `<!--if:x-->…<!--/if:x-->` blocks show only
when that module sets `if:x`.

## Run it

Needs Node 20.9+ (Node 22 LTS recommended) and the existing MySQL database.

```bash
cp .env.example .env.local   # fill in DB_*, SMTP_*, LEGACY_ORIGIN
npm install
npm test
npm run build
npm start                    # http://localhost:3000
```

`npm run build`/`dev` first copy `../assets`, `../comming_soon_page` and the
root `.html` files into `public/` so images, CSS and JS keep their URLs.

## Deploying

Run it on any Node host (a VPS, Render, Railway, or a cPanel host with
"Setup Node.js App") and point the domain at it. Keep the PHP site running on
another hostname (for example `portal.bsgkarnataka.in`) and set
`LEGACY_ORIGIN` to it, so `/app` and `/kannada` continue to work.
