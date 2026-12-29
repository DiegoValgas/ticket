import { defineConfig } from 'vite';
import fs from 'node:fs';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { fileURLToPath } from 'node:url';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/auth.js',
                'resources/js/dashboard.js',
                'resources/js/users.js',
                'resources/js/tickets.js',
            ],
            refresh: true,
        }),
        vue(),
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./', import.meta.url))
        },
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        https: {
            key: fs.readFileSync('/etc/nginx/ssl/server.key'),
            cert: fs.readFileSync('/etc/nginx/ssl/server.crt'),
        },
        hmr: {
            protocol: 'wss',
            host: 'localhost',
            port: 5173,
        },
    },
});
