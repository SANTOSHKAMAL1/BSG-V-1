// Database helpers for the portal library (lib.ts). Rows come back with every
// value as a string (or null), exactly like mysqli did for the PHP pages, so the
// converted pages compare and print values the same way.
import mysql from 'mysql2/promise';
import { current } from './context';
import { str as phpStr, date } from './php';

export type Row = Record<string, string | null>;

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
      typeCast: (field, next) => (field.type === 'GEOMETRY' ? next() : field.string()),
    });
  }
  return pool;
}

/** For tests: replace how statements run. */
export type Executor = (sql: string, params: unknown[]) => Promise<any>;
let executor: Executor = async (sql, params) => (await db().query(sql, params))[0];
export function setExecutor(e: Executor) { executor = e; }

export async function list(sql: string, params: unknown[]): Promise<Row[]> {
  return (await executor(sql, params)) as Row[];
}
/** PHP: 1 if any row changed, else 0. */
export async function affected(sql: string, params: unknown[]): Promise<number> {
  const r = await executor(sql, params);
  return r?.affectedRows ? 1 : 0;
}
/** PHP: the new row's id (0 if none). */
export async function insertId(sql: string, params: unknown[]): Promise<number> {
  const r = await executor(sql, params);
  return Number(r?.insertId ?? 0);
}

export const str = phpStr;

/** The callers build "'a','b'" for IN (...); turn it back into a list of values. */
export function inList(v: unknown): string[] {
  const s = phpStr(v).trim();
  if (s === '') return [''];
  return s.replace(/^'|'$/g, '').split("','");
}

export function session(): Record<string, any> { return current().SESSION; }
export function now(): string { return date('Y-m-d H:i:s'); }
