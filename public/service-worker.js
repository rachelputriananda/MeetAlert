
// Naikkan versi tiap kali aset di STATIC_FILES berubah. Activate menghapus cache lama,
// termasuk v3 yang sempat menyimpan halaman pribadi (dashboard, data meeting).
const CACHE_NAME = 'meetalert-v8';

// Hanya aset publik. Halaman yang butuh login dan JSON tidak pernah
// disimpan, supaya data tidak tertinggal di perangkat setelah logout
// dan form tidak dibuka dengan token CSRF basi.
const STATIC_FILES = [
    '/offline.html',
    '/manifest.json',
    '/favicon.ico',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/icon-maskable-512.png',
    '/icons/apple-touch-icon.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_FILES))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        Promise.all([
            caches.keys().then((names) => Promise.all(
                names
                    .filter((name) => name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            )),
            self.clients.claim()
        ])
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) return;

    // Halaman: selalu dari jaringan, halaman offline bila gagal.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match('/offline.html'))
        );
        return;
    }

    // Aset statis: cache dulu.
    if (STATIC_FILES.includes(url.pathname)) {
        event.respondWith(
            caches.match(request).then((cached) => cached || fetch(request))
        );
    }

    // Sisanya (JSON, CSS, audio) langsung ke jaringan seperti biasa.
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

    // Pakai pola getar, tag, dan renotify dari server supaya pengingat ulang tetap bergetar.
    const options = {
        body: data.body,
        icon: data.icon || '/icons/icon-192.png',
        badge: data.badge || '/icons/icon-192.png',
        tag: data.tag || 'meetalert-reminder',
        renotify: data.renotify !== false,
        silent: false,
        data: {
            url: (data.data && data.data.url) || data.url || '/notifications'
        },
        vibrate: data.vibrate || [500, 200, 500, 200, 800],
        requireInteraction: true
    };

    event.waitUntil(
        Promise.all([
            // Tetap tampilkan notifikasi
            self.registration.showNotification(
                data.title || 'MeetAlert',
                options
            ),

            // Kirim perintah ke halaman MeetAlert yang sedang terbuka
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
        }).then(async (windowClients) => {
            for (const client of windowClients) {
                if (client.url.startsWith(self.location.origin)) {
                    await client.navigate(url);
                    return client.focus();
                }
            }

            return self.clients.openWindow(url);
        })
    );
});
