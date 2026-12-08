import { registerLandingEffects } from './landing-effects';
import { registerLowonganGrid } from './lowongan-grid';
import { initWelcomeTurboForms } from './welcome-turbo';

export function registerPublicWelcome(Alpine) {
    registerLandingEffects(Alpine);
    registerLowonganGrid(Alpine);
    initWelcomeTurboForms();
}
