// What the converted pages call for things PHP got from includes, classes and
// request-bound built-ins: include(), new User(), $obj->method(), header(), ...
//
// Security changes from the PHP live here, at the one place every page goes
// through to reach the database:
//  - passwords are stored as bcrypt(md5(password)) instead of a bare md5;
//    old md5-only rows still log in and are upgraded on first login.
//  - login looks the user up by mobile number with a parameterized query and
//    checks the password in code (the PHP query was injectable).
//  - changePassword only changes the signed-in user's own password, unless the
//    signed-in user is super_admin (the PHP trusted a user_id from the form).
import bcrypt from 'bcryptjs';
import { readFile } from 'node:fs/promises';
import * as lib from '../lib';
import { list, affected } from './db';
import { str, date, strtotime } from './php';
import type { Ctx } from './ctx';

const LIB = Symbol('User');
type UserObject = { [LIB]: true };

/** md5 hash -> stored form. */
/**
 * bcrypt hashes are 60 characters. Until sql/001-portal-passwords.sql has
 * widened users.password, keep storing md5 so nobody gets locked out.
 */
let bcryptFits: Promise<boolean> | null = null;
export function resetPasswordColumnCheck() { bcryptFits = null; }
function passwordColumnFitsBcrypt(): Promise<boolean> {
  bcryptFits ??= list("SELECT CHARACTER_MAXIMUM_LENGTH AS len FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'password'", [])
    .then(rows => {
      const ok = Number(rows[0]?.len ?? 0) >= 60;
      if (!ok) console.warn('[portal] users.password is too short for bcrypt; run sql/001-portal-passwords.sql. Passwords stay md5 until then.');
      return ok;
    })
    .catch(() => { bcryptFits = null; return false; });
  return bcryptFits;
}

/** md5 hash -> the value to store: bcrypt when the column can hold it. */
export async function storedPassword(md5hex: unknown): Promise<string> {
  return (await passwordColumnFitsBcrypt()) ? hashPassword(md5hex) : str(md5hex);
}

export function hashPassword(md5hex: unknown): string {
  return bcrypt.hashSync(str(md5hex), 10);
}

/** Does the stored value match this md5 hash? Accepts legacy md5-only rows. */
export function checkPassword(md5hex: string, stored: string): { ok: boolean; legacy: boolean } {
  if (/^\$2[aby]\$/.test(stored)) return { ok: bcrypt.compareSync(md5hex, stored), legacy: false };
  const ok = stored.length === md5hex.length && stored.toLowerCase() === md5hex.toLowerCase();
  return { ok, legacy: ok };
}

// Failed logins per mobile number: after 10 in 15 minutes, refuse for the rest of the window.
const failures = new Map<string, { count: number; since: number }>();
const WINDOW_MS = 15 * 60_000, MAX_FAILURES = 10;

async function loginLookup(mobile: unknown, md5hex: unknown) {
  const key = str(mobile), now = Date.now();
  const f = failures.get(key);
  if (f && now - f.since > WINDOW_MS) failures.delete(key);
  if ((failures.get(key)?.count ?? 0) >= MAX_FAILURES) return [];
  const found = await findLogin(mobile, md5hex);
  if (found.length) failures.delete(key);
  else {
    const cur = failures.get(key) ?? { count: 0, since: now };
    cur.count++;
    failures.set(key, cur);
    if (failures.size > 10_000) failures.delete(failures.keys().next().value!);
  }
  return found;
}

async function findLogin(mobile: unknown, md5hex: unknown) {
  const rows = await list("SELECT * FROM `users` WHERE `mobile_no` = ? AND status='yes'", [str(mobile)]);
  for (const row of rows) {
    const { ok, legacy } = checkPassword(str(md5hex), str(row.password));
    if (!ok) continue;
    if (legacy && await passwordColumnFitsBcrypt()) {
      await affected('UPDATE users SET password = ? WHERE `user_id` = ?', [hashPassword(md5hex), str(row.user_id)]);
    }
    return [row];
  }
  return [];
}

// Index of the password argument of each library function that stores one.
const PASSWORD_ARG: Record<string, number> = {
  changePassword: 0, addUser: 3, addMemberResgistrationUser: 2, addLocalMemberUser: 3, addUserSchool: 3,
};

export async function method(c: Ctx, obj: any, name: string, args: unknown[]): Promise<any> {
  if (obj instanceof PhpDateTime) return obj.call(name, args);
  if (!obj || !obj[LIB]) throw new Error(`method ${name}() called on a non-object`);
  if (name === 'userLoginValidation') return loginLookup(args[0], args[1]);
  if (name in PASSWORD_ARG) {
    args = [...args];
    const i = PASSWORD_ARG[name];
    args[i] = await storedPassword(args[i]);
    if (name === 'changePassword' && str(c.SESSION.role) !== 'super_admin') args[1] = c.SESSION.user_id;
  }
  const fn = (lib as Record<string, any>)[name];
  if (typeof fn !== 'function') throw new Error(`unknown library function ${name}()`);
  return fn(...args);
}

class PhpDateTime {
  constructor(private ts: number) {}
  call(name: string, args: unknown[]) {
    if (name === 'format') return date(args[0], this.ts);
    if (name === 'getTimestamp') return this.ts;
    throw new Error(`DateTime::${name}() is not supported`);
  }
}

/** SpreadsheetReader: rows of the first sheet of an .xls/.xlsx file, as strings. */
async function readSpreadsheet(c: Ctx, path: unknown): Promise<string[][]> {
  const disk = c.path(path);
  if (!disk) return [];
  const XLSX = await import('xlsx');
  const book = XLSX.read(await readFile(/*turbopackIgnore: true*/ disk), { type: 'buffer', cellDates: false });
  const sheet = book.Sheets[book.SheetNames[0]];
  if (!sheet) return [];
  return XLSX.utils.sheet_to_json<string[]>(sheet, { header: 1, raw: false, defval: '', blankrows: false });
}

export async function newObject(c: Ctx, name: string, args: unknown[]): Promise<any> {
  switch (name.toLowerCase()) {
    case 'user': return { [LIB]: true } as UserObject;
    case 'datetime': {
      const t = args[0] == null || str(args[0]) === '' ? Math.floor(Date.now() / 1000) : strtotime(args[0]);
      return new PhpDateTime(t === false ? Math.floor(Date.now() / 1000) : t);
    }
    case 'spreadsheetreader': return readSpreadsheet(c, args[0]);
    default: throw new Error(`class ${name} is not supported`);
  }
}

export function constant(c: Ctx, name: string): any {
  switch (name) {
    case 'ENT_QUOTES': return 3;
    case 'E_ALL': return 32767;
    case 'BASE_URL': return `${c.SERVER.REQUEST_SCHEME ?? 'https'}://${c.SERVER.HTTP_HOST}/`;
    default: throw new Error(`constant ${name} is not supported`);
  }
}

/** True when the request has a signed-in portal user. */
export function signedIn(c: Ctx): boolean {
  return c.SESSION.user_id != null && c.SESSION.user_name != null && c.SESSION.role != null;
}

export async function include(c: Ctx, target: string): Promise<void> {
  switch (target) {
    case 'scouts_guides_config_file/scouts_guides_constant.php':
      c.header('Cache-Control: no-cache, must-revalidate');
      c.header('Pragma: no-cache');
      c.header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
      return;
    case 'scouts_guides_config_file/scouts_guides_user_auth.php':
    case 'scouts_guides_config_file/scouts_guides_user_auth_copy.php':
      // The PHP redirected but kept rendering the page; stop here instead.
      if (!signedIn(c)) { c.header('Location: /app/scouts_guides_logout/'); c.exit(); }
      return;
    case 'scouts_guides_config_file/scouts_guides_db_connection.php':
    case 'scouts_guides_library_file/scouts_guides_user.php':
    case 'phpqrcode/qrlib.php':
    case 'vendor/php-excel-reader/excel_reader2.php':
    case 'vendor/SpreadsheetReader.php':
    case 'tcpdf/tcpdf.php':
      return;
  }
  const { pages } = await import('../pages/_registry');
  const load = pages[target];
  if (!load) throw new Error(`include of unknown file ${target}`);
  await (await load()).default(c);
}

export async function fn(c: Ctx, name: string, args: unknown[]): Promise<any> {
  switch (name) {
    case 'header': return c.header(args[0]);
    case 'move_uploaded_file': return c.move_uploaded_file(args[0], args[1]);
    case 'file_exists': return c.uploaded(args[0]) ? true : c.file_exists(args[0]);
    case 'mkdir': return c.mkdir(args[0]);
    case 'session_destroy': case 'session_unset': return c.destroySession();
    case 'session_start': return true;
    case 'file_get_contents': {
      const p = str(args[0]);
      if (!/^https?:\/\//i.test(p)) {
        const disk = c.path(p);
        return disk ? readFile(/*turbopackIgnore: true*/ disk, 'utf8').catch(() => false) : false;
      }
      // Only the Maps geocoder is fetched (addEvent). Its key now comes from the
      // environment instead of the source code.
      let url: URL;
      try { url = new URL(p); } catch { return false; }
      if (url.hostname !== 'maps.googleapis.com') return false;
      const key = process.env.GOOGLE_MAPS_API_KEY;
      if (!key) return false;
      url.searchParams.set('key', key);
      try { const r = await fetch(url, { signal: AbortSignal.timeout(10_000) }); return r.ok ? await r.text() : false; } catch { return false; }
    }
    default: throw new Error(`function ${name}() is not supported`);
  }
}
