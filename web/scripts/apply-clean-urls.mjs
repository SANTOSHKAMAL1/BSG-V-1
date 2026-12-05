// Rewrite page links in the English and Kannada templates to clean URLs
// (about_us.php -> about_us). Safe to run again; it changes only .php links
// to pages the site has. See scripts/clean-urls.mjs.
//
// usage (from web/): node scripts/apply-clean-urls.mjs
import { readdirSync, readFileSync, writeFileSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { cleanUrls, knownPages } from './clean-urls.mjs';

const CONTENT = join(import.meta.dirname, '..', 'content');
const known = knownPages();
let changed = 0;
for (const [dir, urlDir] of [['shell', ''], ['pages', ''], ['kannada/shell', 'kannada'], ['kannada/pages', 'kannada']]) {
  const full = join(CONTENT, dir);
  if (!existsSync(full)) continue;
  for (const f of readdirSync(full).filter(f => f.endsWith('.html'))) {
    const before = readFileSync(join(full, f), 'utf8');
    const after = cleanUrls(before, urlDir, known);
    if (after !== before) { writeFileSync(join(full, f), after); changed++; }
  }
}
console.log(`clean URLs: ${changed} templates changed`);
