import './bootstrap';
import '../sass/custombstrap.scss';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import mitt from 'mitt';
import { installShopHelpers } from './shop';

const emitter = mitt();
window.$emitter = emitter;

installShopHelpers();

const root = document.getElementById('app');

// Selon la configuration (et selon que la page vient du SSR ou non), Inertia
// place les données soit dans `data-page` sur la racine, soit dans un <script>.
const isInertiaPage = Boolean(root) && (
    root.dataset.page !== undefined
    || root.dataset.serverRendered !== undefined
    || document.querySelector('script[data-page]') !== null
);

if (isInertiaPage) {
    // Inertia page: le layout racine (layouts/inertia.blade.php) a rendu @inertia.
    createInertiaApp({
        title: (title) => (title ? `${title} — Douxelia` : 'Douxelia Boutique'),
        resolve: (name) =>
            resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
        setup({ el, App, props, plugin }) {
            const app = createApp({ render: () => h(App, props) });

            app.use(plugin);
            app.config.globalProperties.$emitter = emitter;

            app.mount(el);
        },
        progress: {
            color: '#0d6efd',
        },
    });
} else if (root) {
    // Vue "islands" dans Blade (admin + vues non encore migrées) : on monte une app
    // Vue classique avec les composants globaux, sans passer par Inertia.
    import('./legacy').then(({ mountLegacyApp }) => mountLegacyApp(root, emitter));
}
