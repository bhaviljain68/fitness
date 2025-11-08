 
/// <reference lib="WebWorker" />

// Service Worker entry (VitePWA injectManifest)
import { precacheAndRoute } from 'workbox-precaching';
import { clientsClaim } from 'workbox-core';
export {};

declare const self: ServiceWorkerGlobalScope & { __WB_MANIFEST: Array<unknown> };

// Required for injectManifest: this line is where Workbox injects the manifest
precacheAndRoute(self.__WB_MANIFEST);

// Activate new SW immediately and take control of uncontrolled clients
self.skipWaiting();
clientsClaim();

self.addEventListener('push', (event: PushEvent) =>
{
    if (!event.data)
    {
        return;
    }

    let payload: any;
    try
    {
        payload = event.data.json();
    }
    catch
    {
        payload = { title: 'Notification', body: event.data.text?.() ?? '' };
    }

    const title = (payload?.title as string) ?? 'Reminder';
    const options: NotificationOptions = {
        body: (payload?.body as string) ?? '',
        icon: (payload?.icon as string) ?? '/favicon.png',
        badge: (payload?.badge as string) ?? '/favicon.png',
        data: { url: (payload?.url as string) ?? '/', meta: payload?.data ?? {} },
        actions: (payload?.actions as NotificationAction[]) ?? [],
        requireInteraction: !!payload?.requireInteraction,
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event: NotificationEvent) =>
{
    const action = event.action;
    const data = event.notification.data as { url?: string; meta?: Record<string, unknown> } | undefined;
    const targetUrl = data?.url || '/';

    event.notification.close();

    event.waitUntil((async () =>
    {
        const allClients = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const focusClient = allClients.find((c) => 'focus' in c) as WindowClient | undefined;

        if (focusClient)
        {
            try
            {
                await focusClient.focus();
                if ('navigate' in focusClient && targetUrl)
                {
                    await focusClient.navigate(targetUrl);
                }
            }
            catch
            {
                // ignore
            }
        }
        else if (self.clients.openWindow && targetUrl)
        {
            await self.clients.openWindow(targetUrl);
        }

        // Placeholder: if action implies backend call (taken/snooze/skip),
        // we could postMessage to the client to perform it authenticated.
        if (action)
        {
            allClients.forEach((client) =>
            {
                 
                (client as any).postMessage?.({ type: 'notification-action', action, data });
            });
        }
    })());
});

// Optional: allow the app to request a test notification via postMessage
self.addEventListener('message', (event: ExtendableMessageEvent) =>
{
    const data = event.data as { type?: string } | undefined;
    if (!data) return;
    if (data.type === 'test-notification')
    {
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
