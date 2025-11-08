import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { initializeTheme } from './composables/useAppearance';
import { registerSW } from 'virtual:pwa-register';
import { useToast } from './composables/useToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// Register PWA Service Worker with auto updates and root scope so it controls the app
registerSW({
    immediate: true,
    scope: '/',
    onRegistered(reg) {
        console.log('[pwa] onRegistered:', reg?.scope);
    },
    onRegisterError(err) {
        console.error('[pwa] onRegisterError:', err);
    },
});

// Fallback: ensure a registration exists even if helper fails (path differences)
if ('serviceWorker' in navigator)
{
    setTimeout(async () =>
    {
        const existing = await navigator.serviceWorker.getRegistration();
        if (!existing)
        {
            try
            {
                // Try common output path first (vite build emits in /build)
                const reg = await navigator.serviceWorker.register('/build/sw.mjs', { scope: '/' });
                console.log('[pwa] manual register /build/sw.mjs ok:', reg.scope);
            }
            catch (e1)
            {
                try
                {
                    const reg2 = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
                    console.log('[pwa] manual register /sw.js ok:', reg2.scope);
                }
                catch (e2)
                {
                    console.error('[pwa] manual register failed', e1, e2);
                }
            }
        }
    }, 500);
}

// Listen for notification action messages from Service Worker
if ('serviceWorker' in navigator)
{
    navigator.serviceWorker.addEventListener('message', (event) =>
    {
        const data = event.data as { type?: string; action?: string; data?: unknown } | undefined;
        if (data?.type === 'notification-action')
        {
            const { info, success } = useToast();
            switch (data.action)
            {
                case 'taken':
                    success('Marked as taken');
                    break;
                case 'snooze':
                    info('Snoozed');
                    break;
                case 'skip':
                    info('Skipped');
                    break;
                default:
                    info('Notification opened');
                    break;
            }
        }
    });
}
