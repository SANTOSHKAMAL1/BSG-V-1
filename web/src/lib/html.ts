// Small HTML helpers for building page fragments safely.

const ESC: Record<string, string> = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };

/** Same output as PHP htmlspecialchars() with its defaults (ENT_QUOTES). */
export function esc(value: unknown): string {
  return String(value ?? '').replace(/[&<>"']/g, c => ESC[c]);
}

/** A value already known to be safe HTML (e.g. a DB field admins enter as HTML). */
export class Raw { constructor(readonly html: string) {} toString() { return this.html; } }
export const raw = (h: unknown) => new Raw(String(h ?? ''));

/**
 * Tagged template: interpolated values are escaped unless wrapped in raw();
 * arrays are joined; null/undefined/false render as nothing.
 */
export function html(strings: TemplateStringsArray, ...values: unknown[]): Raw {
  let out = strings[0];
  values.forEach((v, i) => { out += render(v) + strings[i + 1]; });
  return new Raw(out);
}

function render(v: unknown): string {
  if (v == null || v === false) return '';
  if (v instanceof Raw) return v.html;
  if (Array.isArray(v)) return v.map(render).join('');
  return esc(v);
}

/** JSON for embedding inside a <script> block (cannot close the tag). */
export function scriptJson(data: unknown): string {
  // Replace '<' and the two JS line-separator characters (U+2028, U+2029) with
  // unicode escapes. Built from char codes so no escape sequences are needed here.
  const BACKSLASH = String.fromCharCode(92);
  const special = new RegExp('[<' + String.fromCharCode(0x2028, 0x2029) + ']', 'g');
  return JSON.stringify(data).replace(special, c => BACKSLASH + 'u' + c.charCodeAt(0).toString(16).padStart(4, '0'));
}
