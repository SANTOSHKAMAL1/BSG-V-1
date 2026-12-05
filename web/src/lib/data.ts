// Data access for the public site. Every query is parameterized (the PHP
// versions pasted request values straight into SQL). The queries otherwise
// return the same rows as the functions in app/scouts_guides_library_file/
// scouts_guides_user.php, so pages show exactly the same data.
import mysql from 'mysql2/promise';

export type Row = Record<string, any>;

export interface DataSource {
  circulars(): Promise<Row[]>;                       // fetchCircular
  scrollingHeadings(): Promise<Row[]>;               // fetchScrollingHeading
  publicationYears(): Promise<Row[]>;                // fetchPublicationsDistinct
  publicationsByYear(year: string): Promise<Row[]>;  // fetchPublicationsByYear
  galleryCategories(): Promise<Row[]>;               // fetchGalleryBYCategory
  galleryByCategory(id: string): Promise<Row[]>;     // fetchGalleryBYCategoryID
  districtAssociationsByName(name: string): Promise<Row[]>; // fetchDistrictAssociationBYRegionID
  localAssociationsByDistrict(districtId: string | number): Promise<Row[]>; // fetchLocalAssociationBYDistrict
  unitsByDistrictAssociation(id: string | number): Promise<Row[]>; // fetchUnitsByDistrict
  resultByUniqueId(uniqueId: string): Promise<Row[]>; // fetchResultMasterBYUniqueID
  districtAssociations(): Promise<Row[]>;            // fetchDistrictAssociation
  states(): Promise<Row[]>;                          // fetchState
}

let pool: mysql.Pool | undefined;
function db(): mysql.Pool {
  if (!pool) {
    const { DB_HOST, DB_PORT, DB_USER, DB_PASSWORD, DB_NAME } = process.env;
    if (!DB_NAME || !DB_USER) throw new Error('Database is not configured: set DB_HOST, DB_USER, DB_PASSWORD and DB_NAME');
    pool = mysql.createPool({
      host: DB_HOST || 'localhost', port: Number(DB_PORT || 3306),
      user: DB_USER, password: DB_PASSWORD ?? '', database: DB_NAME,
      // Each Vercel function instance has its own pool; keep it small there.
      connectionLimit: Number(process.env.DB_POOL_SIZE || 10), charset: 'utf8mb4',
      ...(process.env.DB_SSL === 'true' ? { ssl: { rejectUnauthorized: false } } : {}),
      dateStrings: true, // return DATE/DATETIME as text, like mysqli
    });
  }
  return pool;
}

async function q(sql: string, params: unknown[] = []): Promise<Row[]> {
  const [rows] = await db().query(sql, params);
  return rows as Row[];
}

// Pages are read far more often than the admin portal changes them, so keep
// results for a short time instead of querying on every visit.
const TTL_MS = Number(process.env.DATA_CACHE_SECONDS ?? 60) * 1000;
const cache = new Map<string, { at: number; rows: Promise<Row[]> }>();
function cached(key: string, load: () => Promise<Row[]>): Promise<Row[]> {
  const hit = cache.get(key);
  if (hit && Date.now() - hit.at < TTL_MS) return hit.rows;
  const rows = load();
  cache.set(key, { at: Date.now(), rows });
  rows.catch(() => cache.delete(key));
  return rows;
}

export const mysqlData: DataSource = {
  circulars: () => cached('circulars', () => q(
    `SELECT circular.*, users.user_name FROM circular
     INNER JOIN users ON users.user_id = circular.user_id
     WHERE circular.status = 'yes' ORDER BY circular.circular_id DESC`)),
  scrollingHeadings: () => cached('scrolling', () => q(
    `SELECT scrolling_heading.*, users.user_name FROM scrolling_heading
     INNER JOIN users ON users.user_id = scrolling_heading.user_id
     WHERE scrolling_heading.status = 'yes'`)),
  publicationYears: () => cached('pubYears', () => q(
    `SELECT DISTINCT year FROM publications WHERE status = 'yes'`)),
  publicationsByYear: year => cached(`pub:${year}`, () => q(
    `SELECT * FROM publications WHERE year = ? AND status = 'yes'`, [year])),
  galleryCategories: () => cached('galCats', () => q(
    `SELECT DISTINCT g.category_master_id, c.category_name FROM gallery AS g
     INNER JOIN category_master AS c ON c.category_master_id = g.category_master_id`)),
  galleryByCategory: id => cached(`gal:${id}`, () => q(
    `SELECT gallery.*, category_master.category_name FROM gallery
     INNER JOIN category_master ON category_master.category_master_id = gallery.category_master_id
     WHERE gallery.category_master_id = ? AND gallery.status = 'yes'
     ORDER BY gallery.gallery_id DESC`, [id])),
  districtAssociationsByName: name => cached(`da:${name}`, () => q(
    `SELECT district_association_master.*, users.user_name, district_master.district_name
     FROM district_association_master
     INNER JOIN users ON district_association_master.user_id = users.user_id
     INNER JOIN district_master ON district_master.district_master_id = district_association_master.district_master_id
     WHERE district_association_master.status = 'yes'
       AND district_association_master.district_association_name = ?`, [name])),
  localAssociationsByDistrict: id => cached(`la:${id}`, () => q(
    `SELECT local_association_master.*, district_master.district_name FROM local_association_master
     INNER JOIN district_master ON district_master.district_master_id = local_association_master.district_master_id
     WHERE local_association_master.district_master_id = ?`, [id])),
  unitsByDistrictAssociation: id => cached(`units:${id}`, () => q(
    `SELECT unit_leader_master.*, local_association_master.local_association_name,
            district_association_master.district_association_name
     FROM unit_leader_master
     INNER JOIN local_association_master ON local_association_master.local_association_master_id = unit_leader_master.local_association_master_id
     INNER JOIN district_association_master ON district_association_master.district_association_master_id = unit_leader_master.district_association_master_id
     WHERE unit_leader_master.district_association_master_id = ? AND unit_leader_master.status = 'yes'`, [id])),
  // Results are looked up by a private ID, so they are never cached.
  resultByUniqueId: id => q(`SELECT * FROM result_master WHERE is_active = 'yes' AND unique_id = ?`, [id]),
  districtAssociations: () => cached('das', () => q(
    `SELECT district_association_master.*, users.user_name, district_master.district_name
     FROM district_association_master
     INNER JOIN users ON district_association_master.user_id = users.user_id
     INNER JOIN district_master ON district_master.district_master_id = district_association_master.district_master_id
     WHERE district_association_master.status = 'yes'`)),
  states: () => cached('states', () => q(
    `SELECT state_master.*, users.user_name FROM state_master
     INNER JOIN users ON users.user_id = state_master.user_id
     WHERE state_master.status = 'yes'`)),
};

let source: DataSource = mysqlData;
export const data = (): DataSource => source;
/** For tests: swap in fixture data. */
export function setDataSource(s: DataSource) { source = s; }
