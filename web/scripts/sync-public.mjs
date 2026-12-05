// Copy the site's static files (images, CSS, JS, fonts, PDFs, standalone HTML)
// from the repo root into web/public so Next.js serves them at the same URLs.
// public/ is generated and git-ignored; the repo root stays the single source.
import { cpSync, mkdirSync, existsSync, readdirSync } from 'node:fs';
import { join } from 'node:path';

const ROOT = join(import.meta.dirname, '..', '..');
const PUBLIC = join(import.meta.dirname, '..', 'public');
mkdirSync(PUBLIC, { recursive: true });

for (const dir of ['assets', 'comming_soon_page']) {
  if (existsSync(join(ROOT, dir))) cpSync(join(ROOT, dir), join(PUBLIC, dir), { recursive: true, force: true });
}
// The Kannada site's CSS, JS, images and documents are served under /kannada/.
if (existsSync(join(ROOT, 'kannada'))) {
  cpSync(join(ROOT, 'kannada'), join(PUBLIC, 'kannada'), { recursive: true, force: true });
}
// The member portal's theme (CSS, JS, fonts, images) is served at /app/assets.
if (existsSync(join(ROOT, 'app', 'assets'))) {
  cpSync(join(ROOT, 'app', 'assets'), join(PUBLIC, 'app', 'assets'), { recursive: true, force: true });
}
for (const f of readdirSync(ROOT).filter(f => f.endsWith('.html'))) {
  cpSync(join(ROOT, f), join(PUBLIC, f), { force: true });
}
console.log('public/ synced from', ROOT);
