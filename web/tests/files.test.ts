// Portal uploads: on disk locally, in Vercel Blob on Vercel, and older files
// sent to the old server (FILES_ORIGIN).
import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const blobs = new Map<string, Buffer>();
vi.mock('@vercel/blob', () => ({
  put: async (key: string, data: Buffer) => { blobs.set(key, data); return { url: 'https://blob.test/' + key }; },
  head: async (key: string) => {
    if (!blobs.has(key)) throw new Error('BlobNotFoundError');
    return { url: 'https://blob.test/' + key };
  },
}));

import { uploadKey, saveFile, exists, readUpload, serveUpload } from '@/portal/runtime/files';

const env = { ...process.env };
let dir: string;
beforeEach(() => {
  dir = mkdtempSync(join(tmpdir(), 'uploads-'));
  process.env.UPLOAD_ROOT = dir;
  delete process.env.BLOB_READ_WRITE_TOKEN;
  delete process.env.FILES_ORIGIN;
  blobs.clear();
});
afterEach(() => { process.env = { ...env }; rmSync(dir, { recursive: true, force: true }); });

describe('uploadKey', () => {
  it('resolves PHP paths against the script folder and refuses to leave the upload folders', () => {
    expect(uploadKey('scouts_guides_actions_file', '../circular/a.pdf')).toBe('circular/a.pdf');
    expect(uploadKey('', 'progress_card/x.pdf')).toBe('progress_card/x.pdf');
    expect(uploadKey('', 'gallery\\b.jpg')).toBe('gallery/b.jpg');
    for (const bad of ['../x.pdf', '/etc/passwd', 'C:/x', '.']) expect(uploadKey('', bad), bad).toBeNull();
  });
});

describe('on disk', () => {
  it('saves, finds, reads and serves a file', async () => {
    await saveFile('gallery/a.jpg', new Uint8Array([1, 2, 3]));
    expect(await exists('gallery/a.jpg')).toBe(true);
    expect([...(await readUpload('gallery/a.jpg'))!]).toEqual([1, 2, 3]);
    const res = (await serveUpload('gallery/a.jpg'))!;
    expect(res.status).toBe(200);
    expect(res.headers.get('content-type')).toBe('image/jpeg');
  });
  it('sends missing files to the old server only when FILES_ORIGIN is set', async () => {
    expect(await serveUpload('circular/old file.pdf')).toBeNull();
    process.env.FILES_ORIGIN = 'https://files.example.org/';
    const res = (await serveUpload('circular/old file.pdf'))!;
    expect(res.status).toBe(302);
    expect(res.headers.get('location')).toBe('https://files.example.org/app/circular/old%20file.pdf');
  });
  it('never serves code or config', async () => {
    process.env.FILES_ORIGIN = 'https://files.example.org';
    expect(await serveUpload('scouts_guides_config_file/db.php')).toBeNull();
    expect(await serveUpload('scouts_guides_config_file/x.pdf')).toBeNull();
  });
});

describe('in Vercel Blob', () => {
  beforeEach(() => { process.env.BLOB_READ_WRITE_TOKEN = 'test'; });
  it('saves to Blob and redirects to it', async () => {
    await saveFile('progress_card/1.pdf', new Uint8Array([9]));
    expect(blobs.has('progress_card/1.pdf')).toBe(true);
    expect(await exists('progress_card/1.pdf')).toBe(true);
    expect(await exists('progress_card/2.pdf')).toBe(false);
    const res = (await serveUpload('progress_card/1.pdf'))!;
    expect(res.headers.get('location')).toBe('https://blob.test/progress_card/1.pdf');
  });
  it('reads a Blob file back (spreadsheet imports)', async () => {
    await saveFile('upload_school/s.xlsx', new Uint8Array([7, 8]));
    vi.stubGlobal('fetch', async () => new Response(new Uint8Array([7, 8])));
    try { expect([...(await readUpload('upload_school/s.xlsx'))!]).toEqual([7, 8]); }
    finally { vi.unstubAllGlobals(); }
  });
  it('falls back to the old server for files uploaded before the move', async () => {
    process.env.FILES_ORIGIN = 'https://files.example.org';
    expect((await serveUpload('gallery/2019.jpg'))!.headers.get('location')).toBe('https://files.example.org/app/gallery/2019.jpg');
  });
});
