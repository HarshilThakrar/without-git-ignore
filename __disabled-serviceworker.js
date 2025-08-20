var staticCacheName = "pwa-v" + new Date().getTime();
var filesToCache = [
    // '/offline',
    //
    // 'images/icons/icon-72x72.png',
    // 'images/icons/icon-96x96.png',
    // 'images/icons/icon-128x128.png',
    // 'images/icons/icon-144x144.png',
    // 'images/icons/icon-152x152.png',
    // 'images/icons/icon-192x192.png',
    // 'images/icons/icon-384x384.png',
    // 'images/icons/icon-512x512.png',
    //
    // 'css/bootstrap.min.css',
    // 'frontend/infixlmstheme/css/owl.carousel.min.css',
    // 'frontend/infixlmstheme/css/magnific-popup.css',
    // 'frontend/infixlmstheme/css/fontawesome.css',
    // 'frontend/infixlmstheme/css/themify-icons.css',
    // 'frontend/infixlmstheme/css/flaticon.css',
    // 'frontend/infixlmstheme/css/nice-select.css',
    // 'frontend/infixlmstheme/css/animate.min.css',
    // 'css/toastr.css',
    // 'frontend/infixlmstheme/css/style.css',
    //
    // 'js/jquery-3.5.1.min.js',
    // 'js/bootstrap.bundle.min.js',
    // 'frontend/infixlmstheme/js/owl.carousel.min.js',
    // 'frontend/infixlmstheme/js/waypoints.min.js',
    // 'frontend/infixlmstheme/js/jquery.counterup.min.js',
    // 'frontend/infixlmstheme/js/imagesloaded.pkgd.min.js',
    // 'frontend/infixlmstheme/js/wow.min.js',
    // 'frontend/infixlmstheme/js/barfiller.js',
    // 'frontend/infixlmstheme/js/jquery.slicknav.js',
    // 'frontend/infixlmstheme/js/jquery.magnific-popup.min.js',
    // 'frontend/infixlmstheme/js/jquery.ajaxchimp.min.js',
    // 'frontend/infixlmstheme/js/parallax.js',
    // 'frontend/infixlmstheme/js/mail-script.js',
    // 'frontend/infixlmstheme/js/main.js',
    // 'frontend/infixlmstheme/js/footer.js',
    // 'js/toastr.js',

];

// Cache on install
self.addEventListener("install", event => {
    this.skipWaiting();
    event.waitUntil(
        caches.open(staticCacheName)
            .then(cache => {
                return cache.addAll(filesToCache);
            })
    )
});

// Clear cache on activate
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames
                    .filter(cacheName => (cacheName.startsWith("pwa-")))
                    .filter(cacheName => (cacheName !== staticCacheName))
                    .map(cacheName => caches.delete(cacheName))
            );
        })
    );
});

// Serve from Cache
self.addEventListener("fetch", event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                return response || fetch(event.request);
            })
            .catch(() => {
                return caches.match('offline');
            })
    )
});
