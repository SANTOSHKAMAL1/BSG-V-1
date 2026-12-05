// The request being handled, available to library code without passing it around.
import { AsyncLocalStorage } from 'node:async_hooks';
import type { Ctx } from './ctx';

const store = new AsyncLocalStorage<Ctx>();

export function current(): Ctx {
  const c = store.getStore();
  if (!c) throw new Error('No portal request in progress');
  return c;
}

export function runWith<T>(c: Ctx, fn: () => Promise<T>): Promise<T> {
  return store.run(c, fn);
}
