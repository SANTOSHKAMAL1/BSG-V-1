// publications.php
import { data } from '@/lib/data';
import { html, raw } from '@/lib/html';
import { currentYear, monthYear } from '@/lib/php';
import type { PageRequest, Slots } from '@/lib/render';

export async function publications(req: PageRequest): Promise<Slots> {
  const requested = req.query.get('year') ?? '';
  const year = requested !== '' ? requested : currentYear();
  const [years, items] = await Promise.all([data().publicationYears(), data().publicationsByYear(year)]);
  return {
    // As before, a year button is highlighted only when ?year= was given.
    years: html`${years.map(r => html`
                        <div class="col-lg-3 mb-2">
                            <a
                                href="publications.php?year=${raw(r.year)}"
                                class="btn btn_theme btn_md"
                                style="width:100%; background:${requested == String(r.year) ? '#1e3b77' : 'green'};"
                            >
                                ${raw(r.year)}
                            </a>
                        </div>
                `)}`,
    cards: html`${items.map(r => html`
                <div class="col-lg-3" style="margin-bottom: 10px;">
                    <div class="publication-card">
                        <a href="app/publications/${raw(r.document_path)}" target="_blank">
                            <img src="app/publications/${raw(r.image_path)}" alt="PDF" />
                            <div class="publication-content">
                                <h5 style="font-size: 16px; text-align: center; margin-bottom: 10px;">
                                    ${monthYear(r.date)}
                                </h5>
                            </div>
                        </a>
                    </div>
                </div>
            `)}`,
  };
}
