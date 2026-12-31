import { bijoyToUnicode, looksLikeBijoy, namesBijoyFont } from './convert';

/** Convert pasted Bijoy in fields marked data-bijoy. */
export function convertOnPaste(event) {
    const field = event.target;

    if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement) || !field.hasAttribute('data-bijoy')) {
        return;
    }

    const text = event.clipboardData?.getData('text/plain') ?? '';

    if (!namesBijoyFont(event.clipboardData?.getData('text/html')) && !looksLikeBijoy(text)) {
        return;
    }

    event.preventDefault();
    const converted = bijoyToUnicode(text);

    // insertText keeps the browser's undo history; setRangeText is the fallback.
    if (!document.execCommand('insertText', false, converted)) {
        field.setRangeText(converted, field.selectionStart, field.selectionEnd, 'end');
        field.dispatchEvent(new Event('input', { bubbles: true }));
    }
}

/** For the rich editor: convert the text of pasted HTML, keeping its markup. */
export function convertPastedHtml(html) {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const byFont = namesBijoyFont(html);

    if (!byFont && !looksLikeBijoy(doc.body.textContent)) {
        return html;
    }

    const walker = doc.createTreeWalker(doc.body, NodeFilter.SHOW_TEXT);

    for (let node = walker.nextNode(); node; node = walker.nextNode()) {
        if (!/[\u0980-\u09FF]/.test(node.data)) {
            node.data = bijoyToUnicode(node.data);
        }
    }

    return doc.body.innerHTML;
}

export const convertPastedText = (text) => (looksLikeBijoy(text) ? bijoyToUnicode(text) : text);

/** The manual button: convert whatever is selected in the editor. */
export function convertSelection(editor) {
    const { state, view } = editor;
    const { from, to } = state.selection;
    const parts = [];

    state.doc.nodesBetween(from, to, (node, position) => {
        if (node.isText) {
            const start = Math.max(from, position);
            const end = Math.min(to, position + node.nodeSize);
            parts.push({ start, end, text: node.text.slice(start - position, end - position), marks: node.marks });
        }
    });

    const transaction = state.tr;

    // Back to front, so earlier positions stay valid.
    for (const part of parts.reverse()) {
        const converted = bijoyToUnicode(part.text);

        if (converted !== part.text) {
            transaction.replaceWith(part.start, part.end, state.schema.text(converted, part.marks));
        }
    }

    view.dispatch(transaction);
}
