// Date formatting that matches what the PHP pages printed.
// The DB returns dates as strings (dateStrings: true), like mysqli did.

const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July',
  'August', 'September', 'October', 'November', 'December'];

/** Parse 'YYYY-MM-DD[ HH:MM:SS]' as a calendar date (no timezone shifts). */
function parts(s: string): [number, number, number] | null {
  const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(s.trim());
  if (!m || m[1] === '0000') return null;
  return [+m[1], +m[2], +m[3]];
}

/** PHP date("d/m/Y", strtotime($s)). */
export function dmy(s: string | null | undefined): string {
  const p = s ? parts(s) : null;
  if (!p) return s ? '01/01/1970' : '';
  return `${String(p[2]).padStart(2, '0')}/${String(p[1]).padStart(2, '0')}/${p[0]}`;
}

/** PHP date('F Y', strtotime($s)). */
export function monthYear(s: string | null | undefined): string {
  const p = s ? parts(s) : null;
  if (!p) return 'January 1970';
  return `${MONTHS[p[1] - 1]} ${p[0]}`;
}

/** Current year in India, like date("Y") with Asia/Calcutta. */
export function currentYear(now = new Date()): string {
  return new Intl.DateTimeFormat('en-IN', { year: 'numeric', timeZone: 'Asia/Kolkata' }).format(now);
}
