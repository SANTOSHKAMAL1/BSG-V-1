// Serves every public page at a clean URL (/about_us) and the two form
// handlers. Old addresses (/about_us.php) redirect permanently to the clean
// one, so bookmarks, search results and posted forms keep working.
import { notFound, pageResponse } from '@/lib/respond';
import { contactForm, subscribeForm } from '@/lib/mail';
import { phpRedirect } from '@/lib/urls';

export const dynamic = 'force-dynamic';

type Ctx = { params: Promise<{ page: string }> };

export async function GET(request: Request, ctx: Ctx) {
  const page = decodeURIComponent((await ctx.params).page);
  if (page.endsWith('.php')) return phpRedirect(request);
  if (page === 'index') return phpRedirect(request);
  if (page.includes('.')) return notFound();
  return pageResponse(page, request);
}

export async function POST(request: Request, ctx: Ctx) {
  const page = decodeURIComponent((await ctx.params).page).replace(/\.php$/, '');
  const form = await request.formData().catch(() => new FormData());
  if (page === 'send_mail') return contactForm(form);
  if (page === 'subscribe') return subscribeForm(form);
  // Pages that are only read accept POST too, as Apache/PHP did.
  return GET(request, ctx);
}
