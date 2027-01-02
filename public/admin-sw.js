// Lets the admin be installed as an app. Nothing is kept offline: writers must
// always see the live desk.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));
