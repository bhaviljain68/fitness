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
