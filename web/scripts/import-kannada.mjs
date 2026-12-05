// One-time import of the Kannada site (/kannada) into Next.js templates.
//
// Its PHP source was lost with the damaged drive, so the templates are built
// from the pages the live site serves (crawled into <crawlDir> by
// scripts/crawl-kannada.mjs). The Kannada pages are static HTML except three:
//   register.php                    district/state dropdowns from the database, ?auth= message
//   region_info.php                 district association and local associations from the database
//   state_officers_information.php  one officer's profile chosen by ?id=
// For those, slot markers are put where the database or request values go;
// src/dynamic/kannada.ts fills them (checked against the live pages in tests).
//
// Output:
//   content/kannada/shell/header.html, footer.html  the menu and footer every page shares
//   content/kannada/pages/<name>.html             one template per page
//   ../kannada/                                   the site's static files (CSS, JS, images, PDFs)
//
// usage (from web/): node scripts/import-kannada.mjs <crawlDir>
import { readFileSync, writeFileSync, readdirSync, mkdirSync, cpSync, existsSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';

const CRAWL = process.argv[2];
if (!CRAWL) throw new Error('usage: node scripts/import-kannada.mjs <crawlDir>');
const WEB = join(import.meta.dirname, '..');
const OUT = join(WEB, 'content', 'kannada');
const STATIC_OUT = join(WEB, '..', 'kannada');

// GoDaddy's hosting adds this tracking script to every response; it is not part of the site.
const HOSTING_SCRIPT = /<script>'undefined'=== typeof _trfq[\s\S]*?tccl\.min\.js'><\/script>/;
const read = f => readFileSync(join(CRAWL, f), 'utf8').replace(HOSTING_SCRIPT, '');

// ---------- pages ----------
const pages = Object.fromEntries(readdirSync(CRAWL).filter(f => f.endsWith('.php')).map(f => [f.slice(0, -4), read(f)]));

// send_mail.php is the contact form's handler, not a page (the route handles it).
delete pages.send_mail;

// Shared blocks: the menu (header) and the footer are identical on every page.
function block(start, end) {
  const first = Object.values(pages)[0];
  const a = first.indexOf(start), b = first.indexOf(end, a);
  if (a < 0 || b < 0) throw new Error('shared block not found: ' + start);
  const text = first.slice(a, b + end.length);
  for (const [name, html] of Object.entries(pages)) if (!html.includes(text)) throw new Error(`${name}: differs in ${start}`);
  return text;
}
const header = block('<!-- Header Area -->', '</header>');
const footer = block('<section id="cta_area">', '</footer>');

// ---------- dynamic pages ----------
// The pages mix \r\n (from the PHP files) and \n (printed by PHP code); a "\n" in
// an anchor matches either.
const anchor = s => new RegExp(s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&').replace(/\n/g, '\\r?\\n'), 'g');

/** Replace what lies between two anchors with a slot marker. */
function cut(html, start, end, slot, page) {
  const s = anchor(start), e = anchor(end);
  const a = s.exec(html);
  if (!a) throw new Error(`${page}: start of slot ${slot} not found`);
  e.lastIndex = a.index + a[0].length;
  const b = e.exec(html);
  if (!b) throw new Error(`${page}: end of slot ${slot} not found`);
  return html.slice(0, a.index + a[0].length) + `<!--slot:${slot}-->` + html.slice(b.index);
}

/** What a variant page adds to the base page at one place: [position, inserted text]. */
function inserted(base, variant, what) {
  let a = 0;
  while (a < base.length && base[a] === variant[a]) a++;
  let b = 0;
  while (b < base.length - a && base[base.length - 1 - b] === variant[variant.length - 1 - b]) b++;
  if (a + b !== base.length) throw new Error(`${what}: the variant changes the page, not only adds to it`);
  // Where the text around the insertion repeats, there are several equal answers;
  // take the leftmost so that blocks from different variants line up.
  let text = variant.slice(a, variant.length - b);
  while (a > 0 && text.endsWith(base[a - 1])) { text = base[a - 1] + text.slice(0, -1); a--; }
  return [a, text];
}

// register.php: the ?auth=f / ?auth=d messages (from the live pages), then the dropdowns.
{
  let h = pages.register;
  const [at, failed] = inserted(h, read('register.auth-f.html'), 'register auth=f');
  const [at2, duplicate] = inserted(h, read('register.auth-d.html'), 'register auth=d');
  if (at !== at2) throw new Error('register: auth messages at different places');
  h = h.slice(0, at) + `<!--if:authFailed-->${failed}<!--/if:authFailed--><!--if:authDuplicate-->${duplicate}<!--/if:authDuplicate-->` + h.slice(at);
  h = cut(h, 'ಜಿಲ್ಲೆ - ಪ್ರದೇಶ ಆಯ್ಕೆಮಾಡಿ</option>\n', '</select>', 'districtOptions', 'register');
  const st = h.indexOf('name="state_master_id"');
  if (st < 0) throw new Error('register: state select not found');
  const optStart = h.indexOf('</option>\n', st) + '</option>\n'.length;
  h = h.slice(0, optStart) + '<!--slot:states-->' + h.slice(h.indexOf('</select>', optStart));
  // The live form posts to /kannada/app/..., which does not exist; post to the portal.
  if (!h.includes('action="app/scouts_guides_actions_file/')) throw new Error('register: form action not found');
  pages.register = h.replace('action="app/scouts_guides_actions_file/', 'action="../app/scouts_guides_actions_file/');
}

// region_info.php: the map region's counts (request), association and local associations (database).
{
  let h = read('region_info.marker.html');
  h = h.replace('>KALABURAGI</h2>', '><!--slot:title--></h2>');
  for (const [slot, marker] of [['bunnies', 'QB1'], ['cubs', 'QC2'], ['bulbul', 'QL3'], ['scouts', 'QS4'], ['guides', 'QG5'], ['rangers', 'QR6'], ['rovers', 'QV7']]) {
    if (!h.includes(`<td>${marker}</td>`)) throw new Error('region_info: marker ' + marker);
    h = h.replace(`<td>${marker}</td>`, `<td><!--slot:${slot}--></td>`);
  }
  h = cut(h, 'ದಿನಾಂಕ</th>\n                                </tr>\n', '                                                                <tr>\n                                    <th colspan="4">', 'daRow', 'region_info');
  h = cut(h, 'ವಿಳಾಸ</b></th>\n                                </tr>\n', '                                                           </tbody>', 'daAddress', 'region_info');
  h = cut(h, '<th>ವಿಳಾಸ</th>\n\n                                </tr>\n', '                                                               </tbody>', 'local', 'region_info');
  pages.region_info = h;
}

// state_officers_information.php?id=x: each officer's block is what ?id=x adds to the page.
{
  const base = pages.state_officers_information;
  const found = ['prabhakar', 'gangappa_gowda', 'prabhakar_bhat', 'manjula', 'nagesh', 'shamala', 'malleshwari_jujare']
    .map(id => [id, ...inserted(base, read(`query/state_officers_information.php_id_${id}`), 'officer ' + id)]);
  // Insert from the right so earlier positions stay valid (they differ by a few spaces at most).
  let h = base;
  for (const [id, pos, block] of found.sort((x, y) => y[1] - x[1])) {
    h = h.slice(0, pos) + `<!--if:${id}-->${block}<!--/if:${id}-->` + h.slice(pos);
  }
  pages.state_officers_information = h;
}

// ---------- write ----------
mkdirSync(join(OUT, 'shell'), { recursive: true });
mkdirSync(join(OUT, 'pages'), { recursive: true });
writeFileSync(join(OUT, 'shell', 'header.html'), header);
writeFileSync(join(OUT, 'shell', 'footer.html'), footer);
for (const [name, html] of Object.entries(pages)) {
  writeFileSync(join(OUT, 'pages', name + '.html'), html.replace(header, '<!--shell:header-->').replace(footer, '<!--shell:footer-->'));
}

// Static files: everything the crawl fetched that is not a page.
let files = 0;
(function copy(dir) {
  for (const f of readdirSync(dir)) {
    const p = join(dir, f), rel = relative(CRAWL, p).replace(/\\/g, '/');
    if (statSync(p).isDirectory()) { if (rel !== 'query') copy(p); continue; }
    if (rel.endsWith('.php') || rel.endsWith('.html') && !rel.includes('/') || rel.startsWith('_')) continue;
    mkdirSync(join(STATIC_OUT, rel, '..'), { recursive: true });
    cpSync(p, join(STATIC_OUT, rel));
    files++;
  }
})(CRAWL);
console.log(`${Object.keys(pages).length} pages, ${files} static files`);
console.log('next: node scripts/apply-clean-urls.mjs');
