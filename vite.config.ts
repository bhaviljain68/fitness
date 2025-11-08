import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        tailwindcss(),
        wayfinder({
            formVariants: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        VitePWA({
            registerType: 'autoUpdate',
            strategies: 'injectManifest',
            srcDir: 'resources/js',
            filename: 'sw.ts',
            devOptions: {
                enabled: true,
                type: 'module',
            },
            manifest: {
                name: 'Health PWA',
                short_name: 'Health',
                start_url: '/',
                display: 'standalone',
                background_color: '#111827',
                theme_color: '#111827',
                icons: [
                    // Provide your real icons in public/ later; this keeps config minimal now
                ],
            },
            workbox: {
                runtimeCaching: [
                    {
                        // App shell and static assets
                        urlPattern: ({ request }) => request.destination === 'document' || request.destination === 'style' || request.destination === 'script' || request.destination === 'image' || request.destination === 'font',
                        handler: 'StaleWhileRevalidate',
                        options: {
                            cacheName: 'app-shell',
                            expiration: { maxEntries: 200, maxAgeSeconds: 60 * 60 * 24 * 30 },
                        },
                    },
                    {
                        // API GET requests
                        urlPattern: ({ url, request }) => url.pathname.startsWith('/api/') && request.method === 'GET',
                        handler: 'NetworkFirst',
                        options: {
                            cacheName: 'api-get',
                            networkTimeoutSeconds: 5,
                            expiration: { maxEntries: 300, maxAgeSeconds: 60 * 60 * 24 * 30 },
                            cacheableResponse: { statuses: [0, 200] },
                        },
                    },
                ],
            },
        }),
    ],
});
