// Sample rows shaped like the real tables, for rendering tests.
import type { DataSource, Row } from '@/lib/data';
import { currentYear } from '@/lib/php';

const Y = currentYear();
const LAST = String(Number(Y) - 1);

export const calls: Array<[string, unknown[]]> = [];
const rec = <T>(name: string, args: unknown[], rows: T) => { calls.push([name, args]); return Promise.resolve(rows); };

export const circulars: Row[] = [
  { circular_id: 5, circular_name: 'Notice', year: Y, circular: 'n5.pdf', description: 'State rally notice', name: 'Rally at Mysuru', published_on: `${Y}-02-03` },
  { circular_id: 4, circular_name: 'Boy girl program', year: Y, circular: 'bg4.pdf', description: 'Camp circular', name: 'Summer camp', published_on: `${Y}-01-15 10:00:00` },
  { circular_id: 3, circular_name: 'Boy girl program', year: LAST, circular: 'bg3.pdf', description: 'Old camp', name: 'Old', published_on: `${LAST}-05-01` },
  { circular_id: 2, circular_name: 'Adult training', year: LAST, circular: 'at2.pdf', description: 'Training </script><b>x', name: 'Basic course', published_on: '' },
  { circular_id: 1, circular_name: 'Notice', year: LAST, circular: 'n1.pdf', description: 'Old notice', name: 'Old', published_on: `${LAST}-12-31` },
];

export const fixtureData: DataSource = {
  circulars: () => rec('circulars', [], circulars),
  scrollingHeadings: () => rec('scrollingHeadings', [], [{ name: 'Jamboree 2027' }, { name: 'Results out' }]),
  publicationYears: () => rec('publicationYears', [], [{ year: '2025' }, { year: '2026' }]),
  publicationsByYear: (y) => rec('publicationsByYear', [y], [{ document_path: 'mag.pdf', image_path: 'mag.webp', date: '2026-03-01' }]),
  galleryCategories: () => rec('galleryCategories', [], [{ category_master_id: 7, category_name: 'Camps & Rallies' }]),
  galleryByCategory: (id) => rec('galleryByCategory', [id], id === '7'
    ? [{ category_name: 'Camps & Rallies', name: 'Day "1"', image_path: 'g1.jpg' }, { category_name: 'Camps & Rallies', name: 'Day 2', image_path: '' }]
    : []),
  districtAssociationsByName: (n) => rec('districtAssociationsByName', [n], n === 'KALABURAGI'
    ? [{ district_master_id: 12, district_name: 'Kalaburagi', district_association_president: 'A. President', district_vice_president_1: '',
        district_charter_no: 'KA-12', district_charter_no_date: '2001-01-01', district_secretary_address: 'Main Road' }]
    : []),
  localAssociationsByDistrict: (id) => rec('localAssociationsByDistrict', [id], String(id) === '12'
    ? [{ local_association_name: 'Aland', local_association_secretary: '', local_association_mobile_number: '99', local_association_whatups_number: '', local_association_address: 'Aland town' }]
    : []),
  unitsByDistrictAssociation: (id) => rec('unitsByDistrictAssociation', [id], String(id) === '12'
    ? [{ name: 'Unit Leader One', UID: 'U1', email_id: 'u1@example.com', contact_no: '123' }] : []),
  resultByUniqueId: (id) => rec('resultByUniqueId', [id], id === 'RP-1'
    ? [{ unique_id: 'RP-1', district: 'Udupi', bsg_uid: 'B1', applicant_name: 'Asha & Co', father_name: 'F', mother_name: 'M', section: 'Guide', college_name: 'C', dob: '2008-01-01', remarks: 'QUALIFIED' }]
    : []),
  districtAssociations: () => rec('districtAssociations', [], [{ district_association_master_id: 3, district_association_name: 'Udupi' }]),
  states: () => rec('states', [], [{ state_master_id: 1, state_name: 'Karnataka' }]),
};
