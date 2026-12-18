self.addEventListener('push', function(event) {
  const data = event.data ? event.data.json() : {};
  const title = data.title || 'SholatKu';
  const options = {
    body: data.body || 'Waktu sholat telah tiba',
    icon: '/icons/icon-192.png',
    badge: '/icons/badge-72.png',
    data: data,
  };
  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function(event) {
  event.notification.close();
  event.waitUntil(clients.openWindow('/'));
});
