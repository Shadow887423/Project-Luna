import { initMoonlitSky, initLandingTransition } from './moon-animation';
import { initConfessionReveal } from './confession';
import { initResponseForm } from './response';

document.documentElement.classList.add('js-enabled');

document.addEventListener('DOMContentLoaded', () => {
    initMoonlitSky();
    initLandingTransition();
    initConfessionReveal();
    initResponseForm();
    MUSIC.init();
});
