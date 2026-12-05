// One-time migration: turn the legacy PHP pages in the repo root into HTML
// templates for the Next.js site. Run from web/:  node scripts/migrate-from-php.mjs
//
// - The shared includes become content/shell/{head,header,footer}.html.
// - Each page becomes content/pages/<name>.html with the three include tags
//   replaced by <!--shell:head-->, <!--shell:header-->, <!--shell:footer-->.
// - Pages whose PHP does more than include config files are DYNAMIC: their
//   templates are written once and then edited by hand (PHP replaced by
//   <!--slot:name--> markers filled in by src/dynamic/<name>.ts). Existing
//   dynamic templates are never overwritten.
import { readFileSync, writeFileSync, readdirSync, mkdirSync, existsSync } from 'node:fs';
import { join } from 'node:path';

const ROOT = join(import.meta.dirname, '..', '..');
const OUT = join(import.meta.dirname, '..', 'content');

// Pages that read the database or the request; ported in src/dynamic/.
export const DYNAMIC = new Set([
  'index', 'gallery', 'view_images', 'notice', 'boy_girl_program_circular',
  'adult_training_circular', 'publications', 'region_info', 'result',
  'register', 'state_officers_information',
]);
// Not migrated: form handlers (ported as route handlers), an unused dev copy,
// and register_success, which needs the member portal's PHP login session
// and is therefore served by the portal (see next.config.ts).
const SKIP = new Set(['send_mail', 'subscribe', 'register_copy', 'register_success']);

mkdirSync(join(OUT, 'shell'), { recursive: true });
mkdirSync(join(OUT, 'pages'), { recursive: true });

for (const n of ['head', 'header', 'footer']) {
  const s = readFileSync(join(ROOT, 'includes', `${n}.php`), 'utf8');
  if (s.includes('<?')) throw new Error(`includes/${n}.php still contains PHP`);
  writeFileSync(join(OUT, 'shell', `${n}.html`), s);
}

const report = { static: [], dynamic: [], skipped: [] };
for (const file of readdirSync(ROOT).filter(f => f.endsWith('.php')).sort()) {
  const name = file.slice(0, -4);
  if (SKIP.has(name)) { report.skipped.push(name); continue; }
  let s = readFileSync(join(ROOT, file), 'utf8');

  // include_once: only the first include of each file produces output.
  const seen = new Set();
  s = s.replace(/<\?php\s+include_once\s+"includes\/(head|header|footer)\.php";\s*\?>/g,
    (_, n) => (seen.has(n) ? '' : (seen.add(n), `<!--shell:${n}-->`)));
  // A leading block that only loads config/library files has no output.
  s = s.replace(/^<\?php(?:\s*(?:include|include_once|require|require_once)\s*\(?\s*["'][^"']+["']\s*\)?\s*;)*\s*\?>\s*/, '');
  s = s.replace(/<\?php\s*\?>/g, ''); // empty tags left in some pages

  const isDynamic = DYNAMIC.has(name);
  if (!isDynamic && s.includes('<?')) throw new Error(`${file}: unexpected PHP in a page marked static`);

  const out = join(OUT, 'pages', `${name}.html`);
  if (isDynamic && existsSync(out)) { report.dynamic.push(name + ' (kept)'); continue; }
  writeFileSync(out, s);
  (isDynamic ? report.dynamic : report.static).push(name);
}
console.log(`static: ${report.static.length}, dynamic: ${report.dynamic.length}, skipped: ${report.skipped.join(', ')}`);
console.log('dynamic:', report.dynamic.join(', '));
