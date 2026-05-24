import './bootstrap';
import '../sass/custombstrap.scss';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import mitt from 'mitt';

// Legacy global components kept during transition
import ExampleComponent from './components/ExampleComponent.vue';
import HeaderComponent from './components/HeaderComponent.vue';
import BannerComposant from './components/BannerComposant.vue';
import BannerComponent from './components/BannerComponent.vue';
import SliderComponent from './components/SliderComponent.vue';
import HeaderComponent2 from './components/headerComponent2.vue';
import ProductCatalogue from './components/productCatalogue.vue';
import NotiFireComponent from './components/CartNotificationBadge.vue';
import ProductDetail from './components/ProductDetail.vue';
import ResponsiveSliderComponent from './components/ResponsiveSliderComponent.vue';

const emitter = mitt();
window.$emitter = emitter;

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.use(plugin);

        // Legacy global components
        app.component('example-component', ExampleComponent);
        app.component('header-component', HeaderComponent);
        app.component('header-component-2', HeaderComponent2);
        app.component('banner-component', BannerComposant);
        app.component('banner-component-2', BannerComponent);
        app.component('slider-component', SliderComponent);
        app.component('responsive-slider-component', ResponsiveSliderComponent);
        app.component('product-catalogue', ProductCatalogue);
        app.component('cart-notification', NotiFireComponent);
        app.component('product-single', ProductDetail);

        app.config.globalProperties.$emitter = emitter;

        app.mount(el);
    },
    progress: {
        color: '#0d6efd',
    },
});

