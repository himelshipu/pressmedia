import Alpine from 'alpinejs';
import { convertOnPaste } from './bijoy/paste';
import editor from './admin/editor-component';
import enhanceFields from './admin/fields';
import galleryPhotos from './admin/gallery';
import homepageManager from './admin/homepage';
import { mediaField, mediaLibrary } from './admin/media';
import { newsForm, tagInput } from './admin/news-form';
import menuBuilder from './admin/menu-builder';
import photocard from './admin/photocard';
import quickPost from './admin/quick-post';
import sortable from './admin/sortable';

Alpine.data('editor', editor);
Alpine.data('galleryPhotos', galleryPhotos);
Alpine.data('homepageManager', homepageManager);
Alpine.data('mediaField', mediaField);
Alpine.data('mediaLibrary', mediaLibrary);
Alpine.data('menuBuilder', menuBuilder);
Alpine.data('newsForm', newsForm);
Alpine.data('photocard', photocard);
Alpine.data('quickPost', quickPost);
Alpine.data('sortable', sortable);
Alpine.data('tagInput', tagInput);

document.addEventListener('paste', convertOnPaste);

window.Alpine = Alpine;
Alpine.start();
enhanceFields();

// "/" jumps to the search box of a page that has one.
document.addEventListener('keydown', (event) => {
    const box = document.querySelector('[data-slash-focus]');

    if (box && event.key === '/' && ! event.ctrlKey && ! event.metaKey && ! event.target.closest?.('input, textarea, select, [contenteditable]')) {
        event.preventDefault();
        box.focus();
    }
});

// So a phone can add the admin to its home screen.
navigator.serviceWorker?.register('/admin-sw.js', { scope: '/admin' }).catch(() => {});
