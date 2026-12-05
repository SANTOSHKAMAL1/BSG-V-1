// Clean URLs: /about_us instead of /about_us.php, /kannada/ instead of /kannada/index.php.

/** The clean form of a path: drops ".php", and "index.php" becomes the folder itself. */
export function cleanPath(pathname: string): string {
  return pathname.replace(/(^|\/)index(\.php)?$/, '$1').replace(/\.php$/, '');
}

/**
 * Permanent redirect from an old .php address to its clean one. 308 keeps the
 * method and body, so forms that still post to x.php keep working.
 */
export function phpRedirect(request: Request): Response {
  const url = new URL(request.url);
  return new Response(null, { status: 308, headers: { Location: cleanPath(url.pathname) + url.search } });
}
