import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
      server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'https://e2ed-154-236-102-182.ngrok-free.app',
            protocol: 'wss',
        },
    },
});
