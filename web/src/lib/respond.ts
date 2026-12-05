import { renderPage, DataUnavailable, type Site } from './render';

export function htmlResponse(html: string, status = 200): Response {
  return new Response(html, { status, headers: { 'Content-Type': 'text/html; charset=UTF-8' } });
}

export function notFound(): Response {
  return htmlResponse('<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>Not Found</h1>'
    + '<p>The requested URL was not found on this server.</p><p><a href="/">Go to the home page</a></p></body></html>', 404);
}

/** The PHP form handlers answered with an alert and a redirect; keep that behaviour. */
export function alertAndRedirect(message: string, to = './'): Response {
  return htmlResponse(`<script>\n        alert(${JSON.stringify(message)});\n        window.location.href=${JSON.stringify(to)};\n    </script>`);
}

/** Renders a page into a response: 404 if unknown, 503 if its data can't be loaded. */
export function pageResponse(name: string, request: Request): Promise<Response> {
  return renderedResponse(name, request, 'en');
}

/** Same, for a page of either site. */
export async function renderedResponse(name: string, request: Request, site: Site): Promise<Response> {
  try {
    const html = await renderPage(name, { query: new URL(request.url).searchParams }, site);
    return html == null ? notFound() : htmlResponse(html);
  } catch (e) {
    if (!(e instanceof DataUnavailable)) throw e;
    return htmlResponse('<!DOCTYPE html><html><head><title>Please try again</title></head><body>'
      + '<h1>This page is temporarily unavailable</h1><p>Please try again in a few minutes.</p>'
      + '<p><a href="/about_us">About us</a></p></body></html>', 503);
  }
}
