import { request } from './http';

// The picture is drawn through SVG, which is XML: names such as "x-bind:class"
// are not allowed there and leave the whole card blank.
const dropTemplateAttributes = (node) => {
    for (const element of [node, ...(node.querySelectorAll?.('*') ?? [])]) {
        for (const { name } of [...(element.attributes ?? [])]) {
            if (name.includes(':') && !name.startsWith('xml')) {
                element.removeAttribute(name);
            }
        }
    }
};

/** The photo card designer: preview, then a 1080px PNG saved and downloaded. */
export default ({ url, name, headline, template, failed }) => ({
    headline,
    template,
    scale: 0.4,
    busy: false,
    saved: false,
    error: '',

    init() {
        new ResizeObserver(() => {
            this.scale = this.$refs.frame.clientWidth / 1080;
        }).observe(this.$refs.frame);
    },

    async make() {
        this.busy = true;
        this.saved = false;
        this.error = '';

        try {
            const { domToBlob } = await import('modern-screenshot');
            await document.fonts.ready;
            const blob = await domToBlob(this.$refs.card, { width: 1080, height: 1080, scale: 1, onCloneNode: dropTemplateAttributes });

            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = name;
            link.click();
            URL.revokeObjectURL(link.href);

            const body = new FormData();
            body.append('file', blob, name);
            body.append('template', this.template);
            await request(url, { method: 'POST', body });
            this.saved = true;
        } catch (error) {
            this.error = error.message || failed;
        } finally {
            this.busy = false;
        }
    },
});
