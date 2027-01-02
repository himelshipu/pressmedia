import { Node } from '@tiptap/core';

/** The video id in any of the usual YouTube addresses, or null. */
export const youtubeId = (address) => {
    const found = String(address).trim().match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:[^#]*&)?v=|shorts\/|embed\/|live\/))([\w-]{11})(?![\w-])/);

    return found ? found[1] : null;
};

/**
 * A block that stands for something else: one <figure> carrying the id, with a
 * plain link inside so that the stored text still makes sense on its own.
 */
const placeholder = (name, attribute) => Node.create({
    name,
    group: 'block',
    atom: true,
    draggable: true,

    addAttributes: () => ({
        ref: { default: null },
        href: { default: null },
        label: { default: null },
    }),

    parseHTML: () => [{
        tag: `figure[${attribute}]`,
        getAttrs: (figure) => ({
            ref: figure.getAttribute(attribute),
            href: figure.querySelector('a')?.getAttribute('href') ?? null,
            label: figure.textContent.trim() || null,
        }),
    }],

    renderHTML: ({ node }) => ['figure', { [attribute]: node.attrs.ref }, ['a', { href: node.attrs.href }, node.attrs.label ?? node.attrs.href]],
});

export const YouTube = placeholder('youtube', 'data-youtube');
export const RelatedNews = placeholder('relatedNews', 'data-related');
