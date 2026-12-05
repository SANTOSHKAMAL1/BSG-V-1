// The Kannada site at /kannada/ (templates in content/kannada). Its CSS, JS,
// images and documents are static files in public/kannada.
import { notFound, renderedResponse } from '@/lib/respond';
import { contactForm } from '@/lib/mail';
import { phpRedirect } from '@/lib/urls';

export const dynamic = 'force-dynamic';

type Ctx = { params: Promise<{ page?: string[] }> };

export async function GET(request: Request, ctx: Ctx) {
  const parts = ((await ctx.params).page ?? []).map(decodeURIComponent);
  const url = new URL(request.url);
  if (parts.length === 0) {
    // The pages link relative to /kannada/, so the home page needs the slash.
    if (!url.pathname.endsWith('/')) return new Response(null, { status: 308, headers: { Location: '/kannada/' + url.search } });
    return renderedResponse('index', request, 'kn');
  }
  if (parts.length > 1) return notFound();
  const page = parts[0];
  if (page.endsWith('.php') || page === 'index') return phpRedirect(request);
  if (page.includes('.')) return notFound();
  return renderedResponse(page, request, 'kn');
}

export async function POST(request: Request, ctx: Ctx) {
  const parts = ((await ctx.params).page ?? []).map(decodeURIComponent);
  if (parts.length === 1 && /^send_mail(\.php)?$/.test(parts[0])) {
    return contactForm(await request.formData().catch(() => new FormData()));
  }
  return GET(request, ctx);
}
