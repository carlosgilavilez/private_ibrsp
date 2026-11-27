import './bootstrap';

import Alpine from 'alpinejs';
import formBuilder from './form-builder';
import { mountFilePreviews } from './file-preview';

window.Alpine = Alpine;
Alpine.data('formBuilder', formBuilder);

Alpine.start();
mountFilePreviews();
