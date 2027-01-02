import { request } from './http';

const KEY = 'quick-post';

/**
 * The quick post form. What is typed is kept on the device, so a phone call or
 * a closed tab loses nothing.
 */
export default ({ upload, posted, errors, failed, initial }) => ({
    story: initial,
    picture: null,
    uploading: false,
    saved: false,
    error: '',
    all: false,

    init() {
        if (posted) {
            localStorage.removeItem(KEY);
        } else if (!errors) {
            try {
                const kept = JSON.parse(localStorage.getItem(KEY));

                if (kept) {
                    this.story = { ...this.story, ...kept.story };
                    this.picture = kept.picture;
                    this.saved = true;
                }
            } catch {
                localStorage.removeItem(KEY);
            }
        }
    },

    keep() {
        localStorage.setItem(KEY, JSON.stringify({ story: this.story, picture: this.picture }));
        this.saved = true;
    },

    async choose(event) {
        const [file] = event.target.files;
        event.target.value = '';

        if (!file) {
            return;
        }

        this.error = '';
        this.uploading = true;
        const body = new FormData();
        body.append('file', file);

        try {
            this.picture = await request(upload, { method: 'POST', body });
            this.keep();
        } catch (error) {
            this.error = error.message || failed;
        }

        this.uploading = false;
    },
});
