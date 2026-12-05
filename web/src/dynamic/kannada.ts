// The three Kannada pages (/kannada/...) that read the database or the URL.
// The rest of the Kannada site is static. Output matches the live PHP pages
// byte for byte, including their \r\n line ends (tests/kannada.test.ts).
import { data, type Row } from '@/lib/data';
import { esc, raw } from '@/lib/html';
import type { PageRequest, Slots } from '@/lib/render';
import { REGION_NAMES } from './region';
import { stateOfficers } from './officers';

const NL = '\r\n';
const sp = (n: number) => ' '.repeat(n);
const NONE = 'No Record Available';
/** PHP's empty(): no value, '' or '0'. */
const empty = (v: unknown) => v == null || String(v) === '' || String(v) === '0';

/** register.php: the ?auth= message and the district / state dropdowns. */
async function register(req: PageRequest): Promise<Slots> {
  const auth = req.query.get('auth');
  const [districts, states] = await Promise.all([data().districtAssociations(), data().states()]);
  return {
    'if:authFailed': auth === 'f' ? '1' : '',
    'if:authDuplicate': auth === 'd' ? '1' : '',
    districtOptions: raw(districts.map(d =>
      `${sp(108)}<option value="${d.district_association_master_id}">${d.district_association_name}</option>\n`).join('') + sp(100)),
    states: raw(sp(52) + states.map(s =>
      `${sp(24)}\t\t\t\t\t\t\t\t    <option value="${s.state_master_id}">${s.state_name}</option>\n${sp(24)}\t\t\t\t\t\t\t`).join('')
      + `${sp(24)}\t\t\t\t\t\t`),
  };
}

/** One value cell: dark text, or grey "No Record Available". */
const cell = (v: unknown, indent = 36, attrs = '') =>
  `${sp(indent)}<td ${attrs}style="font-size: 14px; color: ${empty(v) ? '#9E9E9E' : '#212529'};">${NL}`
  + `${sp(40)}${empty(v) ? NONE : String(v)}${sp(36)}</td>${NL}`;
const noneCell = (attrs = '') => `${sp(36)}<td ${attrs}style="font-size: 14px;color: #9E9E9E;">${NONE}</td>${NL}`;
const ROW = `${sp(64)}<tr>${NL}`, END = `${sp(32)}</tr>${NL}`;

/** region_info.php?regionId=..&bunnies=..: counts from the map, then the district's associations. */
async function regionInfo(req: PageRequest): Promise<Slots> {
  const q = (k: string) => req.query.get(k) ?? '';
  const code = q('regionId');
  const regionName = REGION_NAMES[code] ?? code;
  const associations = await data().districtAssociationsByName(regionName);
  const da: Row = associations[0] ?? {};
  const locals = associations.length ? await data().localAssociationsByDistrict(da.district_master_id ?? '') : [];

  // This page shows WhatsApp columns that the table does not have, so they are always empty.
  const daRow = associations.length
    ? ROW + sp(36) + NL
      + cell(da.district_name, 35) + NL
      + [da.district_chief_commissioner_name, da.district_chief_commissioner_mobile, '',
         da.district_secretary_name, da.district_secretary_mobile, ''].map(v => cell(v)).join('')
      + cell(empty(da.district_charter_no) ? '' : `${da.district_charter_no} - ${da.district_charter_no_date ?? ''}`)
      + END
    : ROW + noneCell().repeat(8) + END;
  const daAddress = associations.length
    ? ROW + cell(da.district_chief_commissioner_address, 36, 'colspan="4" ') + cell(da.district_secretary_address, 36, 'colspan="4" ') + END
    : ROW + noneCell(' colspan="4" ').repeat(2) + END;
  const local = locals.length
    ? locals.map(l => ROW + cell(l.local_association_name, 37)
        + [l.local_association_secretary, l.local_association_mobile_number, l.local_association_whatups_number,
           l.local_association_address].map(v => cell(v)).join('') + END).join('')
    : ROW + noneCell().repeat(5) + END;

  return {
    // Values from the URL are escaped (the PHP printed them raw).
    title: esc(regionName),
    bunnies: esc(q('bunnies')), cubs: esc(q('cubs')), bulbul: esc(q('bulbul')), scouts: esc(q('scouts')),
    guides: esc(q('guides')), rangers: esc(q('rangers')), rovers: esc(q('rovers')),
    daRow: raw(daRow), daAddress: raw(daAddress), local: raw(local),
  };
}

export const kannadaPages: Record<string, (req: PageRequest) => Promise<Slots>> = {
  register,
  region_info: regionInfo,
  state_officers_information: stateOfficers,
};
