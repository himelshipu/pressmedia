import { Editor } from '@tiptap/core';
import Image from '@tiptap/extension-image';
import StarterKit from '@tiptap/starter-kit';
import { convertPastedHtml, convertPastedText } from '../bijoy/paste';

/**
 * A TipTap editor writing its HTML to `onChange`. Pictures dropped or pasted
 * into it go through `uploadImage`, which resolves to {url, alt}.
 */
export function createEditor({ element, content, onChange, onSelection, uploadImage }) {
    let editor;

    const insert = async (files, position) => {
        for (const file of files) {
            const media = await uploadImage(file);

            if (media) {
                const node = { type: 'image', attrs: { src: media.url, alt: media.alt } };
                editor.chain().focus().insertContentAt(position ?? editor.state.selection.to, node).run();
                position = undefined;
            }
        }
    };

    const pictures = (list) => [...(list ?? [])].filter((file) => file.type.startsWith('image/'));

    editor = new Editor({
        element,
        content,
        extensions: [
            StarterKit.configure({
                heading: { levels: [2, 3] },
                code: false,
                codeBlock: false,
                link: { openOnClick: false, defaultProtocol: 'https' },
            }),
            Image,
        ],
        editorProps: {
            attributes: { role: 'textbox', 'aria-multiline': 'true', 'aria-labelledby': 'body-label', lang: 'bn' },
            handleDrop(view, event) {
                const files = pictures(event.dataTransfer?.files);

                if (!files.length) {
                    return false;
                }

                event.preventDefault();
                insert(files, view.posAtCoords({ left: event.clientX, top: event.clientY })?.pos);

                return true;
            },
            handlePaste(view, event) {
                const files = pictures(event.clipboardData?.files);

                // Word puts a picture of the text on the clipboard too; keep the text then.
                if (!files.length || event.clipboardData.getData('text/plain')) {
                    return false;
                }

                event.preventDefault();
                insert(files);

                return true;
            },
            transformPastedHTML: convertPastedHtml,
            transformPastedText: convertPastedText,
        },
        onUpdate: () => onChange(editor.isEmpty ? '' : editor.getHTML()),
        onSelectionUpdate: () => onSelection(editor),
        onTransaction: () => onSelection(editor),
    });

    return editor;
}
