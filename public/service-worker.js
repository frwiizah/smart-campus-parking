
const CACHE_NAME = 'smart-campus-parking-v1';

const OFFLINE_FILES = [
    '/offline.html',
    '/manifest.webmanifest',
    '/icons/icon-192.svg',
    '/icons/icon-512.svg'
];

// Install service worker and cache essential files.
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(OFFLINE_FILES))
            .then(() => self.skipWaiting())
    );
});

// Activate service worker and remove old caches.
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((name) =>
                            name.startsWith('smart-campus-parking-') &&
                            name !== CACHE_NAME
                        )
                        .map((name) => caches.delete(name))
                );
            })
            .then(() => self.clients.claim())
    );
});

// Handle requests.
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Ignore non-GET and external requests.
    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // Never cache authenticated pages or dynamic user data.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => {
                return caches.match('/offline.html');
            })
        );

        return;
    }

    // Cache static assets only.
    const isStaticAsset =
        /\.(?:css|js|svg|png|jpg|jpeg|webp|ico|woff2?)$/i.test(url.pathname);

    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(request).then((cachedResponse) => {

            const networkRequest = fetch(request).then((response) => {

                if (response && response.ok && response.type === 'basic') {
                    const responseCopy = response.clone();

                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(request, responseCopy);
                    });
                }

                return response;
            });

            return cachedResponse || networkRequest;
        })
    );
});
