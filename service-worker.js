const CACHE_NAME = 'note-taxation-cache-v1';
const urlsToCache = [
  'index.html',
  'login.html',
  'affic.html',
  'enregloc.html',
  'connexion.php',
  'synch.php',
  'manifest.json',
  'images/icon.png',
  'css/styles.css',
  'js/app.js'
];

// Installation : mise en cache initiale
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Caching app shell...');
        return cache.addAll(urlsToCache);
      })
  );
});

// Activation : nettoyage des anciens caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(
        keys.filter(key => key !== CACHE_NAME)
            .map(key => caches.delete(key))
      )
    )
  );
});

// Interception des requêtes
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        // Retourne la version en cache ou fait une requête réseau
        return response || fetch(event.request);
      })
  );
});
