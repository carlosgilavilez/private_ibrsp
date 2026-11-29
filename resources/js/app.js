import './bootstrap';

import Alpine from 'alpinejs';
import formBuilder from './form-builder';
import { mountFilePreviews } from './file-preview';
import { mountPortalForms } from './portal-forms';

window.Alpine = Alpine;
Alpine.data('formBuilder', formBuilder);

Alpine.start();
mountFilePreviews();
mountPortalForms();

const portalTopbar = document.querySelector('.portal-topbar');
if (portalTopbar && 'ResizeObserver' in window) {
    new ResizeObserver(() => {
        document.documentElement.style.setProperty('--portal-header-height', `${Math.ceil(portalTopbar.getBoundingClientRect().height)}px`);
    }).observe(portalTopbar);
}

const entryCurtain = document.querySelector('[data-entry-curtain]');
if (entryCurtain) {
    const retireCurtain = () => entryCurtain.remove();
    entryCurtain.addEventListener('animationend', event => {
        if (event.target === entryCurtain) retireCurtain();
    });
    window.addEventListener('pagehide', retireCurtain, { once: true });
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) retireCurtain();
}

document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-member-view-switch]')) {
        form.elements.return_to.value = location.pathname + location.search + location.hash;
    }
});
