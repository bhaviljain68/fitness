/* Minimal dev Service Worker for fitness.test (no precache) */
self.addEventListener('install', (event) => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
  if (!event.data) return;
  let payload;
  try {
    payload = event.data.json();
  } catch (e) {
    payload = { title: 'Notification', body: event.data.text?.() ?? '' };
  }
  const title = payload?.title ?? 'Reminder';
  const options = {
    body: payload?.body ?? '',
    icon: payload?.icon ?? '/favicon.png',
    badge: payload?.badge ?? '/favicon.png',
    data: { url: payload?.url ?? '/', meta: payload?.data ?? {} },
    actions: payload?.actions ?? [],
    requireInteraction: !!payload?.requireInteraction,
  };
  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
  const action = event.action;
  const data = event.notification.data || {};
  const targetUrl = data.url || '/';
  event.notification.close();
  event.waitUntil((async () => {
    const allClients = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    const focusClient = allClients.find((c) => 'focus' in c);
    if (focusClient) {
      try {
        await focusClient.focus();
        if ('navigate' in focusClient && targetUrl) {
          await focusClient.navigate(targetUrl);
        }
      } catch {}
    } else if (self.clients.openWindow && targetUrl) {
      await self.clients.openWindow(targetUrl);
    }
    allClients.forEach((client) => {
      client.postMessage && client.postMessage({ type: 'notification-action', action, data });
    });
  })());
});

self.addEventListener('message', (event) => {
  const data = event.data || {};
  if (data.type === 'test-notification') {
    event.waitUntil(self.registration.showNotification('Test Notification', {
      body: 'This is a test notification from the app',
      icon: '/favicon.png',
      badge: '/favicon.png',
      data: { url: '/dashboard' },
      actions: [
        { action: 'taken', title: 'Taken' },
        { action: 'snooze', title: 'Snooze' },
        { action: 'skip', title: 'Skip' },
      ],
    }));
  }
});

