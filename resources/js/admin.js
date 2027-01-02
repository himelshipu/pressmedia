import Alpine from 'alpinejs';
import { convertOnPaste } from './bijoy/paste';
import editor from './admin/editor-component';
import galleryPhotos from './admin/gallery';
import { mediaField, mediaLibrary } from './admin/media';
import { newsForm, tagInput } from './admin/news-form';
import menuBuilder from './admin/menu-builder';
import photocard from './admin/photocard';
import sortable from './admin/sortable';

Alpine.data('editor', editor);
Alpine.data('galleryPhotos', galleryPhotos);
Alpine.data('mediaField', mediaField);
Alpine.data('mediaLibrary', mediaLibrary);
Alpine.data('menuBuilder', menuBuilder);
Alpine.data('newsForm', newsForm);
Alpine.data('photocard', photocard);
Alpine.data('sortable', sortable);
Alpine.data('tagInput', tagInput);

document.addEventListener('paste', convertOnPaste);

window.Alpine = Alpine;
Alpine.start();

// So a phone can add the admin to its home screen.
navigator.serviceWorker?.register('/admin-sw.js', { scope: '/admin' }).catch(() => {});
