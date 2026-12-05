// Member portal (/app): access rules, login, password handling, uploads, the
// report card PDF, and a smoke run of every converted page.
import { describe, it, expect, beforeEach, beforeAll } from 'vitest';
import { mkdtempSync, readFileSync, existsSync, readdirSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { createHash } from 'node:crypto';
import bcrypt from 'bcryptjs';
import sharp from 'sharp';
import { setExecutor } from '@/portal/runtime/db';
import { handlePortal, decide } from '@/portal/handler';
import { writeSession } from '@/portal/runtime/session';
import { resetPasswordColumnCheck } from '@/portal/runtime/bridge';
import { pages } from '@/portal/pages/_registry';

const md5 = (s: string) => createHash('md5').update(s).digest('hex');
const UPLOADS = mkdtempSync(join(tmpdir(), 'bsg-portal-'));
process.env.UPLOAD_ROOT = UPLOADS;

type Query = { sql: string; params: unknown[] };
let queries: Query[] = [];
let answer: (sql: string, params: unknown[]) => any = () => [];
let columnLength = '255'; // users.password, as after sql/001-portal-passwords.sql

beforeAll(() => {
  setExecutor(async (sql, params) => {
    queries.push({ sql, params });
    const r = answer(sql, params);
    if (r !== undefined) return r;
    if (/information_schema/.test(sql)) return [{ len: columnLength }];
    return /^\s*(UPDATE|DELETE)/i.test(sql) ? { affectedRows: 1 } : /^\s*INSERT/i.test(sql) ? { insertId: 1, affectedRows: 1 } : [];
  });
});
beforeEach(() => { queries = []; answer = () => undefined; columnLength = '255'; resetPasswordColumnCheck(); });

const cookieFor = (s: Record<string, any>) => writeSession(s, false).split(';')[0];
const admin = { user_id: '1', user_name: 'admin', member_details_id: '1', role: 'super_admin' };
const member = { user_id: '42', user_name: 'asha', member_details_id: '7', role: 'member' };

/** Tests name scripts by their PHP file; the portal serves them at clean URLs. */
const clean = (path: string) => path.replace(/(^|\/)index\.php/, '$1').replace(/\.php(?=\?|$)/, '');

async function get(path: string, session?: Record<string, any>, raw = false) {
  const url = new URL('http://localhost/app/' + (raw ? path : clean(path)));
  const req = new Request(url, { headers: session ? { cookie: cookieFor(session) } : {} });
  return handlePortal(req, url.pathname.replace(/^\/app\/?/, '').split('/').filter(Boolean));
}
async function post(path: string, body: FormData | URLSearchParams, session?: Record<string, any>) {
  const url = new URL('http://localhost/app/' + clean(path));
  const req = new Request(url, { method: 'POST', body, headers: session ? { cookie: cookieFor(session) } : {} });
  return handlePortal(req, url.pathname.replace(/^\/app\/?/, '').split('/').filter(Boolean));
}
const ACTION = 'scouts_guides_actions_file/scouts_guides_user_action.php';

describe('addresses', () => {
  it('redirects old .php addresses to clean ones, keeping POST', async () => {
    const res = await get('add_state.php?x=1', admin, true);
    expect(res.status).toBe(308);
    expect(res.headers.get('location')).toBe('/app/add_state?x=1');
    expect((await get('index.php', undefined, true)).headers.get('location')).toBe('/app/');
    expect((await get('scouts_guides_logout/index.php', undefined, true)).headers.get('location')).toBe('/app/scouts_guides_logout/');
  });
  it('adds the slash to folders, which relative links need', async () => {
    const url = new URL('http://localhost/app/scouts_guides_logout');
    const res = await handlePortal(new Request(url), ['scouts_guides_logout']);
    expect(res.headers.get('location')).toBe('/app/scouts_guides_logout/');
  });
  it('prints clean links in pages', async () => {
    const html = await (await get('dashboard.php', admin)).text();
    expect(html).toContain('href="add_state"');
    expect(html).not.toMatch(/href="[a-z_]+\.php/);
  });
});

describe('access rules', () => {
  it('sends visitors to the login page', () => {
    expect(decide('dashboard.php', {}, null)).toBe('login');
    expect(decide(ACTION, {}, 'deleteState')).toBe('login');
  });
  it('keeps the login page and public registration actions open', () => {
    expect(decide('index.php', {}, null)).toBe('ok');
    expect(decide(ACTION, {}, 'userLoginValidation')).toBe('ok');
    expect(decide(ACTION, {}, 'addExistingMember')).toBe('ok');
    expect(decide('scouts_guides_actions_file/getdistrict.php', {}, null)).toBe('ok');
  });
  it('limits each role to what its menu reaches', () => {
    expect(decide('add_state.php', member, null)).toBe('forbidden');
    expect(decide(ACTION, member, 'deleteState')).toBe('forbidden');
    expect(decide(ACTION, member, 'addUser')).toBe('forbidden');
    expect(decide('member_dashboard.php', member, null)).toBe('ok');
    expect(decide(ACTION, member, 'changePassword')).toBe('ok');
    expect(decide('add_school.php', { ...member, role: 'local_association' }, null)).toBe('ok');
    expect(decide('add_state.php', { ...member, role: 'district_association' }, null)).toBe('forbidden');
  });
  it('lets super_admin use everything', () => {
    expect(decide('add_state.php', admin, null)).toBe('ok');
    expect(decide(ACTION, admin, 'deleteState')).toBe('ok');
  });
  it('rejects a tampered session cookie', async () => {
    const forged = cookieFor(member).replace(/\.[^.]+$/, '.AAAA');
    const url = new URL('http://localhost/app/member_dashboard');
    const res = await handlePortal(new Request(url, { headers: { cookie: forged } }), ['member_dashboard']);
    expect(res.status).toBe(302);
    expect(res.headers.get('location')).toBe('/app/scouts_guides_logout/');
  });
  it('returns 403 for a page outside the role', async () => {
    const res = await get('add_state.php', member);
    expect(res.status).toBe(403);
  });
});

describe('login and passwords', () => {
  const row = (password: string) => ({ user_id: '42', user_name: 'asha', member_details_id: '7', role: 'member', password, mobile_no: '9999' });

  it('logs in with an old md5 password and upgrades it to bcrypt', async () => {
    answer = sql => (/FROM `users`/.test(sql) ? [row(md5('secret'))] : undefined);
    const res = await post(`${ACTION}?f=userLoginValidation`, new URLSearchParams({ mobile_no: '9999', password: 'secret' }));
    expect(res.headers.get('location')).toBe('../member_dashboard?auth=s');
    expect(res.headers.get('set-cookie')).toMatch(/^bsg_portal=.+HttpOnly; SameSite=Strict/);
    const upgrade = queries.find(q => /UPDATE users SET password/.test(q.sql))!;
    expect(bcrypt.compareSync(md5('secret'), String(upgrade.params[0]))).toBe(true);
    expect(upgrade.params[1]).toBe('42');
  });

  it('keeps md5 while users.password is too short for bcrypt', async () => {
    columnLength = '50';
    answer = sql => (/FROM `users`/.test(sql) ? [row(md5('secret'))] : undefined);
    const res = await post(`${ACTION}?f=userLoginValidation`, new URLSearchParams({ mobile_no: '9999', password: 'secret' }));
    expect(res.headers.get('location')).toBe('../member_dashboard?auth=s');
    expect(queries.some(q => /UPDATE users SET password/.test(q.sql))).toBe(false);
    await post(`${ACTION}?f=changePassword`, new URLSearchParams({ password: 'n3w' }), member);
    expect(queries.find(q => /UPDATE users SET password/.test(q.sql))!.params[0]).toBe(md5('n3w'));
  });

  it('logs in with a bcrypt password', async () => {
    answer = sql => (/FROM `users`/.test(sql) ? [{ ...row(bcrypt.hashSync(md5('secret'), 4)), role: 'school' }] : undefined);
    const res = await post(`${ACTION}?f=userLoginValidation`, new URLSearchParams({ mobile_no: '9999', password: 'secret' }));
    expect(res.headers.get('location')).toBe('../dashboard?auth=s');
  });

  it('refuses a wrong password and keeps SQL out of the query text', async () => {
    answer = sql => (/FROM `users`/.test(sql) ? [row(md5('secret'))] : undefined);
    const res = await post(`${ACTION}?f=userLoginValidation`, new URLSearchParams({ mobile_no: "' OR '1'='1", password: "' OR '1'='1" }));
    expect(res.headers.get('location')).toBe('../?auth=f');
    expect(queries[0].sql).not.toContain("'1'='1");
    expect(queries[0].params).toEqual(["' OR '1'='1"]);
  });

  it('stops accepting passwords after 10 failures', async () => {
    answer = sql => (/FROM `users`/.test(sql) ? [row(md5('secret'))] : undefined);
    const body = (p: string) => new URLSearchParams({ mobile_no: '5555', password: p });
    for (let i = 0; i < 10; i++) await post(`${ACTION}?f=userLoginValidation`, body('wrong'));
    const res = await post(`${ACTION}?f=userLoginValidation`, body('secret'));
    expect(res.headers.get('location')).toBe('../?auth=f');
  });

  it('changes only the signed-in user\'s password, stored as bcrypt', async () => {
    const res = await post(`${ACTION}?f=changePassword`, new URLSearchParams({ password: 'n3w', user_id: '1' }), member);
    expect(res.headers.get('location')).toBe('../change_password?auth=s');
    const q = queries.find(x => /UPDATE users SET password/.test(x.sql))!;
    expect(q.params[1]).toBe('42');
    expect(bcrypt.compareSync(md5('n3w'), String(q.params[0]))).toBe(true);
  });

  it('logs out by clearing the cookie', async () => {
    const res = await get('scouts_guides_logout/', member);
    expect(res.headers.get('location')).toBe('../?auth=lo');
    expect(res.headers.get('set-cookie')).toMatch(/Max-Age=0/);
  });
});

describe('pages', () => {
  it('renders the admin dashboard with the admin menu', async () => {
    const res = await get('dashboard.php', admin);
    expect(res.status).toBe(200);
    const html = await res.text();
    expect(html).toContain('Add State Master');
    expect(html).toContain('</html>');
  });

  it('escapes database text printed into pages', async () => {
    answer = sql => (/state_master/.test(sql) && /^\s*SELECT/i.test(sql)
      ? [{ state_master_id: '1', state_name: '<img src=x onerror=alert(1)>', state_code: 'KA', status: 'yes', created_date: '2026-01-01' }]
      : undefined);
    const html = await (await get('view_state.php', admin)).text();
    expect(html).toContain('&lt;img src=x onerror=alert(1)&gt;');
    expect(html).not.toContain('<img src=x');
  });

  it('runs every converted page without an error', async () => {
    const failed: string[] = [];
    for (const rel of Object.keys(pages)) {
      if (rel.startsWith('scouts_guides_includes_file/') || rel === 'create_member_report_card_pdf.php') continue;
      const res = await get(rel, admin);
      if (res.status >= 500) failed.push(rel);
    }
    expect(failed).toEqual([]);
  }, 120_000);

  it('runs every converted page with rows in every table', async () => {
    // One row per query whose every column reads as "1", so loops and branches run.
    const anyRow = () => new Proxy({}, {
      get: (_t, k) => (typeof k === 'string' ? '1' : undefined),
      has: (_t, k) => typeof k === 'string',
      ownKeys: () => ['id', 'name'],
      getOwnPropertyDescriptor: () => ({ enumerable: true, configurable: true, value: '1' }),
    });
    answer = sql => (/^\s*SELECT/i.test(sql) ? [anyRow()] : undefined);
    const failed: string[] = [];
    for (const rel of Object.keys(pages)) {
      if (rel.startsWith('scouts_guides_includes_file/') || rel === 'create_member_report_card_pdf.php') continue;
      for (const role of ['super_admin', 'district_association', 'local_association', 'school', 'member']) {
        const res = await get(rel + '?id=1&f=x', { ...admin, role });
        if (res.status >= 500) failed.push(`${rel} as ${role}`);
      }
    }
    expect(failed).toEqual([]);
  }, 300_000);

  it('runs every action of the actions file', async () => {
    const src = readFileSync(join(__dirname, '..', '..', 'app', ACTION), 'utf8');
    const actions = [...src.matchAll(/case\s+'([A-Za-z_]+)'\s*:/g)].map(m => m[1]).filter(f => f !== 'upload');
    expect(actions.length).toBeGreaterThan(80);
    answer = sql => (/^\s*SELECT/i.test(sql) ? [{ user_id: '1', role: 'member', password: 'x', district_association_master_id: '1', local_association_master_id: '1' }] : undefined);
    const failed: string[] = [];
    for (const f of actions) {
      const form = new URLSearchParams({ id: '1', user_id: '1', password: 'p', mobile_no: '1', 'state_name[]': 'S' });
      const res = await post(`${ACTION}?f=${f}`, form, admin);
      if (res.status >= 500) failed.push(f);
    }
    expect(failed).toEqual([]);
  }, 300_000);
});

describe('uploads', () => {
  it('shrinks gallery photos to 800px and records them', async () => {
    const png = await sharp({ create: { width: 1600, height: 900, channels: 3, background: '#2a6' } }).png().toBuffer();
    const form = new FormData();
    form.append('category_master_id', '3');
    form.append('user_id', '1');
    form.append('name[]', 'Camp');
    form.append('description[]', 'Day one');
    form.append('image_path[]', new File([png], 'camp.png', { type: 'image/png' }));
    form.append('image_path[]', new File([Buffer.from('<?php echo 1;')], 'evil.php', { type: 'image/png' }));
    const res = await post(`${ACTION}?f=addGallery`, form, admin);
    expect(res.headers.get('location')).toBe('../add_gallery?auth=s');
    const saved = readdirSync(join(UPLOADS, 'gallery'));
    expect(saved).toHaveLength(1);
    expect(saved[0]).toMatch(/^\d{17}_0\.png$/);
    expect((await sharp(join(UPLOADS, 'gallery', saved[0])).metadata()).width).toBe(800);
    const ins = queries.find(q => /INSERT INTO `gallery/i.test(q.sql))!;
    expect(ins.params.slice(0, 4)).toEqual(['3', 'Camp', 'Day one', saved[0]]);
  });

  it('imports schools from an Excel sheet', async () => {
    const XLSX = await import('xlsx');
    const sheet = XLSX.utils.aoa_to_sheet([
      ['state', 'district', 'local', 'taluk', 'name', 'area', 'unit', 'email', 'address'], // header row, skipped
      ['11', '3', '4', 'Aland', 'Govt School', 'school', 'scout', 'a@b.c', 'Main road'],
      ['11', '3', '4', 'Afzalpur', 'Model College', 'college', 'rover', 'd@e.f', 'Bus stand'],
    ]);
    const book = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(book, sheet, 'Sheet1');
    const data = XLSX.write(book, { type: 'buffer', bookType: 'xlsx' });
    const form = new FormData();
    form.append('upload_school', new File([data], 'schools.xlsx', { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
    await post(`${ACTION}?f=uploadSchool`, form, admin);
    const inserts = queries.filter(q => /^\s*INSERT/i.test(q.sql));
    expect(inserts.length).toBeGreaterThanOrEqual(2);
    expect(JSON.stringify(inserts.map(q => q.params))).toContain('Model College');
  });

  it('serves uploaded files but never code or config', async () => {
    expect((await get('gallery/../scouts_guides_config_file/scouts_guides_db_connection.php')).status).toBe(404);
    expect((await get('scouts_guides_config_file/scouts_guides_db_connection.php')).status).toBe(404);
    const saved = readdirSync(join(UPLOADS, 'gallery'))[0];
    const res = await get('gallery/' + saved);
    expect(res.status).toBe(200);
    expect(res.headers.get('content-type')).toBe('image/png');
  });
});

describe('report card PDF', () => {
  it('writes the progress card and redirects to the viewer', async () => {
    answer = (sql) => {
      if (/member_details/.test(sql) && !/result/i.test(sql)) return [{ member_type: 'cub', member_name: 'Ravi', father_name: 'F', mother_name: 'M', dob: '2015-01-01' }];
      if (/subject/i.test(sql) && /GROUP BY|DISTINCT/i.test(sql)) return [{ exam_name: 'Tara' }];
      if (/subject/i.test(sql)) return [{ subject_id: '1', group_no: '1', subject_title: 'Prayer', subject_name: 'Know the prayer', date_of_passing: '', examiner_signature: '' }];
      return undefined;
    };
    const res = await get('create_member_report_card_pdf.php?member_details_id=7', admin);
    const loc = res.headers.get('location')!;
    expect(loc).toMatch(/^view_pdf\?file=\d{14}\.pdf$/);
    const file = join(UPLOADS, 'progress_card', loc.split('=')[1]);
    expect(existsSync(file)).toBe(true);
    expect(readFileSync(file).subarray(0, 5).toString()).toBe('%PDF-');
  });
});
