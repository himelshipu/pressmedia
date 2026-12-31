import { request } from './http';

/** The hidden media id behind one picker field. */
export const mediaField = (name, media) => ({
    name,
    media,

    receive({ target, media: picked }) {
        if (target === this.name) {
            this.media = picked;
            this.$dispatch('input');
        }
    },
});

/** The shared library dialog. */
export const mediaLibrary = ({ url, tooLarge, failed }) => ({
    items: [],
    selected: null,
    target: null,
    search: '',
    page: 1,
    more: false,
    loaded: false,
    uploading: false,
    dragging: false,
    error: '',

    open(target) {
        this.target = target;
        this.selected = null;
        this.error = '';
        this.$root.showModal();
        this.load(true);
    },

    async load(reset = false) {
        this.page = reset ? 1 : this.page + 1;

        try {
            const data = await request(`${url}?${new URLSearchParams({ page: this.page, search: this.search })}`);
            this.items = reset ? data.items : [...this.items, ...data.items];
            this.more = data.more;
            this.loaded = true;
        } catch {
            this.error = failed;
        }
    },

    async upload(files) {
        this.error = '';
        this.uploading = true;

        for (const file of files) {
            const body = new FormData();
            body.append('file', file);

            try {
                const media = await request(url, { method: 'POST', body });
                this.items.unshift(media);
                this.selected = { ...media };
            } catch (error) {
                this.error = error.status === 413 ? tooLarge : error.message || failed;
            }
        }

        this.uploading = false;
    },

    async choose(media) {
        const original = this.items.find((item) => item.id === media.id);

        if (original && original.alt !== media.alt) {
            try {
                await request(`${url}/${media.id}`, { method: 'PATCH', body: { alt: media.alt } });
                original.alt = media.alt;
            } catch {
                this.error = failed;

                return;
            }
        }

        window.dispatchEvent(new CustomEvent('media-picked', { detail: { target: this.target, media: { ...media } } }));
        this.$root.close();
    },
});
