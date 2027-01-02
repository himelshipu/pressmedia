// Shows breaking news alerts. It caches nothing.
self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('push', (event) => {
    if (!event.data) {
        return;
    }

    const { title, ...options } = event.data.json();

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const url = event.notification.data?.url;

    if (url) {
        event.waitUntil(self.clients.openWindow(url));
    }
});
