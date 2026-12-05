// Pages whose content comes from the database or the request. Each entry
// fills the <!--slot:...--> markers in content/pages/<name>.html.
import type { PageRequest, Slots } from '@/lib/render';
import { home } from './home';
import { gallery, viewImages } from './gallery';
import { publications } from './publications';
import { circularList } from './circulars';
import { stateOfficers } from './officers';
import { result } from './result';
import { register } from './register';
import { regionInfo } from './region';

export const dynamicPages: Record<string, (req: PageRequest) => Promise<Slots>> = {
  index: home,
  gallery,
  view_images: viewImages,
  publications,
  notice: circularList('Notice'),
  boy_girl_program_circular: circularList('Boy girl program'),
  adult_training_circular: circularList('Adult training'),
  state_officers_information: stateOfficers,
  result,
  register,
  region_info: regionInfo,
};
