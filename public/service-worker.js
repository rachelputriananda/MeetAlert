
const CACHE_NAME = 'meetalert-v3';

const FILES_TO_CACHE = [
    '/',
    '/dashboard',
    '/manifest.json'
];

// Saat aplikasi pertama kali dipasang
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(FILES_TO_CACHE);
        })
    );

    self.skipWaiting();
});

// Mengaktifkan service worker
self.addEventListener('activate', (event) => {
    event.waitUntil(
        Promise.all([
            caches.keys().then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((name) => name !== CACHE_NAME)
                        .map((name) => caches.delete(name))
                );
            }),
            self.clients.claim()
        ])
    );
});

// Mengambil halaman dari cache jika offline
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (response && response.status === 200) {
                    const responseClone = response.clone();

                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseClone);
                    });
                }

                return response;
            })
            .catch(() => caches.match(event.request))
    );
});

// Menerima push notification
self.addEventListener('push', (event) => {
    let data = {
        title: 'MeetAlert',
        body: 'Kamu memiliki pengingat agenda baru.',
        url: '/notifications'
    };

    if (event.data) {
        try {
            data = {
                ...data,
                ...event.data.json()
            };
        } catch (error) {
            data.body = event.data.text();
        }
    }

    const options = {
        body: data.body,
        icon: '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        data: {
            url: data.url || '/notifications'
        },
        vibrate: [200, 100, 200],
        requireInteraction: true
    };

    event.waitUntil(
        Promise.all([
            // Tetap tampilkan notifikasi
            self.registration.showNotification(
                data.title || 'MeetAlert',
                options
            ),

            // Kirim perintah ke halaman MeetAlert
            self.clients.matchAll({
                type: 'window',
                includeUncontrolled: true
            }).then((clients) => {
                clients.forEach((client) => {
                    client.postMessage({
                        type: 'MEETALERT_ALARM'
                    });
                });
            })
        ])
    );
});

// Ketika notifikasi ditekan
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const url = event.notification.data?.url || '/notifications';

    event.waitUntil(
        self.clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then((windowClients) => {
            for (const client of windowClients) {
                if (client.url.startsWith(self.location.origin)) {
                    return client.focus().then(() => client.navigate(url));
                }
            }

            return self.clients.openWindow(url);
        })
    );
});

