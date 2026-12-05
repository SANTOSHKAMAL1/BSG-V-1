// state_officers_information.php?id=<officer>: shows one officer's profile.
import type { PageRequest, Slots } from '@/lib/render';

const OFFICERS = ['prabhakar', 'gangappa_gowda', 'prabhakar_bhat', 'manjula', 'nagesh', 'shamala', 'malleshwari_jujare'];

export async function stateOfficers(req: PageRequest): Promise<Slots> {
  const id = req.query.get('id') ?? '';
  return Object.fromEntries(OFFICERS.map(o => [`if:${o}`, o === id ? '1' : '']));
}
