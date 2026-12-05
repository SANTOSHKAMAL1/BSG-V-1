import type { NextConfig } from 'next';

// Everything runs here: the public site, the Kannada site (/kannada/) and the
// member portal (/app/). As a fallback, PORTAL_ENGINE=php with LEGACY_ORIGIN
// set sends /app back to the old PHP server.
const LEGACY_ORIGIN = (process.env.LEGACY_ORIGIN ?? '').replace(/\/$/, '');
const PORTAL_ON_PHP = process.env.PORTAL_ENGINE === 'php' && LEGACY_ORIGIN !== '';

// PDFs are not in git (7.5 GB), so a host built from git (Vercel) doesn't
// have them. With FILES_ORIGIN set (the old server, e.g. https://files.bsgkarnataka.in)
// every PDF link outside /app is sent there; /app files fall back there too
// (src/portal/runtime/files.ts).
const FILES_ORIGIN = (process.env.FILES_ORIGIN ?? '').replace(/\/$/, '');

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
  // The progress-card PDF also reads its logos from public/app/assets/images.
  outputFileTracingIncludes: { '/**': ['./content/**/*'], '/app/**': ['./public/app/assets/images/{bsg_logo_print,profile_print,bsg_watermark_logo}.png'] },
  // Native image library used by the portal's gallery upload.
  serverExternalPackages: ['sharp'],
  async redirects() {
    if (!FILES_ORIGIN) return [];
    return [{ source: '/:path((?!app/).+\\.[pP][dD][fF])', destination: `${FILES_ORIGIN}/:path`, permanent: false }];
  },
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
