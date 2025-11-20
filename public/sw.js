// public/sw.js (placeholder service worker)
// Register and basic cache strategy will be implemented in Tahap 3 (offline + sync).
self.addEventListener('install', event => {
  console.log('SW installed (placeholder)');
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  console.log('SW activated (placeholder)');
});

self.addEventListener('fetch', event => {
  // For now, pass through.
});
