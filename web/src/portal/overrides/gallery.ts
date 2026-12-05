// addGallery from scouts_guides_user_action.php, hand-ported: the PHP used GD to
// shrink photos wider than 800px and re-save them (JPEG/WebP quality 70,
// PNG compression 7). Same behaviour with sharp.
import sharp from 'sharp';
import * as P from '../runtime/php';
import * as lib from '../lib';
import type { Ctx } from '../runtime/ctx';

const ALLOWED = ['jpg', 'jpeg', 'png', 'webp'];

export async function addGallery(c: Ctx): Promise<void> {
  const category_master_id = c.REQUEST.category_master_id;
  const user_id = c.REQUEST.user_id;
  const created_date = P.date('Y-m-d H:i:s');
  await c.mkdir('../gallery/');

  let added: unknown = false;
  const files = c.FILES.image_path;
  const names = P.get(files, 'name');
  if (files && P.truthy(P.get(names, 0))) {
    const count = P.count(names);
    for (let i = 0; i < count; i++) {
      if (!P.eq(P.get(P.get(files, 'error'), i), 0)) continue;
      const upload = c.uploaded(P.get(P.get(files, 'tmp_name'), i));
      const fileName = P.str(P.get(names, i));
      if (!upload) continue;
      const name = P.trim(P.get(c.REQUEST.name, i) ?? '');
      const description = P.trim(P.get(c.REQUEST.description, i) ?? '');
      const ext = P.strtolower(P.pathinfo(fileName, P.PATHINFO_EXTENSION));
      if (!ALLOWED.includes(ext)) continue;

      let out: Buffer;
      try {
        let img = sharp(upload.data, { failOn: 'error' });
        const meta = await img.metadata();
        if (!meta.width) throw new Error('not an image');
        if (meta.width > 800) img = img.resize({ width: 800 });
        out = ext === 'png' ? await img.png({ compressionLevel: 7 }).toBuffer()
          : ext === 'webp' ? await img.webp({ quality: 70 }).toBuffer()
          : await img.jpeg({ quality: 70 }).toBuffer();
      } catch {
        P.error_log('Invalid image uploaded: ' + fileName);
        continue;
      }
      const newName = `${P.date('YmdHis')}${P.rand(100, 999)}_${i}.${ext}`;
      const dest = c.path('../gallery/' + newName);
      if (!dest) continue;
      const { saveFile } = await import('../runtime/files');
      await saveFile(dest, out);
      added = await lib.addGallery(category_master_id, name, description, newName, user_id, created_date, 'yes');
    }
  }
  c.header(P.truthy(added) ? 'Location:../add_gallery.php?auth=s' : 'Location:../add_gallery.php?auth=f');
}
