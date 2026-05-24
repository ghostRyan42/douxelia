import { createSSRApp, h } from 'vue';
import { renderToString } from '@vue/server-renderer';
import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import AppLayout from './Layouts/AppLayout.vue';

// Import global legacy components for SSR
import BannerComponent from './components/BannerComponent.vue';
import BannerComposant from './components/BannerComposant.vue';
import SliderComponent from './components/SliderComponent.vue';
import ResponsiveSliderComponent from './components/ResponsiveSliderComponent.vue';
import ProductCatalogue from './components/productCatalogue.vue';
import ProductSingle from './components/ProductDetail.vue';
import HeaderComponent2 from './components/headerComponent2.vue';
import CartNotification from './components/CartNotificationBadge.vue';

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        resolve: (name) => {
            const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
            return pages[`./Pages/${name}.vue`];
        },
        setup({ App, props, plugin }) {
            const app = createSSRApp({ render: () => h(App, props) });
            app.use(plugin);

            // Register legacy global components
            app.component('banner-component', BannerComponent);
            app.component('banner-component-2', BannerComposant);
            app.component('slider-component', SliderComponent);
            app.component('responsive-slider-component', ResponsiveSliderComponent);
            app.component('product-catalogue', ProductCatalogue);
            app.component('product-single', ProductSingle);
            app.component('header-component-2', HeaderComponent2);
            app.component('cart-notification', CartNotification);

            return app;
        },
    })
);
