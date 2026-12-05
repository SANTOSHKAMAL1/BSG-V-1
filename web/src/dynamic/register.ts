// register.php: the member registration form. The form itself and its
// dropdown lookups still post to the PHP portal under /app.
import { data } from '@/lib/data';
import { html, raw } from '@/lib/html';
import type { PageRequest, Slots } from '@/lib/render';

export async function register(req: PageRequest): Promise<Slots> {
  const auth = req.query.get('auth');
  const [districts, states] = await Promise.all([data().districtAssociations(), data().states()]);
  return {
    auth: auth === 'f' ? html`
                            <div style="color:red; text-align:center; font-weight:500;">
                                Oops! There was an error while adding the member. Please contact technical support.
                            </div>
                        ` : auth === 'd' ? html`
                            <div style="color:blue; text-align:center; font-weight:500;">
                                Duplicate mobile number. This number is already registered. Please use a different mobile number.
                            </div>
                        ` : '',
    districts: '',
    districtOptions: html`${districts.map(d => html`
                                                        <option value="${raw(d.district_association_master_id)}">${raw(d.district_association_name)}</option>
                                                    `)}`,
    states: html`${states.map(s => html`
                        								    <option value="${raw(s.state_master_id)}">${raw(s.state_name)}</option>
                        							`)}`,
  };
}
