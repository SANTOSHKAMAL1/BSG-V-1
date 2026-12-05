// region_info.php?regionId=...&bunnies=..&cubs=..: a district's association,
// local associations and unit leaders (linked from the map on the home page).
import { data, type Row } from '@/lib/data';
import { html, raw } from '@/lib/html';
import type { PageRequest, Slots } from '@/lib/render';

// Map region codes used by the home-page map to district association names.
export const REGION_NAMES: Record<string, string> = {
  BANGALORE_RURAL: 'Bengaluru Rural',
  BANGALORE_URBAN: 'Bruhat Bengaluru Mahanagara Palike',
  DAKSHINA_KANNADA: 'DAKSHINA KANNADA',
  GULBARGA: 'KALABURAGI',
  BANGALORE_NORTH: 'BENGALURU NORTH',
  BANGALORE_SOUTH: 'BENGALURU SOUTH',
  BANGALORE_EAST: 'BENGALURU EAST',
};

const NONE = 'No Record Available';
const has = (v: unknown) => v != null && String(v) !== '';

/** A cell that shows the value in dark text, or a grey "No Record Available". */
function cell(value: unknown, attrs = '', text?: string, indent = '                                    ') {
  return html`${raw(indent)}<td ${raw(attrs)}style="font-size: 14px; color: ${has(value) ? '#212529' : '#9E9E9E'};">
                                        ${raw(has(value) ? (text ?? String(value)) : NONE)}
                                    </td>
`;
}
const emptyCell = (attrs = '') => html`                                    <td ${raw(attrs)}style="font-size: 14px;color: #9E9E9E;">${NONE}</td>
`;

export async function regionInfo(req: PageRequest): Promise<Slots> {
  const q = (k: string) => req.query.get(k) ?? '';
  const code = q('regionId');
  const regionName = REGION_NAMES[code] ?? code;

  const associations = await data().districtAssociationsByName(regionName);
  const da: Row = associations[0] ?? {};
  // As in the PHP page, both lists are looked up by the district id.
  const districtId = da.district_master_id ?? '';
  const [locals, units] = await Promise.all([
    data().localAssociationsByDistrict(districtId),
    data().unitsByDistrictAssociation(districtId),
  ]);
  const found = associations.length > 0;

  const daFields1 = ['district_name', 'district_association_president', 'district_vice_president_1',
    'district_vice_president_2', 'district_vice_president_3', 'district_vice_president_4',
    'district_vice_president_5', 'district_vice_president_6', 'district_chief_commissioner_name',
    'district_chief_commissioner_mobile'];
  const daFields2 = ['district_commissioner_scout_name', 'district_commissioner_scout_mobile',
    'district_commissioner_guide_name', 'district_commissioner_guide_mobile', 'district_treasurer_name',
    'district_treasurer_mobile', 'district_secretary_name', 'district_secretary_mobile'];

  return {
    // Request values are shown on the page, so they are escaped.
    title: html`${regionName}`,
    bunnies: html`${q('bunnies')}`, cubs: html`${q('cubs')}`, bulbul: html`${q('bulbul')}`,
    scouts: html`${q('scouts')}`, guides: html`${q('guides')}`, rangers: html`${q('rangers')}`,
    rovers: html`${q('rovers')}`,

    da1: found
      ? html`<tr>
${daFields1.map(f => cell(da[f]))}                                </tr>
                                `
      : html`<tr>
${Array.from({ length: 8 }, () => emptyCell())}                                </tr>
                                `,
    da2: html`${daFields2.map(f => cell(da[f]))}${cell(da.district_charter_no, 'colspan="2" ',
      `${da.district_charter_no ?? ''} - ${da.district_charter_no_date ?? ''}`)}`,
    da3: found
      ? html`<tr>
${cell(da.district_chief_commissioner_address, 'colspan="5" ')}${cell(da.district_secretary_address, 'colspan="5" ')}                                </tr>
                                `
      : html`<tr>
${emptyCell(' colspan="5" ')}${emptyCell(' colspan="5" ')}                                </tr>
                                `,
    local: locals.length
      ? html`${locals.map(l => html`
                                <tr>
${['local_association_name', 'local_association_secretary', 'local_association_mobile_number',
  'local_association_whatups_number', 'local_association_address'].map(f => cell(l[f]))}                                </tr>
                                `)}`
      : html`
                                <tr>
${Array.from({ length: 5 }, () => emptyCell())}                                </tr>
                                `,
    units: html`${units.map(u => html`
                           <tr>
                                <td>${raw(u.name)}</td>
                                <td>${raw(u.UID)}</td>
                                <td>${raw(u.email_id)}</td>
                                <td>${raw(u.contact_no)}</td>
                           </tr>
                           `)}`,
  };
}
