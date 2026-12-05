// Serves every public page at its original URL, e.g. /about_us.php, and the
// two form handlers that the pages post to.
import { notFound, pageResponse } from '@/lib/respond';
import { contactForm, subscribeForm } from '@/lib/mail';

export const dynamic = 'force-dynamic';

type Ctx = { params: Promise<{ page: string }> };

export async function GET(request: Request, ctx: Ctx) {
  const { page } = await ctx.params;
  const m = /^(.+)\.php$/.exec(decodeURIComponent(page));
  if (!m) return notFound();
  return pageResponse(m[1], request);
}

export async function POST(request: Request, ctx: Ctx) {
  const { page } = await ctx.params;
  const form = await request.formData().catch(() => new FormData());
  if (page === 'send_mail.php') return contactForm(form);
  if (page === 'subscribe.php') return subscribeForm(form);
  // Pages that are only read accept POST too, as Apache/PHP did.
  return GET(request, ctx);
}
