// Convert the member portal's PHP (app/*.php, the shared includes, the action
// handlers and the AJAX helpers) into TypeScript modules in src/portal/pages/.
//
// Each PHP file becomes `export default async function run(c: Ctx)`. PHP values,
// comparisons and built-ins go through runtime/php.ts so behaviour matches PHP;
// database calls go to the parameterized lib.ts. Values printed into the page
// from variables or the database are HTML-escaped (the PHP printed them raw).
//
// usage (from web/): node scripts/php2ts/convert-pages.mjs
import Engine from 'php-parser';
import { readFileSync, writeFileSync, readdirSync, mkdirSync, existsSync } from 'node:fs';
import { join, posix } from 'node:path';
import { cleanUrls, knownPages } from '../clean-urls.mjs';

const APP = join(import.meta.dirname, '..', '..', '..', 'app');
const OUT = join(import.meta.dirname, '..', '..', 'src', 'portal', 'pages');
const parser = new Engine({ parser: { php8: true, extractDoc: false }, ast: { withPositions: true } });

// Files handled by hand (src/portal/overrides) instead of being converted.
export const OVERRIDDEN = { 'create_member_report_card_pdf.php': 'report_card' };
// Copies and dead files that are not part of the portal.
const SKIP = new Set(['view_unit_leaders_old.php', 'member_dashboard_1.php', 'member_dashboard_2.php',
  // Their include paths are broken in the PHP too; nothing links to them.
  'logout/index.php', 'scouts_guides_actions_file/login_validation.php']);

// Single functions handled by hand: file -> function -> module in src/portal/overrides.
const FUNCTION_OVERRIDES = {
  'scouts_guides_actions_file/scouts_guides_user_action.php': { addGallery: 'gallery' },
};

// Fixes applied to the PHP source before converting: [file, find, replace].
const SOURCE_FIXES = [
  // The Maps key was hard-coded; runtime/bridge.ts adds GOOGLE_MAPS_API_KEY.
  ['scouts_guides_actions_file/scouts_guides_user_action.php', /\$apiKey = 'AIza[0-9A-Za-z_-]+';/, "$apiKey = '';"],
  // Assignment instead of comparison: every role took the local-association branch.
  ['scouts_guides_actions_file/scouts_guides_user_action.php', "if($role = 'local_association')", "if($role == 'local_association')"],
  // Same in the dashboard and report: every user ended up with role 'school'.
  // Calls a function that does not exist (PHP would stop with a fatal error).
  ['scouts_guides_actions_file/scouts_guides_user_action.php', "case 'upload':upload(); break;", ''],
  ['dashboard.php', "if($role ='district_association')", "if($role == 'district_association')"],
  ['dashboard.php', "if($role ='local_association')", "if($role == 'local_association')"],
  ['dashboard.php', "if($role ='school')", "if($role == 'school')"],
  ['report.php', "if($role ='district_association')", "if($role == 'district_association')"],
  ['report.php', "if($role ='local_association')", "if($role == 'local_association')"],
  ['report.php', "if($role ='school')", "if($role == 'school')"],
];

// Includes provided by the runtime instead of converted code.
const RUNTIME_INCLUDES = {
  'scouts_guides_config_file/scouts_guides_constant.php': 'constant',
  'scouts_guides_config_file/scouts_guides_db_connection.php': 'none',
  'scouts_guides_config_file/scouts_guides_user_auth.php': 'auth',
  'scouts_guides_config_file/scouts_guides_user_auth_copy.php': 'auth',
  'scouts_guides_library_file/scouts_guides_user.php': 'none',
  'phpqrcode/qrlib.php': 'none',
  'vendor/php-excel-reader/excel_reader2.php': 'none',
  'vendor/SpreadsheetReader.php': 'none',
  'tcpdf/tcpdf.php': 'none',
};

// PHP functions implemented in runtime/php.ts (called as P.name).
const PURE = new Set(['date', 'count', 'explode', 'json_encode', 'json_decode', 'rand', 'basename', 'strtolower',
  'ucwords', 'end', 'strtoupper', 'in_array', 'md5', 'str_replace', 'htmlspecialchars', 'substr', 'trim',
  'pathinfo', 'strlen', 'error_log', 'ini_set', 'ob_start', 'array_push', 'error_reporting', 'addslashes', 'round',
  'implode', 'ignore_user_abort', 'floor', 'urlencode', 'str_shuffle', 'preg_replace', 'strtotime', 'time', 'is_numeric']);
// Functions that need the request (called through the bridge, awaited).
const CTX = new Set(['header', 'move_uploaded_file', 'file_exists', 'mkdir', 'session_destroy', 'session_unset',
  'session_start', 'file_get_contents']);
const SUPERGLOBALS = { _GET: 'c.GET', _POST: 'c.POST', _REQUEST: 'c.REQUEST', _FILES: 'c.FILES', _SESSION: 'c.SESSION', _SERVER: 'c.SERVER' };
const CONSTANTS = new Set(['PATHINFO_EXTENSION']);

class Unsupported extends Error {}

function convertFile(rel) {
  let src = readFileSync(join(APP, rel), 'utf8');
  for (const [file, find, replace] of SOURCE_FIXES) {
    if (file !== rel) continue;
    const found = typeof find === 'string' ? src.includes(find) : find.test(src);
    if (!found) throw new Error(`source fix not found in ${rel}: ${find}`);
    src = typeof find === 'string' ? src.split(find).join(replace) : src.replace(find, () => replace);
  }
  const overrides = FUNCTION_OVERRIDES[rel] ?? {};
  const ast = parser.parseCode(src, rel);
  const scriptDir = posix.dirname(rel) === '.' ? '' : posix.dirname(rel);
  const functions = new Set();
  const htmlVars = new Set();
  const problems = [];

  // Pre-pass: user functions, and variables that hold HTML built in PHP.
  (function scan(n) {
    if (!n || typeof n !== 'object') return;
    if (Array.isArray(n)) return n.forEach(scan);
    if (n.kind === 'function') functions.add(n.name.name);
    if (n.kind === 'assign' && n.left.kind === 'variable' && containsHtml(n.right)) htmlVars.add(n.left.name);
    for (const k in n) if (k !== 'loc') scan(n[k]);
  })(ast);

  function containsHtml(n) {
    let found = false;
    (function s(x) {
      if (!x || typeof x !== 'object' || found) return;
      if (Array.isArray(x)) return x.forEach(s);
      if (x.kind === 'string' && /<[a-zA-Z/!]/.test(x.value)) found = true;
      if (x.kind === 'call' && x.what.kind === 'name' && x.what.name === 'json_encode') found = true;
      for (const k in x) if (k !== 'loc') s(x[k]);
    })(n);
    return found;
  }

  const where = n => `${rel}:${n?.loc?.start?.line ?? '?'}`;
  const fail = (n, msg) => { throw new Unsupported(`${where(n)} ${msg}`); };
  const J = s => JSON.stringify(s);
  let tmp = 0;

  // ---------- expressions ----------
  function key(n) {
    if (n.kind === 'identifier') return J(n.name);
    return expr(n);
  }

  function expr(n) {
    switch (n.kind) {
      case 'variable': {
        if (typeof n.name !== 'string') fail(n, 'variable variable');
        if (SUPERGLOBALS[n.name]) return SUPERGLOBALS[n.name];
        if (n.name === 'this') fail(n, '$this');
        return `$.${n.name}`;
      }
      case 'string': return J(n.value);
      case 'number': return String(Number(n.value));
      case 'boolean': return n.value ? 'true' : 'false';
      case 'nullkeyword': return 'null';
      case 'encapsed': return `P.cat(${n.value.map(p => expr(p.expression)).join(', ')})`;
      case 'offsetlookup': {
        if (!n.offset) fail(n, '[] read');
        return `P.get(${expr(n.what)}, ${key(n.offset)})`;
      }
      case 'array': return `P.arr([${n.items.map(e => {
        if (e.kind !== 'entry' || e.byRef || e.unpack) fail(n, 'array entry');
        return `[${e.key ? expr(e.key) : 'undefined'}, ${expr(e.value)}]`;
      }).join(', ')}])`;
      case 'assign': return assign(n);
      case 'bin': return bin(n);
      case 'unary': {
        const w = expr(n.what);
        if (n.type === '!') return `!${cond(n.what)}`;
        if (n.type === '-') return `(-P.num(${w}))`;
        if (n.type === '+') return `P.num(${w})`;
        return fail(n, 'unary ' + n.type);
      }
      case 'retif': {
        if (!n.trueExpr) { const t = `__t${tmp++}`; return `((${t}) => P.truthy(${t}) ? ${t} : ${expr(n.falseExpr)})(${expr(n.test)})`; }
        return `(${cond(n.test)} ? ${expr(n.trueExpr)} : ${expr(n.falseExpr)})`;
      }
      case 'isset': return `P.isset(${n.variables.map(expr).join(', ')})`;
      case 'empty': return `P.empty(${expr(n.expression)})`;
      case 'cast': {
        const e = expr(n.expr);
        if (n.type === 'int') return `Math.trunc(P.num(${e}))`;
        if (n.type === 'float') return `P.num(${e})`;
        if (n.type === 'string') return `P.str(${e})`;
        if (n.type === 'bool') return `P.truthy(${e})`;
        return fail(n, 'cast ' + n.type);
      }
      case 'post': case 'pre': {
        if (n.what.kind !== 'variable') fail(n, 'increment of non-variable');
        const v = expr(n.what), d = n.type === '+' ? '+ 1' : '- 1';
        return n.kind === 'pre' ? `(${v} = P.num(${v}) ${d})` : `((${v} = P.num(${v}) ${d}) ${n.type === '+' ? '- 1' : '+ 1'})`;
      }
      case 'silent': return `(await P.silent(async () => ${expr(n.expr)}))`;
      case 'call': return call(n);
      case 'new': {
        if (n.what.kind !== 'name') fail(n, 'dynamic new');
        return `(await B.newObject(c, ${J(n.what.name)}, [${(n.arguments ?? []).map(expr).join(', ')}]))`;
      }
      case 'name': {
        if (CONSTANTS.has(n.name)) return `P.${n.name}`;
        return `B.constant(c, ${J(n.name)})`;
      }
      case 'include': return include(n);
      case 'exit': return `c.exit(${n.expression ? expr(n.expression) : ''})`;
      case 'magic': return fail(n, 'magic constant ' + n.raw);
      default: return fail(n, 'expression ' + n.kind);
    }
  }

  /** An expression used as a condition. */
  function cond(n) {
    if (n.kind === 'bin' && ['==', '!=', '<>', '===', '!==', '<', '>', '<=', '>=', '&&', '||', 'and', 'or', 'xor'].includes(n.type)) return expr(n);
    if (n.kind === 'unary' && n.type === '!') return expr(n);
    if (n.kind === 'isset' || n.kind === 'empty' || n.kind === 'boolean') return expr(n);
    return `P.truthy(${expr(n)})`;
  }

  function bin(n) {
    const a = () => expr(n.left), b = () => expr(n.right);
    switch (n.type) {
      case '.': return `P.cat(${a()}, ${b()})`;
      case '+': return `(P.num(${a()}) + P.num(${b()}))`;
      case '-': return `(P.num(${a()}) - P.num(${b()}))`;
      case '*': return `(P.num(${a()}) * P.num(${b()}))`;
      case '/': return `(P.num(${a()}) / P.num(${b()}))`;
      case '%': return `(Math.trunc(P.num(${a()})) % Math.trunc(P.num(${b()})))`;
      case '==': return `P.eq(${a()}, ${b()})`;
      case '!=': case '<>': return `!P.eq(${a()}, ${b()})`;
      case '===': return `P.same(${a()}, ${b()})`;
      case '!==': return `!P.same(${a()}, ${b()})`;
      case '<': return `(P.cmp(${a()}, ${b()}) < 0)`;
      case '>': return `(P.cmp(${a()}, ${b()}) > 0)`;
      case '<=': return `(P.cmp(${a()}, ${b()}) <= 0)`;
      case '>=': return `(P.cmp(${a()}, ${b()}) >= 0)`;
      case '&&': case 'and': return `(${cond(n.left)} && ${cond(n.right)})`;
      case '||': case 'or': return `(${cond(n.left)} || ${cond(n.right)})`;
      case '??': return `(${a()} ?? ${b()})`;
      default: return fail(n, 'operator ' + n.type);
    }
  }

  /** Assignment, including into array elements and $_SESSION. */
  function assign(n) {
    let right = expr(n.right);
    const op = n.operator;
    if (op !== '=') {
      const cur = expr(n.left);
      if (op === '.=') right = `P.cat(${cur}, ${right})`;
      else if (op === '+=') right = `(P.num(${cur}) + P.num(${right}))`;
      else if (op === '-=') right = `(P.num(${cur}) - P.num(${right}))`;
      else fail(n, 'assignment ' + op);
    }
    return store(n.left, right);
  }

  function store(left, value) {
    if (left.kind === 'variable') {
      if (left.name === '_SESSION' || SUPERGLOBALS[left.name]) fail(left, 'assigning a superglobal');
      return `(${expr(left)} = ${value})`;
    }
    if (left.kind === 'offsetlookup') {
      if (left.what.kind === 'variable' && left.what.name === '_SESSION') {
        if (!left.offset) fail(left, '$_SESSION[]');
        return `c.setSession(P.str(${key(left.offset)}), ${value})`;
      }
      if (left.what.kind === 'variable' && SUPERGLOBALS[left.what.name]) {
        return `(${expr(left.what)}[P.str(${key(left.offset)})] = ${value})`;
      }
      const inner = `P.setIdx(${expr(left.what)}, ${left.offset ? key(left.offset) : 'null'}, ${value})`;
      return store(left.what, inner);
    }
    return fail(left, 'assignment target ' + left.kind);
  }

  function call(n) {
    const args = (n.arguments ?? []).map(expr);
    if (n.what.kind === 'propertylookup') {
      return `(await B.method(c, ${expr(n.what.what)}, ${J(n.what.offset.name)}, [${args.join(', ')}]))`;
    }
    if (n.what.kind !== 'name') fail(n, 'dynamic call');
    const name = n.what.name;
    if (functions.has(name)) return `(await ${name}(c${args.length ? ', ' + args.join(', ') : ''}))`;
    if (PURE.has(name)) return `P.${name}(${args.join(', ')})`;
    if (CTX.has(name)) return `(await B.fn(c, ${J(name)}, [${args.join(', ')}]))`;
    return fail(n, 'function ' + name + '()');
  }

  function include(n) {
    if (n.target.kind !== 'string') fail(n, 'dynamic include');
    const target = posix.normalize(posix.join(scriptDir || '.', n.target.value));
    if (RUNTIME_INCLUDES[target]) return `(await B.include(c, ${J(target)}))`;
    if (!existsSync(join(APP, target))) fail(n, 'include of missing file ' + target);
    return `(await B.include(c, ${J(target)}))`;
  }

  // ---------- echo with escaping ----------
  /** Text from variables/DB is escaped; literal HTML and function results are not. */
  function echoExpr(n) {
    switch (n.kind) {
      case 'string': case 'number': return expr(n);
      case 'encapsed': return `P.cat(${n.value.map(p => echoExpr(p.expression)).join(', ')})`;
      case 'bin': if (n.type === '.') return `P.cat(${echoExpr(n.left)}, ${echoExpr(n.right)})`; break;
      case 'retif': if (n.trueExpr) return `(${cond(n.test)} ? ${echoExpr(n.trueExpr)} : ${echoExpr(n.falseExpr)})`; break;
      case 'variable': if (htmlVars.has(n.name)) return expr(n); return `P.htmlspecialchars(${expr(n)})`;
      case 'offsetlookup': return `P.htmlspecialchars(${expr(n)})`;
    }
    return expr(n);
  }

  // ---------- statements ----------
  function block(nodes, ind) { return nodes.map(s => stmt(s, ind)).join(''); }
  function body(n, ind) {
    if (!n) return '';
    return n.kind === 'block' ? block(n.children, ind) : stmt(n, ind);
  }

  function stmt(n, ind) {
    const I = '  '.repeat(ind);
    switch (n.kind) {
      case 'inline': return n.value === '' ? '' : `${I}c.echo(${J(n.value)});\n`;
      case 'echo': return `${I}c.echo(${n.expressions.map(echoExpr).join(', ')});\n`;
      case 'expressionstatement': {
        const e = n.expression;
        if (e.kind === 'post' || e.kind === 'pre') {
          return `${I}${store(e.what, `P.num(${expr(e.what)}) ${e.type === '+' ? '+' : '-'} 1`)};\n`;
        }
        return `${I}${expr(e)};\n`;
      }
      case 'block': return block(n.children, ind);
      case 'if': {
        let s = `${I}if (${cond(n.test)}) {\n${body(n.body, ind + 1)}${I}}`;
        let alt = n.alternate;
        while (alt && alt.kind === 'if') {
          s += ` else if (${cond(alt.test)}) {\n${body(alt.body, ind + 1)}${I}}`;
          alt = alt.alternate;
        }
        if (alt) s += ` else {\n${body(alt, ind + 1)}${I}}`;
        return s + '\n';
      }
      case 'foreach': {
        const k = `__k${tmp++}`, v = `__v${tmp++}`;
        let s = `${I}for (const [${k}, ${v}] of P.iter(${expr(n.source)})) {\n`;
        if (n.key) s += `${I}  ${store(n.key, k)};\n`;
        if (n.value.byref) fail(n, 'foreach by reference');
        s += `${I}  ${store(n.value, v)};\n`;
        return s + body(n.body, ind + 1) + `${I}}\n`;
      }
      case 'for': {
        const init = (n.init ?? []).map(expr).join(', ');
        const test = (n.test ?? []).map(cond).join(' && ') || 'true';
        const inc = (n.increment ?? []).map(e => (e.kind === 'post' || e.kind === 'pre') ? `${expr(e.what)} = P.num(${expr(e.what)}) ${e.type} 1` : expr(e)).join(', ');
        return `${I}for (${init}; ${test}; ${inc}) {\n${body(n.body, ind + 1)}${I}}\n`;
      }
      case 'while': return `${I}while (${cond(n.test)}) {\n${body(n.body, ind + 1)}${I}}\n`;
      case 'switch': {
        const s = `__s${tmp++}`;
        let out = `${I}{\n${I}  const ${s} = ${expr(n.test)};\n${I}  switch (true) {\n`;
        for (const cs of n.body.children) {
          out += cs.test ? `${I}    case P.eq(${s}, ${expr(cs.test)}):\n` : `${I}    default:\n`;
          out += body(cs.body, ind + 3);
        }
        return out + `${I}  }\n${I}}\n`;
      }
      case 'break': if (n.level) fail(n, 'break N'); return `${I}break;\n`;
      case 'continue': if (n.level) fail(n, 'continue N'); return `${I}continue;\n`;
      case 'return': return `${I}return${n.expr ? ' ' + expr(n.expr) : ''};\n`;
      case 'function': return ''; // emitted separately
      case 'unset': return n.variables.map(v => `${I}${store(v, 'null')};\n`).join('');
      case 'global': fail(n, 'global'); break;
      case 'class': fail(n, 'class'); break;
      default: fail(n, 'statement ' + n.kind);
    }
    return '';
  }

  function func(n) {
    const mod = overrides[n.name.name];
    if (mod) return `async function ${n.name.name}(c: Ctx): Promise<any> {
  return (await import('../overrides/${mod}')).${n.name.name}(c);
}

`;
    const params = n.arguments.map(p => p.name.name);
    const defaults = n.arguments.map(p => (p.value ? ` = ${expr(p.value)}` : ''));
    const sig = params.map((p, i) => `${p}: any${defaults[i] ? '' : ' = null'}${defaults[i]}`.replace(/: any = null = /, ': any = ')).join(', ');
    let s = `async function ${n.name.name}(c: Ctx${sig ? ', ' + sig : ''}): Promise<any> {\n`;
    s += `  const $: Record<string, any> = {${params.join(', ')}};\n`;
    s += block(n.body.children, 1);
    return s + '}\n\n';
  }

  const top = ast.children.filter(n => n.kind !== 'function');
  const funcs = ast.children.filter(n => n.kind === 'function');

  let code;
  try {
    code = `// GENERATED by scripts/php2ts/convert-pages.mjs from app/${rel}.\n`
      + `// Edit by hand from here on; the PHP file is no longer used.\n`
      + `/* eslint-disable */\n// @ts-nocheck\n`
      + `import * as P from '../runtime/php';\nimport * as B from '../runtime/bridge';\nimport type { Ctx } from '../runtime/ctx';\n\n`
      + funcs.map(func).join('')
      + `export default async function run(c: Ctx): Promise<void> {\n  const $ = c.vars;\n${block(top, 1)}}\n`;
  } catch (e) {
    if (e instanceof Unsupported) problems.push(e.message); else throw e;
  }
  return { code, problems, scriptDir };
}

// ---------- which files ----------
const files = [
  ...readdirSync(APP).filter(f => f.endsWith('.php') && !SKIP.has(f) && !(f in OVERRIDDEN)),
  'scouts_guides_includes_file/title.php', 'scouts_guides_includes_file/footer.php', 'scouts_guides_includes_file/main_menu.php',
  'scouts_guides_logout/index.php',
  ...readdirSync(join(APP, 'scouts_guides_actions_file')).filter(f => f.endsWith('.php')).map(f => 'scouts_guides_actions_file/' + f).filter(f => !SKIP.has(f)),
];

mkdirSync(OUT, { recursive: true });
const KNOWN = knownPages();
const registry = [];
let failed = 0;
for (const rel of files) {
  const { code, problems } = convertFile(rel);
  if (problems.length) { failed++; console.log('NOT CONVERTED', problems.join('; ')); continue; }
  const mod = rel.replace(/\.php$/, '').replace(/[^a-zA-Z0-9]+/g, '_');
  // Links, form actions and redirects use clean URLs (x instead of x.php).
  // Included files (menu, title, footer) print links for the page that includes them, in app/.
  const scriptDir = posix.dirname(rel) === '.' || rel.startsWith('scouts_guides_includes_file/') ? 'app' : 'app/' + posix.dirname(rel);
  writeFileSync(join(OUT, mod + '.ts'), cleanUrls(code, scriptDir, KNOWN, before => /B\.include\(c, "$/.test(before)));
  registry.push([rel, mod]);
}
writeFileSync(join(OUT, '_registry.ts'),
  `// GENERATED: PHP path (relative to app/) -> converted module.\nimport type { Ctx } from '../runtime/ctx';\n\n`
  + `export const pages: Record<string, () => Promise<{ default: (c: Ctx) => Promise<void> }>> = {\n`
  + registry.map(([rel, mod]) => `  ${JSON.stringify(rel)}: () => import('./${mod}'),`).join('\n') + '\n'
  + Object.entries(OVERRIDDEN).map(([rel, mod]) => `  ${JSON.stringify(rel)}: () => import('../overrides/${mod}'),`).join('\n') + '\n};\n');
console.log(`converted ${registry.length} files, ${failed} need attention`);
