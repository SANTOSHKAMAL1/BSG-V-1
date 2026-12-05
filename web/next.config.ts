import type { NextConfig } from 'next';

// The member portal (/app), the Kannada site and the post-registration page
// still run on the PHP server until they are migrated. Requests for them are
// proxied there, so links, forms, logins and uploaded files keep working.
const LEGACY_ORIGIN = (process.env.LEGACY_ORIGIN ?? '').replace(/\/$/, '');
// PORTAL_ENGINE=next serves /app from the converted portal (src/portal) instead.
const PORTAL_IN_NEXT = process.env.PORTAL_ENGINE === 'next';

// Pin the project root so builds don't depend on the shell's working directory.
const ROOT = import.meta.dirname;

const config: NextConfig = {
  poweredByHeader: false,
  // Keep "/app/" and "/app/scouts_guides_logout/" as they are: the portal's
  // relative links resolve against them, as they did on Apache.
  skipTrailingSlashRedirect: true,
  turbopack: { root: ROOT },
  outputFileTracingRoot: ROOT,
  // Page templates are read from disk at request time; ship them with the server.
  outputFileTracingIncludes: { '/**': ['./content/**/*'] },
  // Native image library used by the portal's gallery upload.
  serverExternalPackages: ['sharp'],
  async rewrites() {
    if (!LEGACY_ORIGIN) return [];
    return {
      beforeFiles: [
        ...(PORTAL_IN_NEXT ? [] : [{ source: '/app/:path*', destination: `${LEGACY_ORIGIN}/app/:path*` }]),
        { source: '/kannada/:path*', destination: `${LEGACY_ORIGIN}/kannada/:path*` },
        { source: '/register_success.php', destination: `${LEGACY_ORIGIN}/register_success.php` },
      ],
      afterFiles: [],
      fallback: [],
    };
  },
  async headers() {
    return [
      // Same policy the Apache .htaccess sent.
      { source: '/:path*', headers: [{ key: 'Content-Security-Policy', value: 'upgrade-insecure-requests;' }] },
      { source: '/assets/:path*', headers: [{ key: 'Cache-Control', value: 'public, max-age=2592000' }] },
    ];
  },
};

export default config;
