const CACHE_VERSION = '28';
const CACHE_NAME = 'json-suite-v' + CACHE_VERSION;
const ASSETS = [
  '/',
  '/index.php',
  '/json-formatter.php',
  '/json-compare.php',
  '/fix-json.php',
  '/json-tree.php',
  '/json-csv.php',
  '/xml-json.php',
  '/json-to-excel.php',
  '/json-yaml.php',
  '/json-path.php',
  '/json-schema.php',
  '/json-to-typescript.php',
  '/jwt-decoder.php',
  '/base64.php',
  '/bulk-convert.php',
  '/faq.php',
  '/about.php',
  '/contact.php',
  '/404.php',
  '/assets/css/style.css',
  '/assets/js/utils.js',
  '/assets/js/layout.js',
  '/assets/js/formatter.js',
  '/assets/js/json-compare.js',
  '/assets/js/fix-json.js',
  '/assets/js/json-tree.js',
  '/assets/js/json-csv.js',
  '/assets/js/xml-json.js',
  '/assets/js/json-to-excel.js',
  '/assets/js/json-yaml.js',
  '/assets/js/json-path.js',
  '/assets/js/json-schema.js',
  '/assets/js/json-to-typescript.js',
  '/assets/js/jwt-decoder.js',
  '/assets/js/base64.js',
  '/assets/js/bulk-convert.js',
  '/assets/icons/icon-192.svg',
  '/assets/icons/icon-512.svg'
];

// Install — cache core assets
self.addEventListener('install', (e) => {
  e.waitUntil(
    caches.open(CACHE_NAME).then(cache => cache.addAll(ASSETS))
  );
  self.skipWaiting();
});

// Activate — clean old caches
self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

// Fetch — stale-while-revalidate for HTML/PHP, cache-first for assets
self.addEventListener('fetch', (e) => {
  // Skip non-GET and external requests
  if (e.request.method !== 'GET') return;
  if (!e.request.url.startsWith(self.location.origin)) return;

  const url = new URL(e.request.url);

  // HTML/PHP pages: network first, fallback to cache
  if (url.pathname.endsWith('.php') || url.pathname.endsWith('.html') || url.pathname === '/' || !url.pathname.includes('.')) {
    e.respondWith(
      fetch(e.request)
        .then(res => {
          const clone = res.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(e.request, clone));
          return res;
        })
        .catch(() => caches.match(e.request))
    );
    return;
  }

  // Static assets (JS, CSS, images): cache first, fallback to network
  e.respondWith(
    caches.match(e.request).then(cached => {
      if (cached) {
        // Revalidate in background
        fetch(e.request).then(res => {
          caches.open(CACHE_NAME).then(cache => cache.put(e.request, res));
        }).catch(() => {});
        return cached;
      }
      return fetch(e.request).then(res => {
        const clone = res.clone();
        caches.open(CACHE_NAME).then(cache => cache.put(e.request, clone));
        return res;
      });
    })
  );
});
