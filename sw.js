self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open("offline-cache").then((cache) => {
            return cache.addAll([
                "/contact_offline.html",
                "/index.css",
                "/icon-192.png",
                "/icon-512.png"
            ]);
        })
    );
});

self.addEventListener("fetch", (event) => {
    event.respondWith(
        caches.match(event.request).then((response) => {
            return response || fetch(event.request);
        })
    );
});
