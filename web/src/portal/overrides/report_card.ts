// create_member_report_card_pdf.php, hand-ported from TCPDF to pdf-lib.
// Same layout: A4 in millimetres, the BSG header on every page, member details
// table, one table per exam with the group number spanning its rows, and the
// footer with the page number. The PDF is saved in progress_card/ and the user
// is sent to view_pdf.php, as before.
import { PDFDocument, StandardFonts, rgb, type PDFFont, type PDFImage, type PDFPage } from 'pdf-lib';
import { readFile } from 'node:fs/promises';
import { join } from 'node:path';
import * as P from '../runtime/php';
import * as lib from '../lib';
import { include } from '../runtime/bridge';
import { saveFile } from '../runtime/files';
import type { Ctx } from '../runtime/ctx';

const MM = 72 / 25.4;
const PAGE_W = 210, PAGE_H = 297;
const L_MARGIN = 10, R_MARGIN = 10, T_MARGIN = 20, BREAK_MARGIN = 2;
const PAD = 1.000125; // TCPDF's default cell padding
type RGB = [number, number, number];

/** The few TCPDF calls the report card uses, with TCPDF's cursor behaviour. */
class Pdf {
  page!: PDFPage;
  x = L_MARGIN; y = T_MARGIN;
  font!: PDFFont; size = 8;
  fill: RGB = [255, 255, 255]; text: RGB = [0, 0, 0];
  fonts: Record<string, PDFFont> = {};
  images: Record<string, PDFImage | null> = {};
  pages: PDFPage[] = [];
  onHeader: () => void = () => {};

  constructor(public doc: PDFDocument) {}

  async init(assetDir: string) {
    for (const [k, f] of Object.entries({ '': StandardFonts.Helvetica, B: StandardFonts.HelveticaBold, I: StandardFonts.HelveticaOblique })) {
      this.fonts[k] = await this.doc.embedFont(f);
    }
    for (const name of ['bsg_logo_print.png', 'profile_print.png', 'bsg_watermark_logo.png']) {
      try { this.images[name] = await this.doc.embedPng(await readFile(join(/*turbopackIgnore: true*/ assetDir, name))); }
      catch { this.images[name] = null; } // TCPDF needed every image; a missing one is skipped here
    }
    this.font = this.fonts[''];
  }

  setFont(style: '' | 'B' | 'I', size: number) { this.font = this.fonts[style]; this.size = size; }

  addPage() {
    this.page = this.doc.addPage([PAGE_W * MM, PAGE_H * MM]);
    this.pages.push(this.page);
    const saved = { font: this.font, size: this.size, fill: this.fill, text: this.text };
    this.x = L_MARGIN; this.y = 10;
    this.onHeader();
    Object.assign(this, saved);
    this.x = L_MARGIN; this.y = T_MARGIN;
  }

  /** Helvetica can only draw Latin-1; anything else would make pdf-lib throw. */
  clean(s: unknown) { return P.str(s).replace(/[\r\n]+/g, ' ').replace(/[^\x20-\x7e\xa0-\xff]/g, '?'); }

  private box(x: number, y: number, w: number, h: number, border: boolean, fill: boolean) {
    this.page.drawRectangle({
      x: x * MM, y: (PAGE_H - y - h) * MM, width: w * MM, height: h * MM,
      color: fill ? rgb(this.fill[0] / 255, this.fill[1] / 255, this.fill[2] / 255) : undefined,
      borderColor: border ? rgb(0, 0, 0) : undefined, borderWidth: border ? 0.2 * MM : 0,
    });
  }

  private label(x: number, y: number, w: number, h: number, text: string, align: 'L' | 'C' | 'R') {
    if (!text) return;
    const size = this.size;
    let s = text;
    const room = w - 2 * PAD;
    while (s.length > 1 && this.font.widthOfTextAtSize(s, size) / MM > room) s = s.slice(0, -1); // TCPDF overflowed; we clip
    const tw = this.font.widthOfTextAtSize(s, size) / MM;
    const tx = align === 'C' ? x + (w - tw) / 2 : align === 'R' ? x + w - PAD - tw : x + PAD;
    const baseline = y + h / 2 + (size / MM) * 0.35;
    this.page.drawText(s, { x: tx * MM, y: (PAGE_H - baseline) * MM, size, font: this.font,
      color: rgb(this.text[0] / 255, this.text[1] / 255, this.text[2] / 255) });
  }

  cell(w: number, h: number, txt: unknown, border = 0, ln = 0, align: 'L' | 'C' | 'R' = 'L', fill = false) {
    if (this.y + h > PAGE_H - BREAK_MARGIN) { const x = this.x; this.addPage(); this.x = x; }
    if (w === 0) w = PAGE_W - R_MARGIN - this.x;
    this.box(this.x, this.y, w, h, border === 1, fill);
    this.label(this.x, this.y, w, h, this.clean(txt), align);
    if (ln === 1) { this.x = L_MARGIN; this.y += h; } else this.x += w;
  }

  /** One-line MultiCell (the report card only puts a group number in it). */
  multiCell(w: number, h: number, txt: unknown, border = 0, align: 'L' | 'C' | 'R' = 'L', fill = false) {
    this.cell(w, h, txt, border, 1, align, fill);
  }

  ln(h?: number) { this.x = L_MARGIN; this.y += h ?? this.size / MM * 1.25; }

  image(name: string, x: number, y: number, w: number, h?: number, opacity = 1) {
    const img = this.images[name];
    if (!img) return;
    const height = h ?? (w * img.height) / img.width;
    this.page.drawImage(img, { x: x * MM, y: (PAGE_H - y - height) * MM, width: w * MM, height: height * MM, opacity });
  }

  line(x1: number, y1: number, x2: number, y2: number) {
    this.page.drawLine({ start: { x: x1 * MM, y: (PAGE_H - y1) * MM }, end: { x: x2 * MM, y: (PAGE_H - y2) * MM }, thickness: 0.2 * MM });
  }
}

export default async function run(c: Ctx): Promise<void> {
  await include(c, 'scouts_guides_config_file/scouts_guides_constant.php');
  await include(c, 'scouts_guides_config_file/scouts_guides_user_auth.php');

  const member_details_id = c.REQUEST.member_details_id;
  const fetchMember: any[] = await lib.fetchMemberDetailsBYID(member_details_id);
  const m = (k: string) => P.str(P.get(P.get(fetchMember, 0), k));
  const member_type = m('member_type');

  const pdf = new Pdf(await PDFDocument.create());
  pdf.doc.setCreator('TCPDF'); pdf.doc.setAuthor('Lazr Tech');
  await pdf.init(join(/*turbopackIgnore: true*/ process.cwd(), 'public', 'app', 'assets', 'images'));

  pdf.onHeader = () => {
    pdf.setFont('B', 12);
    pdf.y = 10;
    pdf.image('bsg_logo_print.png', 10, 6, 25);
    pdf.image('profile_print.png', 180, 6, 20);
    pdf.x = 50;
    pdf.text = [0, 0, 0];
    pdf.cell(110, 6, 'PROGRESS CARD', 0, 1, 'C');
    pdf.setFont('B', 14);
    pdf.cell(190, 8, 'THE BHARAT SCOUTS AND GUIDES', 0, 1, 'C');
    pdf.setFont('', 8);
    pdf.cell(190, 5, 'Lakshmi Mazumdar Bhawan, 16, Mahatma Gandhi Marg, Indraprastha Estate, New Delhi - 110002', 0, 1, 'C');
    pdf.cell(190, 5, 'GSTIN: 23AAA000000AA02 | Email: info@bsgindia.org | Phone: 011 23378667', 0, 1, 'C');
    pdf.ln(5);
    pdf.line(10, pdf.y, 200, pdf.y);
  };

  pdf.addPage();
  pdf.y = 40;
  pdf.setFont('B', 8);
  pdf.fill = [30, 58, 138]; pdf.text = [255, 255, 255];
  pdf.cell(190, 8, P.strtoupper(member_type) + ' PROGRESS CARD', 1, 1, 'C', true);
  pdf.setFont('', 8);
  pdf.fill = [240, 248, 255]; pdf.text = [0, 0, 0];
  pdf.ln(5);

  const subjects: any[] = await lib.fetchSubjectOfMemberType(member_type);
  const row = (cells: [number, string][]) => { for (const [w, t] of cells) pdf.cell(w, 8, t, 1, 0, 'L', true); pdf.ln(); };
  const unit = m('unit_name') + m('unit_address');

  if (member_type === 'cub' || member_type === 'bulbul') {
    const cub = member_type === 'cub';
    row([[40, 'Name:  ' + m('member_name')], [50, `Name of the ${cub ? 'Cub' : 'Bulbul'}:  ` + m('member_name')],
      [50, "Father's Name:  " + m('father_name')], [50, "Mother's Name:  " + m('mother_name')]]);
    row([[190, 'Address:  ' + m('address_communication')]]);
    row([[40, 'Contact No:  ' + m('mobile_number')], [50, 'Email ID:  ' + m('email_id')],
      [50, 'Aadhar No:  ' + m('aadhar_no')], [50, 'BSG UID NO:  ' + m('uid_no')]]);
    row([[40, 'Date of Birth:  ' + m('dob')], [50, `Date of Joining the ${cub ? 'Pack' : 'Flock'}:  ` + m('doj')],
      [100, 'Name and Address of the Unit:  ' + unit]]);
    for (const [w, t] of [[40, 'Pin:  ' + m('unit_pin')], [50, `Signature of ${cub ? 'Cub' : 'Bulbul'}:  ` + m('signature_member')],
      [100, cub ? 'Signature of C.M:  ' + m('signature_cm') : 'Signature of F.L:  ' + m('signature_fl')]] as [number, string][]) {
      pdf.cell(w, 8, t, 1, 0, 'L', true);
    }
  } else if (member_type === 'scout/guide') {
    row([[40, 'Name:  ' + m('member_name')], [50, "Father's Name:  " + m('father_name')],
      [50, "Mother's Name:  " + m('mother_name')], [50, 'Date of Birth:  ' + m('dob')]]);
    row([[190, 'Home Address:  ' + m('address_communication')]]);
    row([[40, 'Contact No:  ' + m('mobile_number')], [50, 'Email ID:  ' + m('email_id')],
      [50, 'Aadhar No:  ' + m('aadhar_no')], [50, 'UID NO:  ' + m('uid_no')]]);
    row([[90, 'Name of the Troop / Company:  ' + m('troop_or_company')], [50, 'Date of Joining the Unit:  ' + m('doj')],
      [50, 'Date of Investiture:  ' + m('date_of_investiture')]]);
    row([[190, 'Unit Address:  ' + m('unit_address')]]);
    for (const [w, t] of [[40, 'Pin:  ' + m('unit_pin')], [50, 'Date of Leaving the Unit:  ' + m('date_of_leaving')],
      [100, 'Signature of Scout/Guide:  ' + m('signature_member')]] as [number, string][]) {
      pdf.cell(w, 8, t, 1, 0, 'L', true);
    }
  } else {
    row([[70, 'Name:  ' + m('member_name')], [60, "Father's Name:  " + m('father_name')], [60, "Mother's Name:  " + m('mother_name')]]);
    row([[190, 'Address:  ' + m('address_communication')]]);
    row([[70, 'Contact No:  ' + m('mobile_number')], [60, 'Email ID:  ' + m('email_id')], [60, 'Aadhar No:  ' + m('aadhar_no')]]);
    row([[50, 'Date of Birth:  ' + m('dob')], [50, 'Date of Joining:  ' + m('doj')],
      [40, 'Date of Investiture:  ' + m('date_of_investiture')], [50, 'Date of Leaving the Unit:  ' + m('date_of_leaving')]]);
    row([[190, 'Unit Address:  ' + m('unit_address')]]);
    for (const [w, t] of [[90, 'Name of the Crew/Team:  ' + m('crew_or_team')], [50, 'Pin:  ' + m('unit_pin')],
      [50, 'Signature of Scout/Guide:  ' + m('signature_member')]] as [number, string][]) {
      pdf.cell(w, 8, t, 1, 0, 'L', true);
    }
  }
  pdf.ln(13);

  for (const subject of subjects) {
    const exam_name = P.str(subject.exam_name);
    pdf.setFont('B', 8);
    pdf.fill = [30, 58, 138]; pdf.text = [255, 255, 255];
    pdf.cell(190, 8, exam_name, 1, 1, 'C', true);
    pdf.ln(5);
    if (pdf.y > 270) { pdf.addPage(); pdf.y = 40; }

    pdf.setFont('', 8);
    pdf.fill = [240, 248, 255]; pdf.text = [0, 0, 0];
    pdf.cell(20, 8, 'SL No', 1, 0, 'L', true);
    pdf.cell(100, 8, 'Subject', 1, 0, 'L', true);
    pdf.cell(35, 8, 'Date of Passing', 1, 0, 'L', true);
    pdf.cell(35, 8, 'Signature of Examiner', 1, 1, 'L', true);

    const rows: any[] = await lib.fetchSubjectOfMemberExamType(member_type, exam_name);
    const span = new Map<string, number>();
    for (const r of rows) span.set(P.str(r.group_no), (span.get(P.str(r.group_no)) ?? 0) + 1);
    const printed = new Set<string>();

    for (const r of rows) {
      pdf.setFont('', 8);
      pdf.fill = [255, 255, 255]; pdf.text = [0, 0, 0];
      const result: any[] = await lib.fetchResultOfMember(member_details_id, r.subject_id, exam_name);
      const src = result.length > 0 ? result[0] : r;
      const group_no = P.str(src.group_no);
      const row_height = printed.has(group_no) ? 8 : 8 * (span.get(group_no) ?? 1);
      if (pdf.y + row_height + 10 > 285) { pdf.addPage(); pdf.y = 40; }
      const startX = pdf.x, startY = pdf.y;
      if (!printed.has(group_no)) {
        pdf.multiCell(20, row_height, group_no, 1, 'C', true);
        printed.add(group_no);
        pdf.x = startX + 20; pdf.y = startY;
      } else {
        pdf.x = startX + 20;
      }
      pdf.cell(100, 8, P.str(src.subject_title) + '\n' + P.str(src.subject_name), 1, 0, 'L', true);
      pdf.cell(35, 8, src.date_of_passing, 1, 0, 'L', true);
      pdf.cell(35, 8, src.examiner_signature, 1, 1, 'L', true);
    }
    pdf.ln(5);
  }

  // The last fill colour set above is white, as in the PHP.
  if (member_type === 'cub' || member_type === 'bulbul') {
    pdf.cell(190, 8, 'Going Up Ceremony:_____________________', 0, 1, 'L', true);
    pdf.ln(3);
    pdf.cell(190, 8, 'Date of Leaving Pack:__________________', 0, 1, 'L', true);
  } else {
    pdf.cell(190, 8, 'Note:  Refer to APRO Part II/III for detailed syllabus to complete the advancement Badge Test.', 0, 1, 'L', true);
    pdf.ln(3);
    pdf.cell(190, 8, 'II. This card must be produced during all advancement badge tests.', 0, 1, 'L', true);
  }

  // Footer on every page: watermark, then "Page n/N".
  const total = pdf.pages.length;
  pdf.pages.forEach((page, i) => {
    pdf.page = page;
    pdf.image('bsg_watermark_logo.png', 60, 100, 100, 100, 0.2);
    pdf.setFont('I', 8);
    pdf.text = [0, 0, 0];
    pdf.x = L_MARGIN; pdf.y = PAGE_H - 15;
    pdf.cell(0, 10, `This is a Computer Generated Document | Page ${i + 1}/${total}`, 0, 0, 'C');
  });

  const filename = P.date('YmdHis') + '.pdf';
  const dest = c.path('progress_card/' + filename);
  if (!dest) throw new Error('progress_card folder is outside UPLOAD_ROOT');
  await saveFile(dest, await pdf.doc.save());
  c.header(`Location:view_pdf.php?file=${filename}`);
  c.exit();
}
