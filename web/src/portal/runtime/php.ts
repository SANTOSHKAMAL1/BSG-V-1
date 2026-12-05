// PHP built-ins and value semantics used by the converted portal code.
// Only what the portal actually uses is implemented, with PHP 8 behaviour.
import { createHash, randomInt } from 'node:crypto';

const BACKSLASH = String.fromCharCode(92);
export type PhpArray = any[] | Record<string, any>;

// ---------- conversions and comparisons ----------

export function str(v: unknown): string {
  if (v == null || v === false) return '';
  if (v === true) return '1';
  if (typeof v === 'number') return Number.isInteger(v) ? String(v) : String(Math.round(v * 1e14) / 1e14);
  if (typeof v === 'object') return 'Array';
  return String(v);
}

const NUMERIC = /^\s*[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?\s*$/;
export const isNumeric = (v: unknown) => typeof v === 'number' || (typeof v === 'string' && NUMERIC.test(v));

export function num(v: unknown): number {
  if (typeof v === 'number') return v;
  if (v == null || v === false) return 0;
  if (v === true) return 1;
  const m = /^\s*[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?/.exec(String(v));
  return m ? Number(m[0]) : 0;
}

export function truthy(v: unknown): boolean {
  if (v == null || v === false || v === 0 || v === '' || v === '0') return false;
  if (Array.isArray(v)) return v.length > 0;
  if (typeof v === 'object') return Object.keys(v as object).length > 0;
  return true;
}

/** PHP 8 loose equality (==). */
export function eq(a: unknown, b: unknown): boolean {
  if (a === b) return true;
  if (a == null && b == null) return true;
  if (typeof a === 'boolean' || typeof b === 'boolean' || a == null || b == null) {
    if ((a == null && typeof b === 'string') || (b == null && typeof a === 'string')) return str(a) === str(b);
    return truthy(a) === truthy(b);
  }
  // PHP 8: an array never loosely equals a number or a string.
  if ((typeof a === 'object') !== (typeof b === 'object')) return false;
  if (typeof a === 'number' || typeof b === 'number') {
    const other = typeof a === 'number' ? b : a;
    if (typeof other === 'string' && !isNumeric(other)) return str(a) === str(b);
    return num(a) === num(b);
  }
  if (typeof a === 'string' && typeof b === 'string') {
    if (isNumeric(a) && isNumeric(b)) return Number(a) === Number(b);
    return a === b;
  }
  if (typeof a === 'object' && typeof b === 'object') return JSON.stringify(a) === JSON.stringify(b);
  return false;
}
/** PHP ===  (strings from the DB and the request are both strings). */
export const same = (a: unknown, b: unknown) => a === b || (a == null && b == null);

export function cmp(a: unknown, b: unknown): number {
  if ((isNumeric(a) || a == null || typeof a === 'boolean') && (isNumeric(b) || b == null || typeof b === 'boolean')) return num(a) - num(b);
  const x = str(a), y = str(b);
  return x < y ? -1 : x > y ? 1 : 0;
}

export const cat = (...parts: unknown[]) => parts.map(str).join('');

// ---------- arrays ----------

/** $a['k'] / $a[0]: null when missing, like PHP (which also warns). */
export function get(container: unknown, key: unknown): any {
  if (container == null) return null;
  if (typeof container === 'string') {
    const i = num(key);
    return i < container.length ? container[i < 0 ? container.length + i : i] ?? '' : '';
  }
  if (typeof container !== 'object') return null;
  const v = (container as any)[str(key)];
  return v === undefined ? null : v;
}

/** $a[k] = v, creating the array if needed; returns the container. */
export function setIdx(container: unknown, key: unknown, value: unknown): any {
  let c: any = container;
  if (c == null || c === '' || c === false || typeof c !== 'object') c = key == null || isNumeric(key) ? [] : {};
  if (key == null) {
    if (Array.isArray(c)) c.push(value);
    else c[String(Object.keys(c).filter(isNumeric).reduce((m, k) => Math.max(m, Number(k) + 1), 0))] = value;
  } else if (Array.isArray(c) && !isNumeric(key)) {
    const o: Record<string, any> = { ...c };
    o[str(key)] = value;
    return o;
  } else {
    c[str(key)] = value;
  }
  return c;
}

/** foreach source: [key, value] pairs; non-arrays iterate nothing (PHP warns). */
export function iter(v: unknown): [any, any][] {
  if (v == null || typeof v !== 'object') return [];
  if (Array.isArray(v)) return v.map((x, i) => [i, x]);
  if (typeof (v as any)[Symbol.asyncIterator] === 'function' || typeof (v as any)[Symbol.iterator] === 'function') {
    return [...(v as any)].map((x: any, i: number) => [i, x]);
  }
  return Object.entries(v as object).map(([k, x]) => [isNumeric(k) ? Number(k) : k, x]);
}

export function arr(entries: [unknown, unknown][]): PhpArray {
  if (entries.every(([k]) => k === undefined)) return entries.map(([, v]) => v);
  let next = 0;
  const o: Record<string, any> = {};
  for (const [k, v] of entries) {
    if (k === undefined) o[String(next++)] = v;
    else { o[str(k)] = v; if (isNumeric(k)) next = Math.max(next, num(k) + 1); }
  }
  return o;
}

export const count = (v: unknown) => (Array.isArray(v) ? v.length : v && typeof v === 'object' ? Object.keys(v).length : v == null ? 0 : 1);
export const isset = (...vs: unknown[]) => vs.every(v => v != null);
export const empty = (v: unknown) => !truthy(v);
export const in_array = (needle: unknown, hay: unknown) => iter(hay).some(([, v]) => eq(v, needle));
export function array_push(a: unknown, ...vals: unknown[]) { if (Array.isArray(a)) a.push(...vals); return count(a); }
export const end = (a: unknown) => { const e = iter(a); return e.length ? e[e.length - 1][1] : false; };
export const implode = (glue: unknown, a: unknown) => iter(a).map(([, v]) => str(v)).join(str(glue));
export function explode(sep: unknown, s: unknown): string[] { return str(s).split(str(sep)); }

// ---------- strings ----------

export const strtolower = (s: unknown) => str(s).toLowerCase();
export const strtoupper = (s: unknown) => str(s).toUpperCase();
export const ucwords = (s: unknown) => str(s).replace(/(^|[ \t\r\n\f\v])([a-z])/g, (_, a, b) => a + b.toUpperCase());
export const trim = (s: unknown) => str(s).replace(/^[ \t\n\r\0\x0B]+|[ \t\n\r\0\x0B]+$/g, '');
export const strlen = (s: unknown) => Buffer.byteLength(str(s));
export function substr(s: unknown, start: unknown, length?: unknown): string {
  const t = str(s); let a = num(start);
  if (a < 0) a = Math.max(0, t.length + a);
  if (length == null) return t.slice(a);
  const l = num(length);
  return l < 0 ? t.slice(a, t.length + l) : t.slice(a, a + l);
}
export function str_replace(search: unknown, replace: unknown, subject: unknown): string {
  const s = Array.isArray(search) ? search : [search];
  const r = Array.isArray(replace) ? replace : s.map(() => replace);
  let out = str(subject);
  s.forEach((x, i) => { const k = str(x); if (k !== '') out = out.split(k).join(str(r[i] ?? '')); });
  return out;
}
export function preg_replace(pattern: unknown, replacement: unknown, subject: unknown): string {
  const p = str(pattern); const d = p[0]; const last = p.lastIndexOf(d);
  const re = new RegExp(p.slice(1, last), 'g' + p.slice(last + 1).replace(/[^imsu]/g, ''));
  return str(subject).replace(re, str(replacement));
}
export function htmlspecialchars(s: unknown): string {
  return str(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}
export const addslashes = (s: unknown) => str(s).replace(/([\\'"])/g, BACKSLASH + '$1').replace(/\0/g, BACKSLASH + '0');
export const urlencode = (s: unknown) => encodeURIComponent(str(s)).replace(/%20/g, '+').replace(/[!'()*~]/g, c => '%' + c.charCodeAt(0).toString(16).toUpperCase());
export const md5 = (s: unknown) => createHash('md5').update(str(s)).digest('hex');
export const basename = (p: unknown) => str(p).replace(/[\\/]+$/, '').split(/[\\/]/).pop() ?? '';
export const PATHINFO_EXTENSION = 4;
export function pathinfo(p: unknown, opt?: unknown): any {
  const b = basename(p); const i = b.lastIndexOf('.');
  const ext = i >= 0 ? b.slice(i + 1) : '';
  return opt === PATHINFO_EXTENSION ? ext : { basename: b, extension: ext, filename: i >= 0 ? b.slice(0, i) : b };
}

// ---------- numbers ----------

export const rand = (min: unknown = 0, max: unknown = 2147483647) => randomInt(num(min), num(max) + 1);
export const round = (v: unknown, p: unknown = 0) => { const f = 10 ** num(p); return Math.round(num(v) * f) / f; };
export const floor = (v: unknown) => Math.floor(num(v));
export function str_shuffle(s: unknown): string {
  const a = [...str(s)];
  for (let i = a.length - 1; i > 0; i--) { const j = randomInt(i + 1); [a[i], a[j]] = [a[j], a[i]]; }
  return a.join('');
}

// ---------- JSON ----------

/** json_encode with PHP's defaults: "/" and non-ASCII characters are escaped. */
export function json_encode(v: unknown): string {
  const s = JSON.stringify(v ?? null);
  let out = '';
  for (const ch of s) {
    const c = ch.codePointAt(0)!;
    if (ch === '/') out += BACKSLASH + '/';
    else if (c > 0x7e) {
      const units = c > 0xffff ? [Math.floor((c - 0x10000) / 0x400) + 0xd800, ((c - 0x10000) % 0x400) + 0xdc00] : [c];
      out += units.map(u => BACKSLASH + 'u' + u.toString(16).padStart(4, '0')).join('');
    } else out += ch;
  }
  return out;
}
export function json_decode(s: unknown, assoc?: unknown): any {
  try { return JSON.parse(str(s)); } catch { return null; }
}

// ---------- dates (Asia/Kolkata, like the PHP config) ----------

const TZ_OFFSET_MS = 5.5 * 3600 * 1000;
const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const pad = (n: number, w = 2) => String(n).padStart(w, '0');

export const time = () => Math.floor(Date.now() / 1000);

export function date(format: unknown, timestamp?: unknown): string {
  const ts = timestamp == null || timestamp === false ? Date.now() : num(timestamp) * 1000;
  const d = new Date(ts + TZ_OFFSET_MS); // read with getUTC* = local India time
  const f = str(format);
  let out = '';
  for (let i = 0; i < f.length; i++) {
    const ch = f[i];
    if (ch === BACKSLASH) { out += f[++i] ?? ''; continue; }
    const Y = d.getUTCFullYear(), m = d.getUTCMonth(), day = d.getUTCDate(), H = d.getUTCHours();
    switch (ch) {
      case 'd': out += pad(day); break;
      case 'j': out += day; break;
      case 'D': out += DAYS[d.getUTCDay()].slice(0, 3); break;
      case 'l': out += DAYS[d.getUTCDay()]; break;
      case 'N': out += d.getUTCDay() || 7; break;
      case 'w': out += d.getUTCDay(); break;
      case 'S': out += day % 10 === 1 && day !== 11 ? 'st' : day % 10 === 2 && day !== 12 ? 'nd' : day % 10 === 3 && day !== 13 ? 'rd' : 'th'; break;
      case 'F': out += MONTHS[m]; break;
      case 'M': out += MONTHS[m].slice(0, 3); break;
      case 'm': out += pad(m + 1); break;
      case 'n': out += m + 1; break;
      case 't': out += new Date(Date.UTC(Y, m + 1, 0)).getUTCDate(); break;
      case 'Y': out += Y; break;
      case 'y': out += pad(Y % 100); break;
      case 'a': out += H < 12 ? 'am' : 'pm'; break;
      case 'A': out += H < 12 ? 'AM' : 'PM'; break;
      case 'g': out += H % 12 || 12; break;
      case 'G': out += H; break;
      case 'h': out += pad(H % 12 || 12); break;
      case 'H': out += pad(H); break;
      case 'i': out += pad(d.getUTCMinutes()); break;
      case 's': out += pad(d.getUTCSeconds()); break;
      case 'U': out += Math.floor(ts / 1000); break;
      default: out += ch;
    }
  }
  return out;
}

/** strtotime for the absolute formats the data uses ('Y-m-d', 'Y-m-d H:i:s', 'd-m-Y'). */
export function strtotime(s: unknown): number | false {
  const t = str(s).trim();
  let m = /^(\d{4})-(\d{1,2})-(\d{1,2})(?:[ T](\d{1,2}):(\d{2})(?::(\d{2}))?)?$/.exec(t);
  if (m) return Math.floor((Date.UTC(+m[1], +m[2] - 1, +m[3], +(m[4] ?? 0), +(m[5] ?? 0), +(m[6] ?? 0)) - TZ_OFFSET_MS) / 1000);
  m = /^(\d{1,2})-(\d{1,2})-(\d{4})$/.exec(t);
  if (m) return Math.floor((Date.UTC(+m[3], +m[2] - 1, +m[1]) - TZ_OFFSET_MS) / 1000);
  if (t === 'now' || t === '') return t === 'now' ? time() : false;
  const p = Date.parse(t);
  return Number.isNaN(p) ? false : Math.floor(p / 1000);
}

// ---------- no-ops (server configuration calls) ----------
export const ob_start = () => true;
export const ini_set = () => false;
export const error_reporting = () => 0;
export const ignore_user_abort = () => 0;
export const error_log = (...a: unknown[]) => { console.error('[portal]', ...a.map(str)); return true; };

/** The @ operator: errors become false instead of stopping the page. */
export async function silent<T>(f: () => Promise<T>): Promise<T | false> {
  try { return await f(); } catch { return false; }
}
export const is_numeric = (v: unknown) => isNumeric(v);
