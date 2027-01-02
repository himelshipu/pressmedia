import { request } from './http';

/**
 * The homepage manager. The order of the rows in the document is the order of
 * the sections; switches and pins are held here until "Save".
 */
export default ({ sections, suggest, words }) => ({
    sections,
    open: null,
    dirty: false,
    grabbed: null,
    dragged: null,
    preview: [],
    pin: { section: null, position: 1, term: '', hours: 0, results: [] },

    init() {
        this.$nextTick(() => this.draw());
    },

    find(id) {
        return this.sections.find((section) => section.id === id);
    },

    changed() {
        this.dirty = true;
        this.$nextTick(() => this.draw());
    },

    toggle(id) {
        this.open = this.open === id ? null : id;
        this.$nextTick(() => this.draw());
    },

    // Places of one section, pinned or automatic.
    slots(section) {
        const last = Math.max(section.items, ...section.pins.map((pin) => pin.position));

        return Array.from({ length: last }, (_, index) => ({
            position: index + 1,
            pin: section.pins.find((pin) => pin.position === index + 1) ?? null,
        }));
    },

    pinNote(pin) {
        if (!pin.expires_at) {
            return words.noEnd;
        }

        const end = new Date(pin.expires_at);
        const today = end.toDateString() === new Date().toDateString();
        const time = end.toLocaleString('en-GB', {
            ...(today ? {} : { day: 'numeric', month: 'short' }),
            hour: 'numeric',
            minute: '2-digit',
            hour12: true,
        });

        return words.ends.replace(':time', time.replace(/\b(am|pm)\b/, (half) => half.toUpperCase()));
    },

    unpin(section, position) {
        section.pins = section.pins.filter((pin) => pin.position !== position);
        this.changed();
    },

    async askPin(section, position) {
        this.pin = { section: section.id, position, term: '', hours: 0, results: [] };
        this.$refs.dialog.showModal();
        await this.search();
    },

    async search() {
        this.pin.results = await request(`${suggest}?q=${encodeURIComponent(this.pin.term.trim())}`).catch(() => []);
    },

    choose(story) {
        // A story is pinned in one place at a time.
        this.sections.forEach((section) => {
            section.pins = section.pins.filter((pin) => pin.news_id !== story.id);
        });

        const section = this.find(this.pin.section);
        section.pins = section.pins.filter((pin) => pin.position !== this.pin.position);
        section.pins.push({
            position: this.pin.position,
            news_id: story.id,
            title: story.title,
            thumb: story.thumb,
            expires_at: this.pin.hours ? new Date(Date.now() + this.pin.hours * 3600000).toISOString() : null,
        });
        this.$refs.dialog.close();
        this.changed();
    },

    rows() {
        return [...this.$refs.list.children].filter((row) => row.dataset.id);
    },

    move(row, step) {
        const rows = this.rows();
        const other = rows[rows.indexOf(row) + step];

        if (other) {
            this.$refs.list.insertBefore(row, step < 0 ? other : other.nextSibling);
            this.changed();
        }
    },

    dragStart(event) {
        this.dragged = event.currentTarget;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', this.dragged.dataset.id);
    },

    dragOver(event) {
        const target = event.currentTarget;

        if (!this.dragged || this.dragged === target) {
            return;
        }

        event.preventDefault();
        const box = target.getBoundingClientRect();
        const before = event.clientY < box.top + box.height / 2;
        this.$refs.list.insertBefore(this.dragged, before ? target : target.nextSibling);
    },

    dragEnd() {
        this.dragged = null;
        this.grabbed = null;
        this.changed();
    },

    // The schematic follows the page: the lead takes "latest" and "most read"
    // beside it, and neighbouring narrow category blocks share a row.
    draw() {
        const shown = this.rows().map((row) => this.find(Number(row.dataset.id))).filter((section) => section.active);
        const groups = [];

        for (const section of shown) {
            const last = groups.at(-1);
            const rail = ['latest', 'most_read'].includes(section.type);
            const column = section.type === 'category' && section.style === 'list';

            if (last && ((rail && last.kind === 'lead') || (column && last.kind === 'columns'))) {
                last.parts.push(section.id);
                continue;
            }

            let kind = section.type;

            if (column) {
                kind = 'columns';
            } else if (['category', 'event'].includes(section.type)) {
                kind = section.style || 'big-left';
            }

            groups.push({ key: section.id, kind, parts: [section.id] });
        }

        this.preview = groups;
    },

    warn(event) {
        if (this.dirty) {
            event.preventDefault();
            event.returnValue = '';
        }
    },
});
