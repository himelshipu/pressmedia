import { request } from './http';

/** Reorder a list's direct children by dragging, or with move() buttons. */
export default (url) => ({
    dragged: null,

    item: {
        draggable: 'true',
        'x-on:dragstart'(event) {
            event.stopPropagation();
            this.dragged = this.$el;
            event.dataTransfer.effectAllowed = 'move';
        },
        'x-on:dragover'(event) {
            const target = this.$el;

            // Only siblings from this list can be a drop target.
            if (!this.dragged || this.dragged === target || this.dragged.parentNode !== target.parentNode) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            const box = target.getBoundingClientRect();
            const after = event.clientY > box.top + box.height / 2;
            target.parentNode.insertBefore(this.dragged, after ? target.nextSibling : target);
        },
        'x-on:dragend'(event) {
            event.stopPropagation();

            if (this.dragged) {
                this.save(this.dragged.parentNode);
                this.dragged = null;
            }
        },
        'x-on:drop.prevent'() {},
    },

    move(button, step) {
        const row = button.closest('[data-id]');
        const other = step < 0 ? row.previousElementSibling : row.nextElementSibling;

        if (other?.dataset.id) {
            row.parentNode.insertBefore(row, step < 0 ? other : other.nextSibling);
            button.focus();
            this.save(row.parentNode);
        }
    },

    async save(list) {
        const ids = [...list.children].map((row) => Number(row.dataset.id)).filter(Boolean);

        try {
            await request(url, { method: 'POST', body: { ids } });
        } catch {
            window.location.reload();
        }
    },
});
