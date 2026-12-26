const CACHE_NAME = 'ma-orientation-v3';
const urlsToCache = [
  '/',
  '/login',
  '/register',
  '/offline.html',
  '/images/logo-mao.png',
  '/images/logo-mao-mark.png',
  '/images/hero-abidjan-students.webp',
  '/images/feature-suivi-scolaire.webp',
  '/images/feature-metiers.webp',
  '/images/feature-formations.webp',
  '/images/feature-cap-parcours.webp',
  '/images/feature-accompagnement.webp',
  '/images/role-parent-eleve.webp',
  '/images/auth-campus.webp'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    fetch(event.request)
      .catch(() => caches.match(event.request).then(response => response || caches.match('/offline.html')))
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => Promise.all(
      keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
    ))
  );
});
