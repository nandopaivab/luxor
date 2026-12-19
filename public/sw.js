/**
 * LUXOR NEGÓCIOS IMOBILIÁRIOS — Service Worker PWA (iOS & Android)
 * Estratégia: Network-First para páginas dinâmicas (CRM/Imóveis sempre atualizados)
 * e Cache-First leve para assets estáticos + fallback offline elegante.
 */
const CACHE_NAME = 'luxor-pwa-v1';
const STATIC_ASSETS = [
  '/offline.html',
  '/assets/css/luxor.css?v=202603',
  '/assets/css/admin.css',
  '/assets/js/site.js',
  '/assets/js/admin.js',
  '/assets/img/logo-symbol.png',
  '/assets/img/logo-full.png',
  '/assets/img/app-icon-180.png',
  '/assets/img/app-icon-192.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  // Nunca faz cache de rotas sensíveis / exportações / backups / API
  if (url.pathname.startsWith('/api/') || url.pathname.includes('/exportar-') || url.pathname.includes('/backup')) {
    return;
  }

  // Assets estáticos: Stale-While-Revalidate
  if (url.pathname.startsWith('/assets/')) {
    event.respondWith(
      caches.match(req).then((cached) => {
        const net = fetch(req).then((res) => {
          if (res && res.ok) {
            const copy = res.clone();
            caches.open(CACHE_NAME).then((c) => c.put(req, copy));
          }
          return res;
        }).catch(() => cached);
        return cached || net;
      })
    );
    return;
  }

  // Navegação HTML: Network-First com fallback para /offline.html
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => caches.match('/offline.html'))
    );
  }
});
