// One request to /app/...: check who may see it, run the converted PHP page,
// and turn what it printed, its headers and its session into a Response.
import { Ctx, Exit } from './runtime/ctx';
import { runWith } from './runtime/context';
import { readSession, writeSession } from './runtime/session';
import { serveUpload } from './runtime/files';
import { signedIn } from './runtime/bridge';
import { pages } from './pages/_registry';
import { cleanPath } from '@/lib/urls';
import { PUBLIC_PAGES, PUBLIC_ACTIONS, PAGE_ROLES, ACTION_ROLES } from './access';

const ACTION_FILE = 'scouts_guides_actions_file/scouts_guides_user_action.php';

/**
 * Path under /app -> the PHP file it runs. Addresses are clean (/app/dashboard,
 * /app/scouts_guides_logout/); "redirect" is set for old .php addresses and for
 * folders asked for without their trailing slash.
 */
export function scriptFor(segments: string[], pathname = ''): { rel: string; redirect?: string } | null {
  const parts = segments.map(s => decodeURIComponent(s));
  if (parts.some(p => p === '' || p === '.' || p === '..' || p.includes(String.fromCharCode(92)))) return null; // no backslashes
  const rel = parts.join('/');
  const folder = (r: string) => (pathname.endsWith('/') ? { rel: r } : { rel: r, redirect: pathname + '/' });
  if (rel === '') return folder('index.php');
  if (rel.endsWith('.php')) return pages[rel] ? { rel, redirect: '/app/' + cleanPath(rel) } : null;
  if (rel === 'index' || rel.endsWith('/index')) return pages[rel + '.php'] ? { rel: rel + '.php', redirect: '/app/' + cleanPath(rel) } : null;
  if (pages[rel + '.php']) return { rel: rel + '.php' };
  if (pages[rel + '/index.php']) return folder(rel + '/index.php');
  return null;
}

export type Decision = 'ok' | 'login' | 'forbidden';

/** May this session run this script (and, for the actions file, this action)? */
export function decide(rel: string, session: Record<string, any>, action: string | null): Decision {
  if (rel === ACTION_FILE) {
    if (action && PUBLIC_ACTIONS.has(action)) return 'ok';
    if (!session.user_id || !session.role) return 'login';
    if (session.role === 'super_admin') return 'ok';
    return action && ACTION_ROLES[action]?.includes(session.role) ? 'ok' : 'forbidden';
  }
  if (PUBLIC_PAGES.has(rel)) return 'ok';
  if (!session.user_id || !session.role) return 'login';
  if (session.role === 'super_admin') return 'ok';
  return PAGE_ROLES[rel]?.includes(session.role) ? 'ok' : 'forbidden';
}

const FORBIDDEN_PAGE = `<!DOCTYPE html><html><head><meta charset="utf-8"><title>Not allowed</title></head>
<body style="font-family:sans-serif;padding:40px"><h3>You do not have access to this page.</h3>
<p><a href="/app/">Back to the portal</a></p></body></html>`;

export async function handlePortal(request: Request, segments: string[]): Promise<Response> {
  const url = new URL(request.url);
  const script = scriptFor(segments, url.pathname);
  if (!script) {
    const file = await serveUpload(segments.map(s => decodeURIComponent(s)).join('/'));
    return file ?? new Response('Not found', { status: 404 });
  }
  // 308 keeps POST bodies, so forms that still post to x.php work.
  if (script.redirect) return new Response(null, { status: 308, headers: { Location: script.redirect + url.search } });
  const rel = script.rel;

  const session = readSession(request.headers.get('cookie'));
  const secure = url.protocol === 'https:' || request.headers.get('x-forwarded-proto') === 'https';
  const decision = decide(rel, session, url.searchParams.get('f'));
  if (decision === 'login') {
    return new Response(null, { status: 302, headers: { Location: '/app/scouts_guides_logout/', 'Set-Cookie': writeSession({}, secure) } });
  }
  if (decision === 'forbidden') {
    console.warn(`[portal] ${session.role} (user ${session.user_id}) denied ${rel}${url.search}`);
    return new Response(FORBIDDEN_PAGE, { status: 403, headers: { 'Content-Type': 'text/html; charset=UTF-8' } });
  }

  const slash = rel.lastIndexOf('/');
  const c = new Ctx({ url, method: request.method, session, scriptDir: slash < 0 ? '' : rel.slice(0, slash) });
  c.SERVER.REQUEST_SCHEME = secure ? 'https' : 'http';
  if (request.method === 'POST') await c.readBody(request);

  try {
    const page = await pages[rel]();
    await runWith(c, () => page.default(c));
  } catch (e) {
    if (!(e instanceof Exit)) {
      console.error(`[portal] ${rel}`, e);
      return new Response('Something went wrong. Please try again later.', { status: 500, headers: { 'Content-Type': 'text/plain; charset=UTF-8' } });
    }
  }

  const headers = new Headers(c.headers);
  headers.set('X-Content-Type-Options', 'nosniff');
  headers.set('X-Frame-Options', 'SAMEORIGIN');
  headers.set('Referrer-Policy', 'same-origin');
  // Refresh the idle timer of a signed-in user; clear the cookie after logout.
  if (c.sessionChanged || signedIn(c)) headers.append('Set-Cookie', writeSession(c.SESSION, secure));
  const body = c.status >= 300 && c.status < 400 ? null : c.output();
  return new Response(body, { status: c.status, headers });
}
