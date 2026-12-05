// Home page at "/" (also reachable as /index.php through [page]).
import { pageResponse } from '@/lib/respond';

export const dynamic = 'force-dynamic';

export async function GET(request: Request) {
  return pageResponse('index', request);
}
