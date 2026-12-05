// index.php: scrolling headline and the three circular boxes on the home page.
import { data, type Row } from '@/lib/data';
import { html, raw } from '@/lib/html';
import { currentYear, dmy } from '@/lib/php';
import type { Slots } from '@/lib/render';

/** One current-year circular, as printed inside the scrolling boxes. */
function circularItem(r: Row, indent: string) {
  const i = raw(indent);
  return html`
${i}<a href="app/circular/${raw(r.circular)}" target="_blank" style="text-decoration: underline !important; color:#d3d0d0;">
${i}    <p style="margin-bottom:-20px; font-weight:bolder; color:#1e1e1e; font-size:14px;">
${i}        ${raw(r.description)}
${i}        <img src="assets/img/pdf-icon.webp" width="30px" />
${i}    </p>
${i}    <i class="fab fa-pencil" aria-hidden="true"></i>
${i}    <h5 style="font-size:13px; text-align:justify; color:#303030;margin-bottom:5px;">
${i}        ${raw(r.name)}
${i}    </h5>
${i}</a>
${i}<h6 style="padding:5px; border:1px dashed #eee; text-align:right;">
${i}    <img src="assets/img/published_icon.webp" width="20px" loading="lazy" />
${i}    Published on :
${i}    ${r.published_on ? dmy(r.published_on) : ''}
${i}</h6>
${i}<p>&nbsp;</p>
`;
}

/** Links to the full list for each earlier year. */
function yearLinks(page: string, label: string, years: string[], indent: string) {
  const i = raw(indent);
  return html`${years.map(y => html`
${i}<a href="${raw(page)}?year=${raw(y)}" style="text-decoration: underline !important; color:#d3d0d0;">
${i}    <p style="margin-bottom:-20px; font-weight:bolder; color:#1e1e1e; font-size:14px;">
${i}        ${raw(label)}${raw(y)})
${i}        <img src="assets/img/pdf-icon.webp" width="30px" />
${i}    </p>
${i}</a>
${i}<p>&nbsp;</p>
`)}`;
}

/** Splits one circular type into this year's items and the distinct earlier years (in list order). */
function split(all: Row[], circularName: string, year: string) {
  const current: Row[] = [];
  const years: string[] = [];
  for (const r of all) {
    if (r.circular_name != circularName) continue;
    if (String(r.year) == year) current.push(r);
    else if (!years.includes(String(r.year))) years.push(String(r.year));
  }
  return { current, years };
}

export async function home(): Promise<Slots> {
  // The home page must always show: if the database can't be reached, show it
  // with empty circular boxes instead of an error page.
  let circulars: Row[] = [], headings: Row[] = [];
  try {
    [circulars, headings] = await Promise.all([data().circulars(), data().scrollingHeadings()]);
  } catch (e) {
    console.error('[home] database unavailable, showing the page without circulars:', (e as Error).message);
  }
  const year = currentYear();
  const boyGirl = split(circulars, 'Boy girl program', year);
  const adult = split(circulars, 'Adult training', year);
  const notice = split(circulars, 'Notice', year);
  const ind = '                                            ';

  return {
    scrolling: raw(headings.map(h => '⭐ ' + h.name).join(' | ')),
    boyGirl: html`${boyGirl.current.map(r => circularItem(r, ind))}${yearLinks('boy_girl_program_circular', 'Boy-Girl Program Circular(', boyGirl.years, ind)}`,
    adult: html`${adult.current.map(r => circularItem(r, ind))}${yearLinks('adult_training_circular', 'Adult Training Circular(', adult.years, ind)}`,
    noticeCurrent: html`${notice.current.map(r => circularItem(r, '                            '))}`,
    noticeYears: yearLinks('notice', 'Notice Circular (', notice.years, '                            '),
  };
}
