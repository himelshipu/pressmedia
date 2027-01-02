/** Rows of the public menu: add, order and remove them. */
export default (saved) => ({
    items: saved.map((item, key) => ({ id: '', label: '', url: '', ...item, key })),
    next: saved.length,

    add(type) {
        this.items.push({ type, id: '', label: '', url: '', key: this.next++ });
    },

    move(index, step) {
        const other = index + step;

        if (other >= 0 && other < this.items.length) {
            this.items.splice(other, 0, ...this.items.splice(index, 1));
        }
    },
});
