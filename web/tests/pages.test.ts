import { describe, it, expect, beforeAll } from 'vitest';
import { readFileSync, readdirSync } from 'node:fs';
import { join } from 'node:path';
import { renderPage } from '@/lib/render';
import { setDataSource } from '@/lib/data';
import { currentYear, dmy, monthYear } from '@/lib/php';
import { fixtureData, calls } from './fixtures';
import { GET, POST } from '@/app/[page]/route';
import { GET as HOME } from '@/app/route';
import { setMailer } from '@/lib/mail';
// @ts-expect-error plain JS module shared with the build scripts
import { cleanUrls, knownPages } from '../scripts/clean-urls.mjs';

const KNOWN = knownPages();

const ROOT = join(__dirname, '..', '..');           // the PHP site
const PAGES = join(__dirname, '..', 'content', 'pages');
const q = (s = '') => ({ query: new URLSearchParams(s) });
const norm = (s: string) => s.replace(/\s+/g, ' ').trim();

beforeAll(() => setDataSource(fixtureData));

/**
 * What Apache+PHP sent for a page with no dynamic code: the file with its
 * includes inlined, with links switched to clean URLs (about_us.php -> about_us).
 */
function phpOutput(name: string): string {
  let s = readFileSync(join(ROOT, `${name}.php`), 'utf8');
  for (const inc of ['head', 'header', 'footer']) {
    const body = readFileSync(join(ROOT, 'includes', `${inc}.php`), 'utf8');
    let first = true; // include_once
    s = s.replace(new RegExp(`<\\?php\\s+include_once\\s+"includes/${inc}\\.php";\\s*\\?>`, 'g'),
      () => (first ? ((first = false), body) : ''));
  }
  s = s.replace(/^<\?php(?:\s*include(?:_once)?\s*\(?\s*"[^"]+"\s*\)?\s*;|\s*\/\/[^\n]*)*\s*\?>\s*/, '');
  return cleanUrls(s.replace(/<\?php\s*\?>/g, ''), '', KNOWN);
}

const dynamicNames = new Set(['index', 'gallery', 'view_images', 'notice', 'boy_girl_program_circular',
  'adult_training_circular', 'publications', 'region_info', 'result', 'register', 'state_officers_information']);
const staticNames = readdirSync(PAGES).map(f => f.replace(/\.html$/, '')).filter(n => !dynamicNames.has(n));

describe('static pages', () => {
  it('covers every PHP page in the site root', () => {
    const php = readdirSync(ROOT).filter(f => f.endsWith('.php')).map(f => f.slice(0, -4));
    const handled = new Set([...staticNames, ...dynamicNames, 'send_mail', 'subscribe', 'register_success', 'register_copy']);
    expect(php.filter(p => !handled.has(p))).toEqual([]);
    expect(staticNames.length).toBeGreaterThan(160);
  });

  it.each(staticNames)('%s renders exactly what PHP did', async name => {
    const html = await renderPage(name, q());
    expect(html).toBe(phpOutput(name));
    expect(html).not.toMatch(/<\?php|<!--(shell|slot):/);
  });
});

describe('dynamic pages render with data and leave no markers', () => {
  it.each([...dynamicNames])('%s', async name => {
    const html = (await renderPage(name, q('id=manjula&year=2026&category_master_id=7&regionId=GULBARGA&unique_id=RP-1')))!;
    expect(html).toMatch(/^<!DOCTYPE html>/i);
    expect(html).not.toMatch(/<\?php|<!--(shell|slot|if|\/if):/);
    expect(html).toContain('</html>');
  });
});

describe('home page', () => {
  it('shows current-year circulars, earlier years and the headline', async () => {
    const html = norm((await renderPage('index', q()))!);
    expect(html).toContain('⭐ Jamboree 2027 | ⭐ Results out');
    expect(html).toContain('<a href="app/circular/bg4.pdf" target="_blank"');
    const year = currentYear();
    expect(html).toContain(`Published on : ${dmy(`${year}-01-15 10:00:00`)}`);
    expect(dmy(`${year}-01-15 10:00:00`)).toBe(`15/01/${year}`);
    expect(html).toContain(`boy_girl_program_circular?year=${Number(year) - 1}`);
    expect(html).toContain('Notice Circular (');
    expect(html).toContain('<a href="app/circular/n5.pdf"');
    expect(html).not.toContain('n1.pdf'); // last year's notice is only a year link
  });
});

describe('pages with request input', () => {
  it('notice table JSON holds only notices and cannot break out of <script>', async () => {
    const html = (await renderPage('adult_training_circular', q()))!;
    const json = /const data = (\[.*?\]);/s.exec(html)![1];
    expect(JSON.parse(json)).toEqual([{ id: 1, name: 'Training </script><b>x', file: 'at2.pdf', date: '' }]);
    expect(json).not.toContain('</script>');
  });

  it('gallery and images', async () => {
    expect(await renderPage('gallery', q())).toContain('view_images?category_master_id=7');
    const imgs = (await renderPage('view_images', q('category_master_id=7')))!;
    expect(imgs).toContain('>Camps & Rallies</h2>');
    expect(imgs).toContain('data-title="Day &quot;1&quot;"');
    expect(imgs).toContain('app/gallery/default-bsg.jpg'); // empty image falls back
  });

  it('publications highlight only the requested year', async () => {
    const html = norm((await renderPage('publications', q('year=2026')))!);
    expect(html).toContain('href="publications?year=2026" class="btn btn_theme btn_md" style="width:100%; background:#1e3b77;"');
    expect(html).toContain('href="publications?year=2025" class="btn btn_theme btn_md" style="width:100%; background:green;"');
    expect(html).toContain(monthYear('2026-03-01'));
  });

  it('officer page shows only the requested officer', async () => {
    const template = readFileSync(join(PAGES, 'state_officers_information.html'), 'utf8');
    const block = (id: string) => new RegExp(`<!--if:${id}-->([\\s\\S]*?)<!--/if:${id}-->`).exec(template)![1];
    const html = (await renderPage('state_officers_information', q('id=manjula')))!;
    expect(html).toContain(block('manjula'));
    expect(html).not.toContain(block('nagesh'));
    expect((await renderPage('state_officers_information', q()))!).not.toContain(block('manjula'));
  });

  it('result lookup passes the ID as a query parameter, not SQL', async () => {
    calls.length = 0;
    const attack = "x' OR '1'='1";
    const html = (await renderPage('result', q(`unique_id=${encodeURIComponent(attack)}`)))!;
    expect(calls).toEqual([['resultByUniqueId', [attack]]]);
    expect(html).not.toContain('STUDENT ID');
    const ok = (await renderPage('result', q('unique_id=RP-1')))!;
    expect(ok).toContain('Congratulations! You have qualified');
    expect(ok).toContain('APPLICANT NAME : Asha &amp; Co');
  });

  it('region info maps the region, escapes request values and fills tables', async () => {
    const html = norm((await renderPage('region_info', q('regionId=GULBARGA&cubs=<script>alert(1)</script>')))!);
    expect(html).toContain('>KALABURAGI</h2>');
    expect(html).toContain('&lt;script&gt;alert(1)&lt;/script&gt;');
    expect(html).not.toContain('<script>alert(1)');
    expect(html).toContain('color: #212529;"> A. President </td>');
    expect(html).toContain('color: #9E9E9E;"> No Record Available </td>');
    expect(html).toContain('KA-12 - 2001-01-01');
    expect(html).toContain('<td>Unit Leader One</td>');
    const none = norm((await renderPage('region_info', q('regionId=NOWHERE')))!);
    expect(none).toContain('colspan="5" style="font-size: 14px;color: #9E9E9E;">No Record Available</td>');
  });

  it('register lists districts and states and shows the duplicate message', async () => {
    const html = (await renderPage('register', q('auth=d')))!;
    expect(html).toContain('<option value="3">Udupi</option>');
    expect(html).toContain('<option value="1">Karnataka</option>');
    expect(html).toContain('Duplicate mobile number.');
    expect(await renderPage('register', q())).not.toContain('Duplicate mobile number.');
  });
});

describe('routes', () => {
  const ctx = (page: string) => ({ params: Promise.resolve({ page }) });

  it('serves pages at clean URLs and the home page at /', async () => {
    const res = await GET(new Request('http://x/about_us'), ctx('about_us'));
    expect(res.status).toBe(200);
    expect(res.headers.get('content-type')).toContain('text/html');
    expect(await res.text()).toContain('About & History');
    expect((await HOME(new Request('http://x/'))).status).toBe(200);
  });

  it('redirects old .php addresses permanently, keeping the query', async () => {
    const res = await GET(new Request('http://x/notice.php?year=2025'), ctx('notice.php'));
    expect(res.status).toBe(308);
    expect(res.headers.get('location')).toBe('/notice?year=2025');
    const home = await GET(new Request('http://x/index.php'), ctx('index.php'));
    expect(home.headers.get('location')).toBe('/');
  });

  it('returns 404 for unknown pages and path tricks', async () => {
    for (const p of ['nope', '..%2Fpackage.json', 'about_us.html', '%2e%2e%2fincludes%2fhead']) {
      expect((await GET(new Request(`http://x/${p}`), ctx(p))).status).toBe(404);
    }
  });

  it('answers 503, not a crash, when the database is down', async () => {
    setDataSource({ ...fixtureData, circulars: () => Promise.reject(new Error('ECONNREFUSED')) });
    try {
      const res = await GET(new Request('http://x/notice'), ctx('notice'));
      expect(res.status).toBe(503);
      expect((await GET(new Request('http://x/about_us'), ctx('about_us'))).status).toBe(200);
      // The home page still shows, with empty circular boxes.
      const home = await HOME(new Request('http://x/'));
      expect(home.status).toBe(200);
      expect(await home.text()).toContain('</html>');
    } finally { setDataSource(fixtureData); }
  });

  it('contact form sends mail and answers like the PHP handler', async () => {
    const sent: any[] = [];
    setMailer(async m => { sent.push(m); });
    const form = new FormData();
    Object.entries({ name: 'Ravi <b>', email: 'ravi@example.com', subject: 'Hi\r\nBcc: x@y.z', message: 'Hello' })
      .forEach(([k, v]) => form.set(k, v));
    const res = await POST(new Request('http://x/send_mail', { method: 'POST', body: form }), ctx('send_mail'));
    expect(await res.text()).toContain("alert(\"Your message has been sent successfully.\")");
    expect(sent[0].subject).toBe('BS&G Karnataka Contact Form - Hi Bcc: x@y.z'); // no header injection
    expect(sent[0].replyTo).toBe('ravi@example.com');
    expect(sent[0].html).toContain('Ravi &lt;b&gt;');

    const bad = new FormData();
    Object.entries({ name: 'a', email: 'not-an-email', subject: 's', message: 'm' }).forEach(([k, v]) => bad.set(k, v));
    const r2 = await POST(new Request('http://x/send_mail.php', { method: 'POST', body: bad }), ctx('send_mail.php'));
    expect(await r2.text()).toContain('Invalid email address.');
  });

  it('subscribe form reports failure when mail cannot be sent', async () => {
    setMailer(async () => { throw new Error('smtp down'); });
    const form = new FormData(); form.set('subscribe', 'a@b.co');
    const res = await POST(new Request('http://x/subscribe.php', { method: 'POST', body: form }), ctx('subscribe.php'));
    expect(await res.text()).toContain('Your subscription has failed. Please contact: 8884184240');
  });
});
