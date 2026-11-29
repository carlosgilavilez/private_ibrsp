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
if (portalTopbar) {
    let compact = false;
    let scrollFrame = null;
    const updateHeader = () => {
        compact = window.scrollY > (compact ? 24 : 72);
        portalTopbar.classList.toggle('is-compact', compact);
        scrollFrame = null;
    };
    window.addEventListener('scroll', () => {
        if (scrollFrame === null) scrollFrame = requestAnimationFrame(updateHeader);
    }, { passive: true });
    updateHeader();
}
if (portalTopbar && 'ResizeObserver' in window) {
    new ResizeObserver(() => {
        document.documentElement.style.setProperty('--portal-header-height', `${Math.ceil(portalTopbar.getBoundingClientRect().height)}px`);
    }).observe(portalTopbar);
}

const mobileMenu = document.querySelector('.mobile-menu');
if (mobileMenu) {
    const closeMenu = () => { mobileMenu.open = false; };
    document.addEventListener('click', event => {
        if (mobileMenu.open && !mobileMenu.contains(event.target)) closeMenu();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobileMenu.open && !event.defaultPrevented) {
            event.preventDefault();
            closeMenu();
            mobileMenu.querySelector('summary').focus();
        }
    });
    mobileMenu.addEventListener('focusout', event => {
        if (event.relatedTarget && !mobileMenu.contains(event.relatedTarget)) closeMenu();
    });
    window.matchMedia('(min-width: 701px)').addEventListener('change', event => {
        if (event.matches) closeMenu();
    });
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
