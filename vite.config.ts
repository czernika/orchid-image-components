import { resolve } from 'node:path'
import { defineConfig } from 'vite'

export default defineConfig({
    resolve: {
        alias: {
            '@css': resolve(import.meta.dirname, 'resources/css'),
        },
    },

    build: {
        rolldownOptions: {
            input: [
                'resources/css/image.css',
                'resources/js/lightbox.js',
                'resources/js/carousel.js',
            ],
            output: {
                // Orchid loads each bundle as a classic script on the same page.
                banner: '(() => {',
                footer: '})();',
                assetFileNames: '[ext]/[name][extname]',
                chunkFileNames: 'js/[name].js',
                entryFileNames: 'js/[name].js',
            },
        }
    },
})
