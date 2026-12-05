import type { NextConfig } from 'next';

// Everything runs here: the public site, the Kannada site (/kannada/) and the
// member portal (/app/). As a fallback, PORTAL_ENGINE=php with LEGACY_ORIGIN
// set sends /app back to the old PHP server.
const LEGACY_ORIGIN = (process.env.LEGACY_ORIGIN ?? '').replace(/\/$/, '');
const PORTAL_ON_PHP = process.env.PORTAL_ENGINE === 'php' && LEGACY_ORIGIN !== '';

// Pin the project root so builds don't depend on the shell's working directory.
const ROOT = import.meta.dirname;

const config: NextConfig = {
  poweredByHeader: false,
  // Keep "/app/", "/kannada/" and "/app/scouts_guides_logout/" as they are:
  // relative links resolve against them, as they did on Apache.
  skipTrailingSlashRedirect: true,
  turbopack: { root: ROOT },
  outputFileTracingRoot: ROOT,
  // Page templates are read from disk at request time; ship them with the server.
  outputFileTracingIncludes: { '/**': ['./content/**/*'] },
  // Native image library used by the portal's gallery upload.
  serverExternalPackages: ['sharp'],
  async rewrites() {
    if (!PORTAL_ON_PHP) return [];
    return { beforeFiles: [{ source: '/app/:path*', destination: `${LEGACY_ORIGIN}/app/:path*` }], afterFiles: [], fallback: [] };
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
