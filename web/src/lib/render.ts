// Assembles a page: its template from content/pages, the shared head/header/
// footer from content/shell, and (for database pages) the slot values.
// The Kannada site works the same way from content/kannada/.
import { readFile } from 'node:fs/promises';
import { join } from 'node:path';
import { dynamicPages } from '@/dynamic';
import { kannadaPages } from '@/dynamic/kannada';
import type { Raw } from './html';

const CONTENT = join(process.cwd(), 'content');
const NAME = /^[a-z0-9_ -]+$/i; // page names are plain file names, never paths

const fileCache = new Map<string, Promise<string | null>>();
function load(path: string): Promise<string | null> {
  // Templates change only on deploy; in development re-read so edits show up.
  if (process.env.NODE_ENV !== 'production') fileCache.delete(path);
  let p = fileCache.get(path);
  if (!p) {
    p = readFile(path, 'utf8').catch(() => null);
    fileCache.set(path, p);
  }
  return p;
}

export type Slots = Record<string, string | Raw>;
export interface PageRequest { query: URLSearchParams }
export type Site = 'en' | 'kn';

const SITES = {
  en: { dir: CONTENT, dynamic: dynamicPages },
  kn: { dir: join(CONTENT, 'kannada'), dynamic: kannadaPages },
};

/** Returns the full HTML for a page, or null if there is no such page. */
export async function renderPage(name: string, req: PageRequest, site: Site = 'en'): Promise<string | null> {
  if (!NAME.test(name)) return null;
  const { dir, dynamic } = SITES[site];
  const template = await load(join(dir, 'pages', `${name}.html`));
  if (template == null) return null;

  // <!--shell:x--> is replaced by content/.../shell/x.html.
  const shells = [...new Set([...template.matchAll(/<!--shell:([a-z]+)-->/g)].map(m => m[1]))];
  const parts = await Promise.all(shells.map(n => load(join(dir, 'shell', `${n}.html`))));
  let page = template;
  shells.forEach((n, i) => { page = page.replace(`<!--shell:${n}-->`, () => parts[i] ?? ''); });

  const dyn = dynamic[name];
  if (dyn) {
    let slots: Slots;
    try {
      slots = await dyn(req);
    } catch (e) {
      console.error(`${name}: could not load page data`, e);
      throw new DataUnavailable();
    }
    // <!--if:x-->...<!--/if:x--> is kept only when slot "if:x" is non-empty.
    page = page.replace(/<!--if:([a-zA-Z0-9_]+)-->([\s\S]*?)<!--\/if:\1-->/g,
      (_, key: string, body: string) => (String(slots[`if:${key}`] ?? '') !== '' ? body : ''));
    page = page.replace(/<!--slot:([a-zA-Z0-9_]+)-->/g, (_, key: string) => {
      if (!(key in slots)) throw new Error(`${name}: no value for slot "${key}"`);
      return String(slots[key]);
    });
  }
  return page;
}

/** The database could not be reached; the routes answer 503 instead of crashing. */
export class DataUnavailable extends Error {
  constructor() { super('Page data is temporarily unavailable'); }
}
