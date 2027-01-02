import Alpine from 'alpinejs';

window.Alpine = Alpine;

const store = (key, value) => {
    try {
        localStorage.setItem(key, value);
    } catch {
        // Private browsing: the choice lasts for this page only.
    }
};

/** Dark mode and article text size, remembered on the reader's device. */
Alpine.store('reader', {
    dark: document.documentElement.classList.contains('dark'),
    scale: Number(document.documentElement.style.getPropertyValue('--reading-scale')) || 1,

    toggleTheme() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        store('theme', this.dark ? 'dark' : 'light');
    },

    resize(step) {
        this.scale = Math.min(1.4, Math.max(0.9, Math.round((this.scale + step * 0.1) * 10) / 10));
        document.documentElement.style.setProperty('--reading-scale', this.scale);
        store('reading-scale', this.scale);
    },
});

/** Share a page: the phone's own sheet where there is one, else copy the link. */
Alpine.data('share', (url, title) => ({
    copied: false,
    native: typeof navigator.share === 'function',

    async send() {
        if (this.native) {
            try {
                await navigator.share({ url, title });
            } catch {
                // Closed by the reader.
            }

            return;
        }

        await this.copy();
    },

    async copy() {
        try {
            await navigator.clipboard.writeText(url);
        } catch {
            // Plain http has no clipboard API.
            const field = Object.assign(document.createElement('textarea'), { value: url });
            document.body.append(field);
            field.select();
            document.execCommand('copy');
            field.remove();
        }

        this.copied = true;
        setTimeout(() => (this.copied = false), 2000);
    },
}));

/**
 * Breaking news alerts. The browser asks for permission only after a click,
 * and the button stays hidden where push cannot work.
 */
Alpine.data('pushAlerts', (publicKey, address) => ({
    supported: false,
    on: false,
    busy: false,
    blocked: false,

    async init() {
        this.supported = window.isSecureContext && 'serviceWorker' in navigator && 'PushManager' in window;

        if (!this.supported) {
            return;
        }

        const registration = await navigator.serviceWorker.getRegistration('/');
        this.on = Boolean(await registration?.pushManager.getSubscription());
    },

    async toggle() {
        this.busy = true;
        this.blocked = false;

        try {
            await navigator.serviceWorker.register('/push-sw.js', { scope: '/' });
            const registration = await navigator.serviceWorker.ready;
            const current = await registration.pushManager.getSubscription();

            if (current) {
                await this.send('DELETE', { endpoint: current.endpoint });
                await current.unsubscribe();
                this.on = false;

                return;
            }

            if ((await Notification.requestPermission()) !== 'granted') {
                this.blocked = true;

                return;
            }

            const subscription = await registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: publicKey });
            await this.send('POST', subscription.toJSON());
            this.on = true;
        } catch {
            this.blocked = true;
        } finally {
            this.busy = false;
        }
    },

    async send(method, body) {
        const response = await fetch(address, {
            method,
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify(body),
        });

        if (!response.ok) {
            throw new Error(`push ${response.status}`);
        }
    },
}));

Alpine.start();

// A live story asks for its updates every minute, while somebody is looking.
const live = document.querySelector('[data-live]');

if (live) {
    setInterval(async () => {
        if (document.hidden) {
            return;
        }

        const response = await fetch(live.dataset.live).catch(() => null);

        if (response?.ok) {
            // Our own server's escaped HTML.
            live.innerHTML = await response.text();
        }
    }, 60_000);
}

// AdSense is fetched only when an advert is about to be seen.
const adverts = document.querySelectorAll('[data-adsense]');

if (adverts.length) {
    let loaded = false;

    const watcher = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
            watcher.unobserve(target);

            if (!loaded) {
                loaded = true;
                const script = document.createElement('script');
                script.async = true;
                script.crossOrigin = 'anonymous';
                script.src = `https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=${target.dataset.adClient}`;
                document.head.append(script);
            }

            (window.adsbygoogle = window.adsbygoogle || []).push({});
        });
    }, { rootMargin: '200px' });

    adverts.forEach((advert) => watcher.observe(advert));
}

// Counted by a beacon, because the page itself may come from a cache. Once per visit.
const story = document.querySelector('[data-view]');

if (story) {
    const address = story.dataset.view;

    try {
        if (!sessionStorage.getItem(address)) {
            sessionStorage.setItem(address, '1');
            navigator.sendBeacon(address);
        }
    } catch {
        navigator.sendBeacon(address);
    }
}
