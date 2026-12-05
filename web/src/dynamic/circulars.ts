// notice.php, boy_girl_program_circular.php, adult_training_circular.php:
// a client-side table fed from a JSON array of one circular type.
import { data } from '@/lib/data';
import { raw, scriptJson } from '@/lib/html';
import type { Slots } from '@/lib/render';

export const circularList = (circularName: string) => async (): Promise<Slots> => {
  const rows = (await data().circulars()).filter(r => r.circular_name == circularName);
  const items = rows.map((r, i) => ({ id: i + 1, name: r.description, file: r.circular, date: r.published_on }));
  return { data: raw(`const data = ${scriptJson(items)};`) };
};
