import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/app.css',
                'resources/sass/custombstrap.scss',
                'resources/js/app.js',
            ],
            ssr: 'resources/js/ssr.js',
            refresh: true,
        }),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
                compilerOptions: {
                    // <l-bouncy> vient de la librairie `ldrs` chargée en CDN.
                    isCustomElement: (tag) => tag.startsWith('l-'),
                },
            },
        }),
    ],
    resolve: {
        alias: [
            // Alias exact : `vue/server-renderer` et consorts doivent continuer
            // à se résoudre normalement (sinon le build SSR échoue).
            // Le build avec compilateur est nécessaire pour les vues Blade
            // restantes, qui montent Vue sur du HTML déjà présent dans le DOM.
            { find: /^vue$/, replacement: 'vue/dist/vue.esm-bundler.js' },
            { find: '@', replacement: path.resolve(__dirname, 'resources/js') },
        ],
    },
});
