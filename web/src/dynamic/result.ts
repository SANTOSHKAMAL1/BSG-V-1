// result.php?unique_id=...: Rajyapuraskar result lookup.
import { data } from '@/lib/data';
import { html } from '@/lib/html';
import type { PageRequest, Slots } from '@/lib/render';

export async function result(req: PageRequest): Promise<Slots> {
  const id = req.query.get('unique_id') ?? '';
  const rows = id !== '' ? await data().resultByUniqueId(id) : [];
  const r = rows[0];
  if (!r) return { result: '' };
  return {
    result: html`<div class="col-lg-6">
                                            ${r.remarks == 'QUALIFIED' ? html`
                                                <p class="btn btn_theme btn_md" style="width: 100%;padding: 11px;background:green;color:#fff;padding: 11px 0;font-size: 15px;">
                                                Congratulations! You have qualified for the Rajyapuraskar Award.

                                                </p>
                                            ` : html`
                                                <p class="btn btn_theme btn_md" style="width: 100%;padding: 11px;background:red;color:#fff;">
                                                    Not Qualified. Please try again next time.
                                                </p>
                                            `}
                                        </div>
                                        <div class="col-lg-12">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th colspan="3" style="text-align: center;background: #414575;color: #fff;">STUDENT ID : ${r.unique_id}</th>
                                                </tr>
                                                <tr>
                                                    <td>DISTRICT : ${r.district}</td>
                                                    <td>BSG UID : ${r.bsg_uid}</td>
                                                    <td>APPLICANT NAME : ${r.applicant_name}</td>
                                                </tr>
                                                <tr>
                                                    <td>FATHER NAME : ${r.father_name}</td>
                                                    <td>MOTHER NAME : ${r.mother_name}</td>
                                                    <td>SECTION : ${r.section}</td>
                                                </tr>
                                                <tr>
                                                    <td>COLLEGE NAME : ${r.college_name}</td>
                                                    <td>DOB : ${r.dob}</td>
                                                    <td>REMARKS : ${r.remarks}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    `,
  };
}
