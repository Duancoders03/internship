// Tạo tên cache với timestamp
const CACHE_NAME = 'my-app-cache-' + new Date().toISOString();

const urlsToCache = [
//   '/', dừng cache mặc định  home , vì khi đăng nhập vào trang admin sẽ ưu tiên cache home
  '/assets/css/app.css',
  '/assets/css/home.css',
  '/assets/css/category.css',
  '/assets/css/login.css',
  '/assets/css/detail.css',
  '/assets/css/register.css',

  '/assets/img/logo.png',
  '/assets/img/user..png',
  '/assets/img/bg-1.jpg',
  '/assets/img/bg-2.jpg',
  '/assets/img/bg-3.jpg',
  '/assets/img/bg-4.jpg',
  '/assets/img/bg-5.jpg',
  '/assets/img/bg-6.jpg',
  '/assets/img/bg-7.jpg',
];

// Cài đặt và lưu cache
self.addEventListener('install', event => {
  console.log("⚡ Service Worker installing...");
  self.skipWaiting(); // Kích hoạt ngay lập tức
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log("📦 Caching assets...");
        return cache.addAll(urlsToCache);
      })
  );
});

// Kích hoạt và xoá cache cũ
self.addEventListener('activate', event => {
  console.log("✅ Service Worker activated!");
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cache => {
          if (cache !== CACHE_NAME) {
            console.log("🗑 Xóa cache cũ:", cache);
            return caches.delete(cache);
          }
        })
      );
    })
  );
  self.clients.claim(); // Áp dụng ngay lập tức
});

// Fetch handler: ưu tiên cache
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        return response || fetch(event.request);
      })
  );
});
