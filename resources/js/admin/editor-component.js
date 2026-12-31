import { convertSelection } from '../bijoy/paste';
import { request } from './http';

const marks = ['bold', 'italic', 'underline', 'bulletList', 'orderedList', 'blockquote', 'link'];

/**
 * Alpine wrapper. The editor itself stays outside Alpine's reactive state (a
 * proxy breaks ProseMirror), and TipTap is only downloaded on this screen.
 */
export default ({ upload, linkPrompt, failed }) => {
    let editor = null;

    return {
        active: {},
        error: '',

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
            });

            window.addEventListener('media-picked', ({ detail }) => {
                if (detail.target === 'editor') {
                    editor.chain().focus().setImage({ src: detail.media.url, alt: detail.media.alt }).run();
                }
            });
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

            const chain = editor.chain().focus();

            switch (command) {
                case 'bijoy':
                    convertSelection(editor);
                    break;
                case 'image':
                    this.$dispatch('pick-media', { target: 'editor' });
                    break;
                case 'link': {
                    const url = window.prompt(linkPrompt, editor.getAttributes('link').href ?? 'https://');

                    if (url === null) {
                        break;
                    }

                    if (url.trim() === '' || url.trim() === 'https://') {
                        chain.extendMarkRange('link').unsetLink().run();
                    } else {
                        chain.extendMarkRange('link').setLink({ href: url.trim() }).run();
                    }

                    break;
                }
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
