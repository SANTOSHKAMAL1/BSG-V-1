// The member portal at /app, served by the converted pages in src/portal.
// The default for /app. With PORTAL_ENGINE=php (and LEGACY_ORIGIN), next.config.ts sends /app to the PHP
// server and this route is never reached.
import { handlePortal } from '@/portal/handler';

export const dynamic = 'force-dynamic';

type Params = { params: Promise<{ path?: string[] }> };

export async function GET(request: Request, { params }: Params) {
  return handlePortal(request, (await params).path ?? []);
}

export async function POST(request: Request, { params }: Params) {
  return handlePortal(request, (await params).path ?? []);
}
