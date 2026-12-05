// Uploaded files. The PHP portal kept uploads in folders under app/
// (circular/, gallery/, publications/, signature/, ...). Each upload is known by
// its path in that layout ("gallery/x.jpg") and is stored either
//  - on disk under UPLOAD_ROOT (defaults to the repo's app/ folder), or
//  - in Vercel Blob when BLOB_READ_WRITE_TOKEN is set (Vercel has no lasting disk).
// Files that are in neither (older uploads left on the old server) are
// redirected to FILES_ORIGIN when it is set.
import { mkdir, writeFile, stat, readFile } from 'node:fs/promises';
import { join, posix } from 'node:path';

export function uploadRoot(): string {
  return process.env.UPLOAD_ROOT ?? join(/*turbopackIgnore: true*/ process.cwd(), '..', 'app');
}

const useBlob = () => !!process.env.BLOB_READ_WRITE_TOKEN;
const onDisk = (key: string) => join(/*turbopackIgnore: true*/ uploadRoot(), ...key.split('/'));

/**
 * Turn a path used by PHP code (relative to the running script's folder, e.g.
 * "../circular/a.pdf" from scouts_guides_actions_file/) into an upload key
 * ("circular/a.pdf"). Returns null for anything outside the upload folders.
 */
export function uploadKey(scriptDir: string, phpPath: string): string | null {
  if (/^[\\/]/.test(phpPath)) return null;
  const rel = posix.normalize(posix.join(scriptDir || '.', phpPath.split(String.fromCharCode(92)).join('/')));
  if (rel === '.' || rel.startsWith('..') || posix.isAbsolute(rel) || rel.includes(':')) return null;
  return rel.replace(/\/+$/, '');
}

/** Where a key lives in Blob, or null. */
async function blobUrl(key: string): Promise<string | null> {
  const { head } = await import('@vercel/blob');
  try { return (await head(key)).url; } catch { return null; }
}

export async function saveFile(key: string, data: Uint8Array): Promise<void> {
  if (useBlob()) {
    const { put } = await import('@vercel/blob');
    await put(key, Buffer.from(data), { access: 'public', addRandomSuffix: false, allowOverwrite: true });
    return;
  }
  const path = onDisk(key);
  await mkdir(join(/*turbopackIgnore: true*/ path, '..'), { recursive: true });
  await writeFile(/*turbopackIgnore: true*/ path, data);
}

export async function exists(key: string | null): Promise<boolean> {
  if (!key) return false;
  if (useBlob()) return (await blobUrl(key)) !== null;
  try { await stat(/*turbopackIgnore: true*/ onDisk(key)); return true; } catch { return false; }
}

/** The file's bytes, or null if it isn't there. */
export async function readUpload(key: string | null): Promise<Buffer | null> {
  if (!key) return null;
  if (useBlob()) {
    const url = await blobUrl(key);
    if (!url) return null;
    const res = await fetch(url);
    return res.ok ? Buffer.from(await res.arrayBuffer()) : null;
  }
  try { return await readFile(/*turbopackIgnore: true*/ onDisk(key)); } catch { return null; }
}

export async function makeDir(key: string | null): Promise<boolean> {
  if (!key) return false;
  if (!useBlob()) await mkdir(/*turbopackIgnore: true*/ onDisk(key), { recursive: true });
  return true; // Blob has no folders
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

/**
 * Serve /app/<rel>: from disk, from Blob (a redirect to its URL), or from the
 * old server (a redirect to FILES_ORIGIN). Null if it isn't a downloadable file.
 */
export async function serveUpload(rel: string): Promise<Response | null> {
  if (!SERVABLE.test(rel) || PRIVATE_DIRS.test(rel)) return null;
  const key = uploadKey('', rel);
  if (!key) return null;
  const elsewhere = (url: string) => new Response(null, { status: 302, headers: { Location: url, 'Cache-Control': 'public, max-age=3600' } });
  if (useBlob()) {
    const url = await blobUrl(key);
    if (url) return elsewhere(url);
  } else {
    try {
      const body = await readFile(/*turbopackIgnore: true*/ onDisk(key));
      const ext = rel.split('.').pop()!.toLowerCase();
      return new Response(body, { headers: { 'Content-Type': TYPES[ext] ?? 'application/octet-stream', 'Cache-Control': 'public, max-age=86400', 'X-Content-Type-Options': 'nosniff' } });
    } catch { /* not on disk */ }
  }
  const origin = (process.env.FILES_ORIGIN ?? '').replace(/\/$/, '');
  return origin ? elsewhere(`${origin}/app/${key.split('/').map(encodeURIComponent).join('/')}`) : null;
}
