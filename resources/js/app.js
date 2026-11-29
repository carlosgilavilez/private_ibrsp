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

document.addEventListener('click', event => {
    const button = event.target.closest('[data-video-play]');
    if (!button || !/^[A-Za-z0-9_-]{11}$/.test(button.dataset.videoPlay)) return;
    const frame = document.createElement('iframe');
    frame.src = `https://www.youtube-nocookie.com/embed/${button.dataset.videoPlay}`;
    frame.title = button.getAttribute('aria-label') || 'Pregação no YouTube';
    frame.allow = 'encrypted-media; picture-in-picture; fullscreen';
    frame.allowFullscreen = true;
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    button.replaceWith(frame);
});

document.addEventListener('error', event => {
    if (event.target.matches?.('[data-video-thumbnail]')) event.target.hidden = true;
}, true);
document.addEventListener('change', event => {
    const input = event.target;
    if (!input.matches('[data-cover-input]') || !input.files?.[0]) return;
    const image = input.closest('form')?.querySelector('[data-cover-preview]');
    if (!image || !['image/jpeg','image/png','image/webp'].includes(input.files[0].type)) return;
    const url = URL.createObjectURL(input.files[0]);
    image.addEventListener('load', () => URL.revokeObjectURL(url), {once:true});
    image.src = url;
    image.hidden = false;
});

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
