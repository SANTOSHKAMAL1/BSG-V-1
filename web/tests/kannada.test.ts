// The Kannada site (/kannada/). Pages saved from the live PHP site are in
// tests/fixtures/kannada; each test rebuilds the page from the data shown on it
// and checks the Next.js output is the same, byte for byte, apart from clean
// links. Set KANNADA_LIVE=<folder of saved region_info pages> to check more.
import { describe, it, expect, afterEach } from 'vitest';
import { readFileSync, readdirSync, existsSync } from 'node:fs';
import { join } from 'node:path';
import { renderPage } from '@/lib/render';
import { setDataSource, type Row } from '@/lib/data';
import { GET } from '@/app/kannada/[[...page]]/route';
import { fixtureData } from './fixtures';
// @ts-expect-error plain JS module shared with the build scripts
import { cleanUrls, knownPages } from '../scripts/clean-urls.mjs';

const FIX = join(__dirname, 'fixtures', 'kannada');
const KNOWN = knownPages();
const q = (s = '') => ({ query: new URLSearchParams(s) });

/** A live page as the new site should print it: no hosting script, clean links. */
function expected(file: string, path = FIX) {
  const html = readFileSync(join(path, file), 'utf8')
    .replace(/<script>'undefined'=== typeof _trfq[\s\S]*?tccl\.min\.js'><\/script>/, '')
    .replace('action="app/scouts_guides_actions_file/', 'action="../app/scouts_guides_actions_file/');
  return cleanUrls(html, 'kannada', KNOWN);
}

afterEach(() => setDataSource(fixtureData));

describe('static pages', () => {
  it('has every Kannada page', () => {
    const pages = readdirSync(join(__dirname, '..', 'content', 'kannada', 'pages'));
    expect(pages.length).toBeGreaterThanOrEqual(149);
  });
  it('renders about_us exactly as the live site', async () => {
    expect(await renderPage('about_us', q(), 'kn')).toBe(expected('about_us.html'));
  });
  const crawl = process.env.KANNADA_CRAWL; // the folder scripts/crawl-kannada.mjs wrote
  it.runIf(crawl && existsSync(crawl!))('renders every static page exactly as the live site', async () => {
    const dynamic = new Set(['register', 'region_info', 'state_officers_information', 'send_mail']);
    let n = 0;
    for (const f of readdirSync(crawl!).filter(f => f.endsWith('.php'))) {
      const name = f.slice(0, -4);
      if (dynamic.has(name)) continue;
      expect(await renderPage(name, q(), 'kn'), name).toBe(expected(f, crawl!));
      n++;
    }
    expect(n).toBeGreaterThan(140);
  });
  it('leaves no markers or .php links in any page', async () => {
    for (const f of readdirSync(join(__dirname, '..', 'content', 'kannada', 'pages'))) {
      const name = f.replace(/\.html$/, '');
      const html = (await renderPage(name, q('id=manjula&regionId=BIDAR'), 'kn'))!;
      expect(html, name).not.toMatch(/<!--(shell|slot|if|\/if):/);
      expect(html, name).not.toMatch(/(href|action|src)="(?!https?:)[^"]*\.php/);
    }
  });
});

/** Values shown in a live region page, turned back into database rows. */
function regionData(html: string) {
  const cells = (part: string) => [...part.matchAll(/<td (?:colspan="\d" )?style="font-size: 14px; color: #(212529|9E9E9E);">\r\n {40}([\s\S]*?) {36}<\/td>/g)]
    .map(m => (m[1] === '212529' ? m[2] : ''));
  const daStart = html.indexOf('ದಿನಾಂಕ</th>'), localStart = html.indexOf('<th>ವಿಳಾಸ</th>');
  const da = cells(html.slice(daStart, localStart));
  const locals = cells(html.slice(localStart));
  const found = da.length === 10;
  const charter = da[7] ?? '';
  const cut = charter.lastIndexOf(' - ');
  const row: Row = found ? {
    district_master_id: '99', district_name: da[0], district_chief_commissioner_name: da[1], district_chief_commissioner_mobile: da[2],
    district_secretary_name: da[4], district_secretary_mobile: da[5],
    district_charter_no: cut < 0 ? charter : charter.slice(0, cut), district_charter_no_date: cut < 0 ? '' : charter.slice(cut + 3),
    district_chief_commissioner_address: da[8], district_secretary_address: da[9],
  } : {};
  const localRows: Row[] = [];
  for (let i = 0; i + 5 <= locals.length; i += 5) {
    const [n, s, m, w, a] = locals.slice(i, i + 5);
    localRows.push({ local_association_name: n, local_association_secretary: s, local_association_mobile_number: m,
      local_association_whatups_number: w, local_association_address: a });
  }
  return { found, row, localRows };
}

function useRegionData(html: string) {
  const { found, row, localRows } = regionData(html);
  setDataSource({
    ...fixtureData,
    districtAssociationsByName: async () => (found ? [row] : []),
    localAssociationsByDistrict: async id => (String(id) === '99' ? localRows : []),
  });
}

describe('region_info', () => {
  it('matches the live page for a district with data', async () => {
    useRegionData(readFileSync(join(FIX, 'region_info.BIDAR.html'), 'utf8'));
    expect(await renderPage('region_info', q('regionId=BIDAR'), 'kn')).toBe(expected('region_info.BIDAR.html'));
  });
  it('matches the live page for a district without data, showing the map counts', async () => {
    useRegionData(readFileSync(join(FIX, 'region_info.marker.html'), 'utf8'));
    const query = 'regionId=GULBARGA&bunnies=QB1&cubs=QC2&bulbul=QL3&scouts=QS4&guides=QG5&rangers=QR6&rovers=QV7';
    expect(await renderPage('region_info', q(query), 'kn')).toBe(expected('region_info.marker.html'));
  });
  it('escapes values from the address bar', async () => {
    useRegionData(readFileSync(join(FIX, 'region_info.marker.html'), 'utf8'));
    const html = (await renderPage('region_info', q('regionId=<b>x&cubs=<script>'), 'kn'))!;
    expect(html).toContain('&lt;b&gt;x');
    expect(html).toContain('<td>&lt;script&gt;</td>');
  });
  const live = process.env.KANNADA_LIVE;
  it.runIf(live && existsSync(live!))('matches every saved live region page', async () => {
    for (const f of readdirSync(live!).filter(f => f.startsWith('kn-'))) {
      const html = readFileSync(join(live!, f), 'utf8');
      useRegionData(html);
      const id = f.slice(3, -5);
      expect(await renderPage('region_info', q('regionId=' + id), 'kn'), id).toBe(expected(f, live!));
    }
  });
});

describe('register', () => {
  const options = (html: string, select: string) => {
    const at = html.indexOf(`name="${select}"`);
    const part = html.slice(at, html.indexOf('</select>', at));
    return [...part.matchAll(/<option value="(\d+)">([^<]*)<\/option>/g)].map(m => [m[1], m[2]]);
  };
  const live = readFileSync(join(FIX, 'register.html'), 'utf8');
  const useRegisterData = () => setDataSource({
    ...fixtureData,
    districtAssociations: async () => options(live, 'district_association').map(([id, name]) => ({ district_association_master_id: id, district_association_name: name })),
    states: async () => options(live, 'state_master_id').map(([id, name]) => ({ state_master_id: id, state_name: name })),
  });
  it('matches the live page', async () => {
    useRegisterData();
    expect(await renderPage('register', q(), 'kn')).toBe(expected('register.html'));
  });
  it('shows the Kannada error message for ?auth=f', async () => {
    useRegisterData();
    expect(await renderPage('register', q('auth=f'), 'kn')).toBe(expected('register.auth-f.html'));
  });
  it('posts the form to the portal (the live page pointed at a missing address)', async () => {
    useRegisterData();
    expect(await renderPage('register', q(), 'kn')).toContain('action="../app/scouts_guides_actions_file/scouts_guides_user_action?f=addExistingMember"');
  });
});

describe('state officers', () => {
  it('shows the chosen officer', async () => {
    expect(await renderPage('state_officers_information', q('id=manjula'), 'kn')).toBe(expected('state_officers_information.manjula.html'));
  });
});

describe('routes', () => {
  const ctx = (page?: string[]) => ({ params: Promise.resolve({ page }) });
  it('serves the home page at /kannada/ and adds the slash', async () => {
    expect((await GET(new Request('http://x/kannada/'), ctx())).status).toBe(200);
    const res = await GET(new Request('http://x/kannada'), ctx());
    expect(res.headers.get('location')).toBe('/kannada/');
  });
  it('redirects old .php addresses', async () => {
    const res = await GET(new Request('http://x/kannada/about_us.php?a=1'), ctx(['about_us.php']));
    expect(res.status).toBe(308);
    expect(res.headers.get('location')).toBe('/kannada/about_us?a=1');
    expect((await GET(new Request('http://x/kannada/index.php'), ctx(['index.php']))).headers.get('location')).toBe('/kannada/');
  });
  it('serves pages, including names with spaces', async () => {
    expect((await GET(new Request('http://x/kannada/about_us'), ctx(['about_us']))).status).toBe(200);
    const name = 'kondajji_basappa%20state_training_committee';
    expect((await GET(new Request('http://x/kannada/' + name), ctx([name]))).status).toBe(200);
    expect((await GET(new Request('http://x/kannada/nope'), ctx(['nope']))).status).toBe(404);
  });
});
