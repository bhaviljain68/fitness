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
if (import.meta.env.DEV)
{
    // In dev (served by Herd), the plugin's dev SW endpoint lives on the Vite origin
    // and cannot be registered on fitness.test. So register a minimal same‑origin SW.
    if ('serviceWorker' in navigator)
    {
        navigator.serviceWorker.register('/sw-dev.js', { scope: '/' })
            .then((reg) => console.log('[pwa] dev SW registered:', reg.scope))
            .catch((err) => console.error('[pwa] dev SW register error:', err));
    }
}
else
{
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
}

// Remove noisy manual registration attempts: we already use any existing registration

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
