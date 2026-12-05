// One portal request: what PHP exposed as $_GET, $_POST, $_FILES, $_SESSION,
// echo/header/exit, and the page's variables.
import { randomUUID } from 'node:crypto';
import { str, json_encode } from './php';
import { uploadKey, saveFile, exists, makeDir } from './files';

export class Exit extends Error {
  constructor() { super('exit'); }
}

export interface UploadedFile { name: string; type: string; size: number; data: Uint8Array }

/** Put a value into a PHP-style nested structure using a field name like a[b][]. */
function setField(target: Record<string, any>, name: string, value: unknown) {
  const m = /^([^[]+)((?:\[[^\]]*\])*)$/.exec(name);
  if (!m) { target[name] = value; return; }
  const keys = [...m[2].matchAll(/\[([^\]]*)\]/g)].map(k => k[1]);
  let cur: any = target, key: string = m[1];
  for (const k of keys) {
    if (cur[key] == null || typeof cur[key] !== 'object') cur[key] = k === '' ? [] : {};
    cur = cur[key];
    key = k === '' ? String(Array.isArray(cur) ? cur.length : Object.keys(cur).length) : k;
  }
  if (Array.isArray(cur) && key === String(cur.length)) cur.push(value); else cur[key] = value;
}

export class Ctx {
  /** Page-level variables, shared with included files (PHP's global scope). */
  vars: Record<string, any> = {};
  GET: Record<string, any> = {};
  POST: Record<string, any> = {};
  REQUEST: Record<string, any> = {};
  FILES: Record<string, any> = {};
  SESSION: Record<string, any>;
  SERVER: Record<string, any>;
  sessionChanged = false;

  private out: string[] = [];
  private tmp = new Map<string, UploadedFile>();
  status = 200;
  headers = new Headers({ 'Content-Type': 'text/html; charset=UTF-8' });
  /** Folder of the running script relative to app/ ('' or 'scouts_guides_actions_file'). */
  scriptDir: string;

  constructor(init: { url: URL; method: string; session: Record<string, any>; scriptDir: string }) {
    this.SESSION = init.session;
    this.scriptDir = init.scriptDir;
    for (const [k, v] of init.url.searchParams) setField(this.GET, k, v);
    this.SERVER = {
      SERVER_NAME: init.url.hostname, HTTP_HOST: init.url.host, REQUEST_METHOD: init.method,
      REQUEST_URI: init.url.pathname + init.url.search, PHP_SELF: init.url.pathname, QUERY_STRING: init.url.search.slice(1),
    };
    this.REQUEST = { ...this.GET };
  }

  /** Read a POST body (urlencoded or multipart), filling $_POST, $_FILES and $_REQUEST. */
  async readBody(request: Request) {
    const type = request.headers.get('content-type') ?? '';
    if (!/multipart\/form-data|application\/x-www-form-urlencoded/.test(type)) return;
    const form = await request.formData();
    for (const [k, v] of form) {
      if (typeof v === 'string') { setField(this.POST, k, v); continue; }
      const id = 'upload:' + randomUUID();
      const data = new Uint8Array(await v.arrayBuffer());
      const none = v.name === '' && data.length === 0;
      if (!none) this.tmp.set(id, { name: v.name, type: v.type, size: data.length, data });
      // PHP shape: $_FILES['f']['name'] (or ['name'][i] for f[]).
      const base = /^([^[]+)(.*)$/.exec(k)!;
      for (const [prop, val] of Object.entries({
        name: v.name, type: none ? '' : v.type, tmp_name: none ? '' : id, error: none ? 4 : 0, size: data.length,
      })) setField(this.FILES, `${base[1]}[${prop}]${base[2]}`, val);
    }
    this.REQUEST = { ...this.GET, ...this.POST };
  }

  echo(...values: unknown[]) { for (const v of values) this.out.push(str(v)); }
  output(): string { return this.out.join(''); }
  clearOutput() { this.out = []; }

  /** header('Location: ...') and friends. */
  header(line: unknown) {
    const s = str(line);
    const i = s.indexOf(':');
    if (i < 0) return;
    const name = s.slice(0, i).trim(), value = s.slice(i + 1).trim();
    if (/^location$/i.test(name)) { this.headers.set('Location', value); if (this.status < 300 || this.status >= 400) this.status = 302; }
    else if (/^content-type$/i.test(name)) this.headers.set('Content-Type', value);
    else if (/^(cache-control|pragma|expires|content-disposition)$/i.test(name)) this.headers.set(name, value);
  }

  exit(message?: unknown): never {
    if (message != null) this.echo(message);
    throw new Exit();
  }

  setSession(key: string, value: unknown) { this.SESSION[key] = value; this.sessionChanged = true; }
  destroySession() { for (const k of Object.keys(this.SESSION)) delete this.SESSION[k]; this.sessionChanged = true; }

  // ---------- files ----------
  async move_uploaded_file(tmpName: unknown, dest: unknown): Promise<boolean> {
    const f = this.tmp.get(str(tmpName));
    const key = uploadKey(this.scriptDir, str(dest));
    if (!f || !key) return false;
    await saveFile(key, f.data);
    this.tmp.delete(str(tmpName));
    return true;
  }
  uploaded(tmpName: unknown): UploadedFile | undefined { return this.tmp.get(str(tmpName)); }
  file_exists(p: unknown) { return exists(uploadKey(this.scriptDir, str(p))); }
  mkdir(p: unknown) { return makeDir(uploadKey(this.scriptDir, str(p))); }
  /** The upload key for a PHP path (see files.ts). */
  path(p: unknown) { return uploadKey(this.scriptDir, str(p)); }

  /** For AJAX helpers that echo JSON. */
  json(v: unknown) { this.headers.set('Content-Type', 'application/json'); this.echo(json_encode(v)); }
}
