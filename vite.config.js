import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath } from 'url';
import { dirname, resolve } from 'path';

const __dirname = dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Frontend — halaman publik
                'resources/css/frontend.css',
                'resources/js/frontend.js',
                // TailAdmin — dashboard admin
                'resources/css/tailadmin.css',
                'resources/js/tailadmin.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        // Satu plugin Tailwind cukup — isolasi dilakukan via @source di masing-masing CSS
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    resolve: {
        alias: {
            // Pin ke Tailwind v4 lokal — cegah Node resolve ke v3 di folder parent
            'tailwindcss': resolve(__dirname, 'node_modules/tailwindcss'),
        },
    },
});
