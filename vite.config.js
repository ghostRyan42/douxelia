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
    ssr: {
        // Tout est empaqueté dans bootstrap/ssr/ssr.js : le serveur de rendu
        // n'a alors besoin d'aucun node_modules à l'exécution, ce qui donne une
        // image de conteneur minuscule et supprime tout risque de dérive de
        // version entre le bundle et ses dépendances.
        noExternal: true,
    },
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
