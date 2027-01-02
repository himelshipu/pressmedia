import { convertSelection } from '../bijoy/paste';
import { youtubeId } from './embeds';
import { request } from './http';

const marks = ['bold', 'italic', 'underline', 'bulletList', 'orderedList', 'blockquote', 'link'];

/**
 * Alpine wrapper. The editor itself stays outside Alpine's reactive state (a
 * proxy breaks ProseMirror), and TipTap is only downloaded on this screen.
 */
export default ({ upload, suggest, failed, badLink }) => {
    let editor = null;

    return {
        active: {},
        error: '',
        // The dialog for a link, a video or a related story.
        ask: { mode: null, value: '', problem: '', results: [] },
        slash: null,

        async init() {
            const { createEditor } = await import('./editor');

            editor = createEditor({
                element: this.$refs.surface,
                content: this.$refs.field.value,
                onChange: (html) => {
                    this.$refs.field.value = html;
                    this.$dispatch('input');
                },
                onSelection: (current) => {
                    this.active = Object.fromEntries([
                        ...marks.map((name) => [name, current.isActive(name)]),
                        ['h2', current.isActive('heading', { level: 2 })],
                        ['h3', current.isActive('heading', { level: 3 })],
                    ]);
                },
                uploadImage: (file) => this.uploadImage(file),
                onSlash: (at) => {
                    // Kept on screen even when the line is at the very bottom.
                    this.slash = { top: Math.max(8, Math.min(at.bottom + 6, window.innerHeight - 190)), left: Math.min(at.left, window.innerWidth - 230) };
                    this.$nextTick(() => this.$refs.slash.querySelector('button')?.focus());
                },
            });

            window.addEventListener('media-picked', ({ detail }) => {
                if (detail.target === 'editor') {
                    editor.chain().focus().setImage({ src: detail.media.url, alt: detail.media.alt }).run();
                }
            });
        },

        closeSlash() {
            this.slash = null;
            editor.commands.focus();
        },

        open(mode) {
            this.ask = {
                mode,
                value: mode === 'link' ? editor.getAttributes('link').href ?? 'https://' : '',
                problem: '',
                results: [],
            };
            this.$refs.dialog.showModal();

            if (mode === 'related') {
                this.find();
            }
        },

        async find() {
            const term = this.ask.value.trim();
            this.ask.results = await request(`${suggest}?q=${encodeURIComponent(term)}`).catch(() => []);
        },

        confirm() {
            const value = this.ask.value.trim();

            if (this.ask.mode === 'related') {
                return;
            }

            if (this.ask.mode === 'youtube') {
                const id = youtubeId(value);

                if (!id) {
                    this.ask.problem = badLink;

                    return;
                }

                this.insert({ type: 'youtube', attrs: { ref: id, href: `https://www.youtube.com/watch?v=${id}`, label: null } });
            } else if (value === '' || value === 'https://') {
                editor.chain().focus().extendMarkRange('link').unsetLink().run();
            } else {
                editor.chain().focus().extendMarkRange('link').setLink({ href: value }).run();
            }

            this.$refs.dialog.close();
        },

        pick(story) {
            this.insert({ type: 'relatedNews', attrs: { ref: String(story.id), href: story.url, label: story.title } });
            this.$refs.dialog.close();
        },

        // A block of its own, with an empty line after it to go on writing.
        insert(node) {
            editor.chain().focus().insertContent([node, { type: 'paragraph' }]).run();
        },

        async uploadImage(file) {
            this.error = '';
            const body = new FormData();
            body.append('file', file);

            try {
                return await request(upload, { method: 'POST', body });
            } catch (error) {
                this.error = error.message || failed;

                return null;
            }
        },

        run(command) {
            if (!editor) {
                return;
            }

            this.slash = null;
            const chain = editor.chain().focus();

            switch (command) {
                case 'bijoy':
                    convertSelection(editor);
                    break;
                case 'image':
                    this.$dispatch('pick-media', { target: 'editor' });
                    break;
                case 'link':
                case 'youtube':
                case 'related':
                    this.open(command);
                    break;
                case 'quote':
                    chain.toggleBlockquote().run();
                    break;
                case 'h2':
                case 'h3':
                    chain.toggleHeading({ level: Number(command[1]) }).run();
                    break;
                case 'undo':
                case 'redo':
                    chain[command]().run();
                    break;
                default:
                    chain[`toggle${command[0].toUpperCase()}${command.slice(1)}`]?.().run();
            }
        },
    };
};
