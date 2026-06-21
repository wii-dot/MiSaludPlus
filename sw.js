/* Service Worker — notificaciones push MiSaludPlus+ */
self.addEventListener('push', function (event) {
  let data = { title: 'MiSaludPlus+', body: 'Tienes un recordatorio de salud' };
  try {
    if (event.data) data = event.data.json();
  } catch (e) {}

  const title = data.title || 'MiSaludPlus+';
  const options = {
    body: data.body || data.mensaje || '',
    icon: '/MiSaludPlus/assets/img/icon-192.png',
    badge: '/MiSaludPlus/assets/img/icon-192.png',
    data: { url: data.url || '/MiSaludPlus/pages/habitos.php' },
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function (event) {
  event.notification.close();
  const url = event.notification.data?.url || '/MiSaludPlus/pages/dashboard.php';
  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (list) {
      for (const c of list) {
        if (c.url.includes('MiSaludPlus') && 'focus' in c) return c.focus();
      }
      if (clients.openWindow) return clients.openWindow(url);
    })
  );
});
