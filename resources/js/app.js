/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
// import './main';
import '../sass/custombstrap.scss';
// import router from './router';
import { createApp } from 'vue';
import mitt from 'mitt'

/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

const app = createApp({
    data() {
        return {
          cartItemsCount: 0 
        }
      },
    methods: {
        updateCartCount(count) {
          this.cartItemsCount = count;
        }
      }
});

import ExampleComponent from './components/ExampleComponent.vue';
import HeaderComponent from './components/HeaderComponent.vue'
import BannerComposant from './components/BannerComposant.vue';
import BannerComponent from './components/BannerComponent.vue';
import SliderComponent from './components/SliderComponent.vue';
import HeaderComponent2 from './components/headerComponent2.vue';
import ProductCatalogue from './components/productCatalogue.vue';
import NotiFireComponent from './components/CartNotificationBadge.vue';
import ProductDetail from './components/ProductDetail.vue';
<<<<<<< HEAD
import ResponsiveSliderComponent from './components/ResponsiveSliderComponent.vue';
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1

app.component('example-component', ExampleComponent);
app.component('header-component',HeaderComponent);
app.component('header-component-2',HeaderComponent2);
app.component('banner-component',BannerComposant);
app.component('banner-component-2',BannerComponent);
app.component('slider-component',SliderComponent);
<<<<<<< HEAD
app.component('responsive-slider-component',ResponsiveSliderComponent);
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
app.component('product-catalogue',ProductCatalogue);
app.component('cart-notification',NotiFireComponent);
app.component('product-single',ProductDetail);
// app.use(router);

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */

const emitter = mitt()
app.config.globalProperties.$emitter = emitter
window.$emitter = emitter

app.mount('#app');
