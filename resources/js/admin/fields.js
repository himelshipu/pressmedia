/**
 * Dropdowns and date fields that look like the design. The real <select> or
 * <input> stays in the page, so forms, x-model and validation work as before;
 * only what is seen and clicked is ours.
 */

const chevron = '<svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
const calendarIcon = '<svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>';

const element = (tag, attributes = {}, ...children) => {
    const node = document.createElement(tag);

    for (const [name, value] of Object.entries(attributes)) {
        node.setAttribute(name, value);
    }

    node.append(...children);

    return node;
};

let open = null;

const close = (refocus = false) => {
    if (!open) {
        return;
    }

    open.pop.remove();
    open.button.setAttribute('aria-expanded', 'false');

    if (refocus) {
        open.button.focus();
    }

    open = null;
};

/** Below the button, or above it when there is no room. */
const place = (pop, button, width) => {
    const box = button.getBoundingClientRect();
    const wanted = Math.min(width ?? box.width, window.innerWidth - 16);
    pop.style.width = `${Math.max(wanted, Math.min(box.width, window.innerWidth - 16))}px`;
    pop.style.left = `${Math.max(8, Math.min(box.left, window.innerWidth - pop.offsetWidth - 8))}px`;

    const below = window.innerHeight - box.bottom - 12;
    const above = box.top - 12;

    if (below >= 260 || below >= above) {
        pop.style.top = `${box.bottom + 4}px`;
        pop.style.maxHeight = `${Math.max(160, below)}px`;
    } else {
        pop.style.maxHeight = `${above}px`;
        pop.style.top = `${box.top - 4 - pop.offsetHeight}px`;
    }
};

/** A button that stands where the field was; the field lies invisibly under it. */
const cover = (field, icon) => {
    const wrapper = element('span', { class: 'relative block' });
    // Layout classes of the field (widths, flex) move to the wrapper.
    for (const name of [...field.classList]) {
        if (/^(w-|max-w-|min-w-|flex-|shrink|grow|lg:w-|sm:w-|md:w-|hidden|max-)/.test(name.replace(/!$/, ''))) {
            wrapper.classList.add(name);
            field.classList.remove(name);
        }
    }

    const text = element('span', { class: 'min-w-0 flex-1 truncate' });
    const button = element('button', {
        type: 'button',
        class: `${field.className} field-button w-full`,
        'aria-haspopup': 'true',
        'aria-expanded': 'false',
    }, text);
    button.insertAdjacentHTML('beforeend', icon);
    button.disabled = field.disabled;

    const label = field.id ? document.querySelector(`label[for="${field.id}"]`) : null;
    const name = field.getAttribute('aria-label') ?? label?.textContent.trim() ?? '';
    const prefix = field.dataset.prefix;

    field.before(wrapper);
    wrapper.append(field, button);
    field.className = 'pointer-events-none absolute inset-x-0 bottom-0 h-px w-full opacity-0';
    field.tabIndex = -1;
    field.setAttribute('aria-hidden', 'true');
    label?.addEventListener('click', (event) => {
        event.preventDefault();
        button.focus();
    });

    const show = (value) => {
        text.textContent = prefix ? `${prefix}: ${value}` : value;
        button.setAttribute('aria-label', name ? `${name}: ${value}` : value);
    };

    return { button, show };
};

const changed = (field) => {
    field.dispatchEvent(new Event('input', { bubbles: true }));
    field.dispatchEvent(new Event('change', { bubbles: true }));
};

function select(field) {
    const { button, show } = cover(field, chevron);
    // An option may carry a face (data-avatar), shown here and in the list.
    const face = (option) => (option?.dataset.avatar
        ? element('img', { src: option.dataset.avatar, alt: '', width: 26, height: 26, class: 'size-[26px] shrink-0 rounded-full object-cover' })
        : '');
    let shown = '';
    // "or type a byline", beside the chosen value.
    const hint = field.dataset.hint ? element('span', { class: 'shrink-0 text-xs text-neutral-500' }, field.dataset.hint) : null;
    hint && button.lastElementChild.before(hint);

    const render = () => {
        show(field.selectedOptions[0]?.textContent.trim() ?? '');
        shown && shown.remove();
        shown = face(field.selectedOptions[0]);
        shown && button.prepend(shown);
        hint && (hint.hidden = !field.value);
        button.disabled = field.disabled;
    };

    const list = () => {
        close();

        const pop = element('div', { class: 'pop', role: 'listbox' });
        const options = [...field.options].map((option) => {
            const row = element('button', {
                type: 'button',
                role: 'option',
                class: 'pop-option',
                'aria-selected': String(option.selected),
            }, face(option), element('span', { class: 'flex-1' }, option.textContent.trim()), option.selected ? '✓' : '');
            row.disabled = option.disabled;
            row.addEventListener('click', () => {
                field.value = option.value;
                render();
                close(true);
                changed(field);
            });

            return row;
        });
        pop.append(...options);

        let typed = '';
        let timer;

        pop.addEventListener('keydown', (event) => {
            const at = options.indexOf(document.activeElement);
            const step = { ArrowDown: 1, ArrowUp: -1, Home: -options.length, End: options.length }[event.key];

            if (step) {
                event.preventDefault();
                options[Math.max(0, Math.min(options.length - 1, at + step))].focus();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                close(true);
            } else if (event.key === 'Tab') {
                close(true);
            } else if (event.key.length === 1) {
                typed += event.key.toLowerCase();
                clearTimeout(timer);
                timer = setTimeout(() => (typed = ''), 600);
                options.find((row) => row.textContent.trim().toLowerCase().startsWith(typed))?.focus();
            }
        });

        // Inside a dialog the list must live in it, or it is drawn behind.
        (field.closest('dialog') ?? document.body).append(pop);
        place(pop, button);
        button.setAttribute('aria-expanded', 'true');
        open = { pop, button };
        (options[field.selectedIndex] ?? options[0])?.focus();
    };

    button.addEventListener('click', () => (open?.button === button ? close() : list()));
    button.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            list();
        }
    });
    field.addEventListener('change', render);
    field.addEventListener('field:refresh', render);
    render();
}

const pad = (number) => String(number).padStart(2, '0');
const isoDate = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

function date(field) {
    const withTime = field.type === 'datetime-local';
    const { button, show } = cover(field, calendarIcon);
    const parsed = () => (field.value ? new Date(withTime ? field.value : `${field.value}T00:00`) : null);
    const format = (value) => value.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
        + (withTime ? `, ${value.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' })}` : '');
    const render = () => {
        const value = parsed();
        show(value ? format(value) : field.dataset.placeholder ?? 'Any date');
        button.disabled = field.disabled;
    };

    const calendar = () => {
        close();

        const pop = element('div', { class: 'pop p-3!', role: 'dialog' });
        let shown = parsed() ?? new Date();
        const time = element('input', { type: 'text', inputmode: 'numeric', class: 'form-control w-24!', placeholder: 'HH:MM', 'aria-label': 'Time (24 hour)' });
        time.value = `${pad(shown.getHours())}:${pad(shown.getMinutes())}`;

        const set = (day) => {
            if (day === null) {
                field.value = '';
            } else if (withTime) {
                const [, hours = '0', minutes = '0'] = /^(\d{1,2}):?(\d{2})?/.exec(time.value) ?? [];
                field.value = `${isoDate(day)}T${pad(Math.min(23, hours))}:${pad(Math.min(59, minutes))}`;
            } else {
                field.value = isoDate(day);
            }

            render();
            changed(field);
        };

        const draw = (focus) => {
            const chosen = field.value.slice(0, 10);
            const first = new Date(shown.getFullYear(), shown.getMonth(), 1);
            const heading = element('p', { class: 'font-semibold' }, first.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' }));
            const move = (months, label, text) => {
                const control = element('button', { type: 'button', class: 'btn btn-ghost btn-sm', 'aria-label': label }, text);
                control.addEventListener('click', (event) => {
                    event.stopPropagation();
                    shown = new Date(shown.getFullYear(), shown.getMonth() + months, 1);
                    draw(false);
                });

                return control;
            };
            const grid = element('div', { class: 'grid grid-cols-7 justify-items-center' });

            for (const name of ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa']) {
                grid.append(element('span', { class: 'py-1 text-xs font-semibold text-neutral-500' }, name));
            }

            for (let blank = 0; blank < first.getDay(); blank++) {
                grid.append(element('span'));
            }

            for (let number = 1; number <= new Date(shown.getFullYear(), shown.getMonth() + 1, 0).getDate(); number++) {
                const day = new Date(shown.getFullYear(), shown.getMonth(), number);
                const cell = element('button', { type: 'button', class: 'cal-day', 'aria-selected': String(isoDate(day) === chosen) }, String(number));
                cell.addEventListener('click', (event) => {
                    event.stopPropagation();
                    set(day);

                    if (withTime) {
                        shown = day;
                        draw(false);
                    } else {
                        close(true);
                    }
                });
                grid.append(cell);
            }

            const foot = element('div', { class: 'mt-2 flex items-center gap-2 border-t border-rule pt-2' });

            if (withTime) {
                foot.append(time);
            }

            const clear = element('button', { type: 'button', class: 'btn btn-ghost btn-sm ml-auto' }, 'Clear');
            clear.addEventListener('click', () => {
                set(null);
                close(true);
            });
            const done = element('button', { type: 'button', class: 'btn btn-primary btn-sm' }, withTime ? 'Done' : 'Today');
            done.addEventListener('click', () => {
                set(withTime ? parsed() ?? new Date() : new Date());
                close(true);
            });
            foot.append(clear, done);

            pop.replaceChildren(
                element('div', { class: 'mb-1 flex items-center justify-between gap-2' }, move(-1, 'Previous month', '‹'), heading, move(1, 'Next month', '›')),
                grid,
                foot,
            );

            if (focus) {
                (pop.querySelector('[aria-selected="true"]') ?? pop.querySelector('.cal-day'))?.focus();
            }
        };

        time.addEventListener('change', () => field.value && set(parsed()));
        pop.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                close(true);
            }
        });

        (field.closest('dialog') ?? document.body).append(pop);
        draw(false);
        place(pop, button, 280);
        button.setAttribute('aria-expanded', 'true');
        open = { pop, button };
        (pop.querySelector('[aria-selected="true"]') ?? pop.querySelector('.cal-day'))?.focus();
    };

    button.addEventListener('click', () => (open?.button === button ? close() : calendar()));
    field.addEventListener('change', render);
    field.addEventListener('field:refresh', render);
    render();
}

const enhance = (root) => {
    const fields = root.matches?.('select, input[type="date"], input[type="datetime-local"]')
        ? [root]
        : [...(root.querySelectorAll?.('select, input[type="date"], input[type="datetime-local"]') ?? [])];

    for (const field of fields) {
        if (field.dataset.enhanced !== undefined || field.multiple || field.dataset.native !== undefined) {
            continue;
        }

        field.dataset.enhanced = '';
        (field.tagName === 'SELECT' ? select : date)(field);
    }
};

/** Call once, after Alpine has drawn the page. */
export default function enhanceFields() {
    enhance(document.body);

    // Rows that Alpine adds later, such as menu entries.
    new MutationObserver((changes) => {
        for (const { addedNodes } of changes) {
            addedNodes.forEach((node) => node.nodeType === 1 && enhance(node));
        }
    }).observe(document.body, { childList: true, subtree: true });

    // x-model sets a value without any event; catch up after whatever the user does.
    let waiting = false;
    const refresh = () => {
        if (waiting) {
            return;
        }

        waiting = true;
        requestAnimationFrame(() => {
            waiting = false;
            document.querySelectorAll('[data-enhanced]').forEach((field) => field.dispatchEvent(new Event('field:refresh')));
        });
    };
    document.addEventListener('click', refresh);
    refresh();

    document.addEventListener('pointerdown', (event) => {
        if (open && !open.pop.contains(event.target) && !open.button.contains(event.target)) {
            close();
        }
    });
    window.addEventListener('resize', () => close());
    document.addEventListener('scroll', (event) => open && !open.pop.contains(event.target) && close(), true);
}
