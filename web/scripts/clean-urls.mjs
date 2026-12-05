// Links without ".php": about_us.php -> about_us, index.php -> ./, ../app/index.php -> ../app/.
// A link is changed only when it points to a page the site really has, so
// external links and text that merely ends in ".php" stay as they are.
// Old .php URLs still work: the routes answer them with a permanent redirect.
import { readdirSync, existsSync } from 'node:fs';
import { join, posix } from 'node:path';

const WEB = join(import.meta.dirname, '..');

/** Every page path (from the site root, with .php) that the Next.js site serves. */
export function knownPages() {
  const set = new Set();
  for (const f of readdirSync(join(WEB, 'content', 'pages'))) set.add(f.replace(/\.html$/, '.php'));
  if (existsSync(join(WEB, 'content', 'kannada', 'pages'))) {
    for (const f of readdirSync(join(WEB, 'content', 'kannada', 'pages'))) set.add('kannada/' + f.replace(/\.html$/, '.php'));
  }
  set.add('send_mail.php'); set.add('subscribe.php'); set.add('kannada/send_mail.php');
  // The member portal: every PHP file under app/ that the portal serves.
  const app = join(WEB, '..', 'app');
  for (const f of readdirSync(app)) if (f.endsWith('.php')) set.add('app/' + f);
  for (const d of ['scouts_guides_actions_file', 'scouts_guides_logout']) {
    for (const f of readdirSync(join(app, d))) if (f.endsWith('.php')) set.add(`app/${d}/${f}`);
  }
  return set;
}

// A quote, =, (, "Location:" or start of line, then an optional relative path, a name, ".php".
const LINK = /(^|["'=(]|:\s*)((?:\/|(?:\.\.?\/)+)?(?:[A-Za-z0-9_-]+\/)*)([A-Za-z0-9_-]+(?: [A-Za-z0-9_-]+)?)\.php(?=[?#"'\\)\s]|$)/gm;

/**
 * Rewrite page links in `text`, a file served from the folder `dir`
 * ('' for the site root, 'kannada', 'app', 'app/scouts_guides_logout', ...).
 * `skip(before)` may veto a match given the text before it.
 */
export function cleanUrls(text, dir, known, skip = () => false) {
  return text.replace(LINK, (whole, lead, path, name, offset) => {
    if (skip(text.slice(Math.max(0, offset - 40), offset + lead.length))) return whole;
    const target = path.startsWith('/') ? posix.normalize(path.slice(1) + name + '.php')
      : posix.normalize(posix.join(dir || '.', path + name + '.php'));
    if (target.startsWith('..') || !known.has(target)) return whole;
    if (name !== 'index') return lead + path + name;
    return lead + (path || './');
  });
}
