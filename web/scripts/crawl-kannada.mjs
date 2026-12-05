// Crawl https://bsgkarnataka.in/kannada/: every .php page (saved as rendered HTML)
// and every file under /kannada/ they reference (CSS, JS, images, fonts, PDFs).
// usage: node crawl-kannada.mjs <outDir>
import { mkdirSync, writeFileSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';

const OUT = process.argv[2];
const BASE = 'https://bsgkarnataka.in/kannada/';
const seen = new Set();
const queue = ['index.php'];
const failed = [];

function enqueue(ref, from) {
  if (!ref || /^(mailto:|tel:|javascript:|data:|#)/i.test(ref)) return;
  let u;
  try { u = new URL(ref.replace(/&amp;/g, '&'), new URL(from, BASE)); } catch { return; }
  if (u.host !== 'bsgkarnataka.in' || !u.pathname.startsWith('/kannada/')) return;
  let rel = decodeURIComponent(u.pathname.slice('/kannada/'.length));
  if (rel === '' ) rel = 'index.php';
  if (/\.php$/.test(rel) && u.search) rel += u.search; // keep query pages (e.g. gallery?id=)
  if (!seen.has(rel)) queue.push(rel);
}

async function get(rel) {
  for (let i = 0; i < 3; i++) {
    try {
      const r = await fetch(BASE + rel.split('/').map(encodeURIComponent).join('/').replace(/%3F/, '?').replace(/%3D/g, '=').replace(/%26/g, '&'), { headers: { 'User-Agent': 'Mozilla/5.0' }, redirect: 'manual' });
      return r;
    } catch { await new Promise(r => setTimeout(r, 1000)); }
  }
  return null;
}

async function worker() {
  while (queue.length) {
    const rel = queue.shift();
    if (seen.has(rel)) continue;
    seen.add(rel);
    const r = await get(rel);
    if (!r || r.status !== 200) { failed.push(`${r?.status ?? 'ERR'} ${rel}`); continue; }
    const buf = Buffer.from(await r.arrayBuffer());
    const file = join(OUT, rel.includes('?') ? 'query/' + rel.replace(/[?=&]/g, '_') : rel);
    mkdirSync(dirname(file), { recursive: true });
    writeFileSync(file, buf);
    const type = r.headers.get('content-type') ?? '';
    if (/text\/html/.test(type) && /\.php/.test(rel)) {
      const html = buf.toString('utf8');
      for (const m of html.matchAll(/(?:href|src|data-src|data-background|action)\s*=\s*["']([^"']+)["']/gi)) enqueue(m[1], rel);
      for (const m of html.matchAll(/url\(\s*['"]?([^'")]+)['"]?\s*\)/gi)) enqueue(m[1], rel);
    } else if (/text\/css/.test(type) || rel.endsWith('.css')) {
      for (const m of buf.toString('utf8').matchAll(/url\(\s*['"]?([^'")]+)['"]?\s*\)/gi)) enqueue(m[1], rel);
    }
  }
}

mkdirSync(OUT, { recursive: true });
// Run workers until the queue stays empty.
while (queue.length) await Promise.all(Array.from({ length: 6 }, worker));
writeFileSync(join(OUT, '_failed.txt'), failed.join('\n'));
console.log('fetched', seen.size - failed.length, 'failed', failed.length);
