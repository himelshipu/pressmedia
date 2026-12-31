import Alpine from 'alpinejs';
import { convertOnPaste } from './bijoy/paste';
import editor from './admin/editor-component';
import { mediaField, mediaLibrary } from './admin/media';
import { newsForm, tagInput } from './admin/news-form';
import sortable from './admin/sortable';

Alpine.data('editor', editor);
Alpine.data('mediaField', mediaField);
Alpine.data('mediaLibrary', mediaLibrary);
Alpine.data('newsForm', newsForm);
Alpine.data('sortable', sortable);
Alpine.data('tagInput', tagInput);

document.addEventListener('paste', convertOnPaste);

window.Alpine = Alpine;
Alpine.start();
