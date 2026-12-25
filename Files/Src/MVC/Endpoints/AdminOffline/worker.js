/* Cache only the public offline notice, never authenticated admin HTML or API responses. */
const OFFLINE_PAGE = '/Files/Assets/offline/index.html';
const CACHE_NAME = 'zonely-offline-page-v2';

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.add(new Request(OFFLINE_PAGE, { cache: 'reload' })))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(names => Promise.all(
      names.filter(name => (name.startsWith('zonely-offline-parkour-') || name.startsWith('zonely-offline-page-')) && name !== CACHE_NAME)
        .map(name => caches.delete(name))
    )).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  const request = event.request;
  if (request.method !== 'GET' || request.mode !== 'navigate') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin || (!/^\/admin(?:\/|$)/.test(url.pathname) && url.pathname !== OFFLINE_PAGE)) return;

  event.respondWith(
    fetch(request).catch(async () => {
      const cache = await caches.open(CACHE_NAME);
      const page = await cache.match(OFFLINE_PAGE);
      return page || Response.error();
    })
  );
});
