// Login session in a signed cookie (replaces PHP's server-side session files).
// It only holds who is logged in: user_id, user_name, member_details_id, role.
import { createHmac, timingSafeEqual } from 'node:crypto';

export const COOKIE = 'bsg_portal';
const IDLE_SECONDS = Number(process.env.SESSION_IDLE_MINUTES ?? 30) * 60;

function secret(): string {
  const s = process.env.SESSION_SECRET;
  if (s && s.length >= 32) return s;
  if (process.env.NODE_ENV === 'production') throw new Error('SESSION_SECRET must be set (32+ characters)');
  return 'development-only-secret-do-not-use-in-production!';
}

const sign = (data: string) => createHmac('sha256', secret()).update(data).digest('base64url');

export function readSession(cookieHeader: string | null): Record<string, any> {
  const raw = cookieHeader?.split(/;\s*/).find(c => c.startsWith(COOKIE + '='))?.slice(COOKIE.length + 1);
  if (!raw) return {};
  const [data, mac] = raw.split('.');
  if (!data || !mac) return {};
  const expected = Buffer.from(sign(data)), given = Buffer.from(mac);
  if (expected.length !== given.length || !timingSafeEqual(expected, given)) return {};
  try {
    const s = JSON.parse(Buffer.from(data, 'base64url').toString('utf8'));
    if (typeof s !== 'object' || !s || Math.floor(Date.now() / 1000) - Number(s.__seen ?? 0) > IDLE_SECONDS) return {};
    delete s.__seen;
    return s;
  } catch {
    return {};
  }
}

/** Set-Cookie value for the session (or clearing it when empty). */
export function writeSession(session: Record<string, any>, secure: boolean): string {
  const flags = `Path=/app; HttpOnly; SameSite=Strict${secure ? '; Secure' : ''}`;
  if (!session.user_id) return `${COOKIE}=; ${flags}; Max-Age=0`;
  const data = Buffer.from(JSON.stringify({ ...session, __seen: Math.floor(Date.now() / 1000) })).toString('base64url');
  return `${COOKIE}=${data}.${sign(data)}; ${flags}`;
}
