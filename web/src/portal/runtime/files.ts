// Uploaded files. The PHP portal kept uploads in folders under app/
// (circular/, gallery/, publications/, signature/, ...). UPLOAD_ROOT points to
// a folder with the same layout; it defaults to the repo's app/ folder.
import { mkdir, writeFile, stat, readFile } from 'node:fs/promises';
import { join, normalize, resolve, sep, posix } from 'node:path';

export function uploadRoot(): string {
  return resolve(/*turbopackIgnore: true*/ process.env.UPLOAD_ROOT ?? join(/*turbopackIgnore: true*/ process.cwd(), '..', 'app'));
}

/**
 * Turn a path used by PHP code (relative to the running script's folder, e.g.
 * "../circular/a.pdf" from scouts_guides_actions_file/) into a disk path inside
 * UPLOAD_ROOT. Returns null for anything that would leave that folder.
 */
export function diskPath(scriptDir: string, phpPath: string): string | null {
  const rel = posix.normalize(posix.join(scriptDir || '.', phpPath.replace(/\\/g, '/')));
  if (rel.startsWith('..') || posix.isAbsolute(rel)) return null;
  const root = uploadRoot();
  const full = normalize(join(/*turbopackIgnore: true*/ root, rel));
  return full === root || full.startsWith(root + sep) ? full : null;
}

export async function saveFile(path: string, data: Uint8Array): Promise<void> {
  await mkdir(join(/*turbopackIgnore: true*/ path, '..'), { recursive: true });
  await writeFile(path, data);
}

export async function exists(path: string | null): Promise<boolean> {
  if (!path) return false;
  try { await stat(path); return true; } catch { return false; }
}

export async function makeDir(path: string | null): Promise<boolean> {
  if (!path) return false;
  await mkdir(path, { recursive: true });
  return true;
}

// Files under /app that may be downloaded. Code and config never are.
const SERVABLE = /\.(pdf|jpe?g|png|webp|gif|avif|svg|ico|xlsx?|csv|docx?|txt|css|js|map|woff2?|ttf|eot|otf)$/i;
const PRIVATE_DIRS = /^(scouts_guides_[a-z_]+|vendor|tcpdf|phpqrcode|cgi-bin|\.well-known)\//i;
const TYPES: Record<string, string> = {
  pdf: 'application/pdf', jpg: 'image/jpeg', jpeg: 'image/jpeg', png: 'image/png', webp: 'image/webp', gif: 'image/gif',
  avif: 'image/avif', svg: 'image/svg+xml', ico: 'image/x-icon', xls: 'application/vnd.ms-excel',
  xlsx: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', csv: 'text/csv', txt: 'text/plain',
  doc: 'application/msword', docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  css: 'text/css', js: 'text/javascript', map: 'application/json', woff: 'font/woff', woff2: 'font/woff2',
  ttf: 'font/ttf', eot: 'application/vnd.ms-fontobject', otf: 'font/otf',
};

/** Serve /app/<rel> from UPLOAD_ROOT, or null if it isn't a downloadable file. */
export async function serveUpload(rel: string): Promise<Response | null> {
  if (!SERVABLE.test(rel) || PRIVATE_DIRS.test(rel)) return null;
  const p = diskPath('', rel);
  if (!p) return null;
  try {
    const body = await readFile(/*turbopackIgnore: true*/ p);
    const ext = rel.split('.').pop()!.toLowerCase();
    return new Response(body, { headers: { 'Content-Type': TYPES[ext] ?? 'application/octet-stream', 'Cache-Control': 'public, max-age=86400', 'X-Content-Type-Options': 'nosniff' } });
  } catch {
    return null;
  }
}
