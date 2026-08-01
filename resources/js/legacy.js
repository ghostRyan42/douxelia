import { createApp } from 'vue';

import ExampleComponent from '@/Components/ExampleComponent.vue';
import HeaderSimple from '@/Components/HeaderSimple.vue';
import Header from '@/Components/Header.vue';
import BannerCarousel from '@/Components/BannerCarousel.vue';
import BannerGrid from '@/Components/BannerGrid.vue';
import ProductSlider from '@/Components/ProductSlider.vue';
import ResponsiveProductSlider from '@/Components/ResponsiveProductSlider.vue';
import ProductCatalogue from '@/Components/ProductCatalogue.vue';
import CartBadge from '@/Components/CartBadge.vue';
import ProductDetail from '@/Components/ProductDetail.vue';

/**
 * Monte les composants Vue globaux dans une vue Blade classique.
 * Conservé le temps que l'admin (et les vues Blade restantes) soient migrés.
 */
export function mountLegacyApp(el, emitter) {
    const app = createApp({});

    app.component('example-component', ExampleComponent);
    app.component('header-component', HeaderSimple);
    app.component('header-component-2', Header);
    app.component('banner-component', BannerGrid);
    app.component('banner-component-2', BannerCarousel);
    app.component('slider-component', ProductSlider);
    app.component('responsive-slider-component', ResponsiveProductSlider);
    app.component('product-catalogue', ProductCatalogue);
    app.component('cart-notification', CartBadge);
    app.component('product-single', ProductDetail);

    app.config.globalProperties.$emitter = emitter;

    app.mount(el);

    return app;
}
