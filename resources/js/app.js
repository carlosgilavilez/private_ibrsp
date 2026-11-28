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

document.addEventListener('submit', event => {
    const form = event.target;
    if (form.matches('[data-member-view-switch]')) {
        form.elements.return_to.value = location.pathname + location.search + location.hash;
    }
});
