import { request } from './http';
import { HEADLINE_LENGTH, seoScore } from './seo';

/** Shortcuts, the unsaved-changes warning and submitting of the news form. */
export const newsForm = () => ({
    dirty: false,
    sending: false,
    seo: seoScore({}),
    headline: 0,

    init() {
        this.score();
    },

    // 'none', 'short', 'good' or 'long'.
    get headlineFit() {
        if (this.headline === 0) {
            return 'none';
        }

        if (this.headline < HEADLINE_LENGTH.min) {
            return 'short';
        }

        return this.headline > HEADLINE_LENGTH.max ? 'long' : 'good';
    },

    // Read the form after it has redrawn: pickers and tags fill their hidden fields late.
    score() {
        this.$nextTick(() => {
            const fields = new FormData(this.$root);
            const value = (name) => String(fields.get(name) ?? '');

            this.headline = [...value('title').trim()].length;
            this.seo = seoScore({
                title: value('meta_title').trim() || value('title'),
                summary: value('meta_description') + value('excerpt'),
                hasImage: value('thumbnail_id') !== '',
                caption: value('thumbnail_caption'),
                tags: fields.getAll('tags[]').length,
            });
        });
    },

    // One-line fields are textareas, so a long headline wraps instead of scrolling.
    grow(field) {
        field.style.height = 'auto';
        field.style.height = `${field.scrollHeight}px`;
    },

    shortcut(event) {
        if (!(event.ctrlKey || event.metaKey)) {
            return;
        }

        const action = event.key === 'Enter' ? 'publish' : event.key.toLowerCase() === 's' ? 'save' : null;

        if (!action) {
            return;
        }

        event.preventDefault();
        this.$root.querySelector(`button[data-shortcut~="${action}"]`)?.click();
    },

    // Enter in a one-line field must not submit the story by accident.
    ignoreEnter(event) {
        const oneLine = event.target.tagName === 'INPUT' || 'single' in event.target.dataset;

        if (oneLine && !event.ctrlKey && !event.metaKey) {
            event.preventDefault();
        }
    },

    submitting(event) {
        // A preview opens beside the form, which stays as it is.
        if (event.submitter?.hasAttribute('data-preview')) {
            return;
        }

        if (this.sending) {
            event.preventDefault();

            return;
        }

        this.sending = true;
        this.dirty = false;
    },

    warn(event) {
        if (this.dirty) {
            event.preventDefault();
            event.returnValue = '';
        }
    },
});

export const tagInput = (tags, url) => ({
    tags,
    entry: '',
    options: [],

    add() {
        const name = this.entry.replace(/\s+/g, ' ').trim();

        if (name && !this.tags.includes(name)) {
            this.tags.push(name);
            this.$dispatch('input');
        }

        this.entry = '';
    },

    comma(event) {
        if (event.key === ',') {
            event.preventDefault();
            this.add();
        }
    },

    remove(index) {
        this.tags.splice(index, 1);
        this.$dispatch('input');
    },

    async suggest() {
        const term = this.entry.trim();
        this.options = term ? await request(`${url}?q=${encodeURIComponent(term)}`).catch(() => []) : [];
    },
});
