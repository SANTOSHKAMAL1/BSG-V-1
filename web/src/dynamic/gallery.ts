// gallery.php and view_images.php
import { data } from '@/lib/data';
import { html, raw } from '@/lib/html';
import type { PageRequest, Slots } from '@/lib/render';

export async function gallery(): Promise<Slots> {
  const categories = await data().galleryCategories();
  return {
    cards: html`${categories.map(r => html`
                    <div class="col-md-3 mb-4">
                        <div class="gallery-card">

                            <div class="gallery-img-wrapper">
                                <a href="view_images.php?category_master_id=${raw(r.category_master_id)}" target="_blank">
                                    <img src="assets/img/default_logo.jpg" alt="">

                                    <div class="gallery-overlay">
                                        <span>View Image</span>
                                    </div>
                                </a>
                            </div>

                            <h5 class="gallery-title"
                                title="${r.category_name}">
                                ${r.category_name}
                            </h5>

                        </div>
                    </div>
                `)}`,
  };
}

export async function viewImages(req: PageRequest): Promise<Slots> {
  const id = req.query.get('category_master_id') ?? '';
  const images = await data().galleryByCategory(id);
  return {
    title: raw(images[0]?.category_name ?? ''),
    cards: html`${images.map(r => {
      const img = r.image_path ? String(r.image_path) : 'default-bsg.jpg';
      return html`

                    <div class="col-lg-3 col-md-4 col-sm-6">

                        <div class="gallery-card">

                            <!-- IMAGE -->
                            <div class="gallery-item">

                                <a href="app/gallery/${raw(img)}"
                                   data-lightbox="gallery"
                                   data-title="${r.name}">

                                    <img src="app/gallery/${raw(img)}"
                                         alt="${r.name}">

                                    <div class="gallery-overlay">
                                        <span class="zoom-icon">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                                <circle cx="11" cy="11" r="7" stroke="white" stroke-width="2"/>
                                                <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                    </div>

                                </a>

                            </div>

                            <!-- ✅ TITLE BELOW -->
                            <h5 class="gallery-title"
                                title="${r.name}">
                                ${r.name}
                            </h5>

                        </div>

                    </div>

                `;
    })}`,
  };
}
