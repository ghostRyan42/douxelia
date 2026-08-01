<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import BannerGrid from '@/Components/BannerGrid.vue';
import BannerCarousel from '@/Components/BannerCarousel.vue';
import ProductSlider from '@/Components/ProductSlider.vue';
import ResponsiveProductSlider from '@/Components/ResponsiveProductSlider.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    categories: { type: Array, default: () => [] },
    featuredProducts: { type: Array, default: () => [] },
    newArrivals: { type: Array, default: () => [] },
    promotedProducts: { type: Array, default: () => [] },
    topDeal: { type: Object, default: null },
    statusMap: { type: Object, default: () => ({}) },
    siteConfig: { type: Object, default: () => ({}) },
});

const newsletterForm = useForm({ email: '' });

function subscribeNewsletter() {
    newsletterForm.post('/newsletter/subscribe', {
        preserveScroll: true,
        onSuccess: () => newsletterForm.reset('email'),
    });
}

const countdown = ref({ days: '00', hours: '00', minutes: '00', seconds: '00', expired: false });
let countdownTimer = null;

onMounted(() => {
    if (props.topDeal) {
        startCountdown();
    }
});

onUnmounted(() => {
    if (countdownTimer) clearInterval(countdownTimer);
});

function startCountdown() {
    const endDateStr = props.topDeal?.activePromotion?.date_end;
    let endDate;
    if (endDateStr && endDateStr.trim() !== '') {
        endDate = new Date(endDateStr);
    } else {
        endDate = new Date();
        endDate.setDate(endDate.getDate() + 30);
    }

    countdownTimer = setInterval(() => {
        const now = new Date().getTime();
        const timeRemaining = endDate - now;

        if (timeRemaining < 0) {
            clearInterval(countdownTimer);
            countdown.value.expired = true;
            return;
        }

        const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

        countdown.value = {
            days: String(days).padStart(2, '0'),
            hours: String(hours).padStart(2, '0'),
            minutes: String(minutes).padStart(2, '0'),
            seconds: String(seconds).padStart(2, '0'),
            expired: false,
        };
    }, 1000);
}

function getConfig(key, fallback) {
    return props.siteConfig?.[key] || fallback;
}
</script>

<template>
    <Head title="Accueil">
        <meta name="description" content="Douxelia Boutique : nouveautés, promotions et sélections de la semaine, livrées chez vous.">
    </Head>

    <!-- Banner Area -->
    <section class="banner-area py-0 pb-0" style="background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);">
        <BannerGrid
            v-if="featuredProducts.length > 1 && String(siteConfig?.first_banner) === '1'"
            :products="featuredProducts"
            :status-map="statusMap"
        />
        <BannerCarousel v-else :products="featuredProducts" :status-map="statusMap" />
    </section>

    <!-- Features Area -->
    <section class="features-area py-5">
        <div class="container">
            <div class="col-lg-6 mx-auto py-5 text-center">
                <h2 class="display-6 fw-bold">Nos services</h2>
                <p class="lead text-muted">{{ getConfig('service_description', "Profitez d'une expérience optimisée grâce à nos fonctionnalités avancées") }}</p>
            </div>
            <div class="row mt-4 g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <img src="/assets/img/features/f-icon1.png" alt="Free Delivery" class="mb-3" height="50">
                            <h5 class="card-title">Free Delivery</h5>
                            <p class="card-text text-muted">Free Shipping on all order</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <img src="/assets/img/features/f-icon2.png" alt="Return Policy" class="mb-3" height="50">
                            <h5 class="card-title">Return Policy</h5>
                            <p class="card-text text-muted">Free Shipping on all order</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <img src="/assets/img/features/f-icon3.png" alt="24/7 Support" class="mb-3" height="50">
                            <h5 class="card-title">24/7 Support</h5>
                            <p class="card-text text-muted">Free Shipping on all order</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <img src="/assets/img/features/f-icon4.png" alt="Secure Payment" class="mb-3" height="50">
                            <h5 class="card-title">Secure Payment</h5>
                            <p class="card-text text-muted">Free Shipping on all order</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Area -->
    <section class="category-area py-5 bg-white">
        <div class="container">
            <div class="row py-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-6 fw-bold">Nos Catégories</h2>
                    <p class="lead text-muted">{{ getConfig('categ_description', "Explorez toutes nos catégories pour découvrir une gamme variée de produits adaptés à vos besoins et vos envies.") }}</p>
                </div>
            </div>
            <div class="row mt-4 g-4">
                <div v-for="(category, index) in categories" :key="category.id" class="col-lg-3 col-md-4 col-sm-6">
                    <div class="category-card position-relative overflow-hidden rounded shadow h-100">
                        <Link :href="`/product/bycategory#${category.slug}`">
                            <img class="img-fluid w-100 h-100" style="object-fit: cover; max-height: 300px;" :src="category.image_url" :alt="category.name">
                        </Link>
                        <div class="category-overlay position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-50 text-white">
                            <h5 class="mb-0">{{ category.name }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Products Area -->
    <section id="nouveaute" class="products-area py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-6 fw-bold">Derniers Produits</h2>
                    <p class="lead text-muted">{{ getConfig('product_description', "Découvrez nos dernières nouveautés, ajoutées récemment pour vous offrir le meilleur du shopping.") }}</p>
                </div>
            </div>
            <div class="row d-flex justify-content-center g-4">
                <ResponsiveProductSlider v-if="String(siteConfig?.lastest_prods) === '2'" :products="newArrivals" />
                <ProductSlider v-else-if="newArrivals.length === 4" :products="newArrivals" />
                <ResponsiveProductSlider v-else :products="newArrivals" />
            </div>
        </div>
    </section>

    <!-- Exclusive Deal Area -->
    <section v-if="topDeal" class="exclusive-deal-area py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="display-5 fw-bold">Offre Exceptionnelle à Durée Limitée!</h2>
                    <p class="lead">{{ getConfig('deal_of_week', '') }}</p>
                    <div v-if="!countdown.expired" class="row mt-4 mb-4 text-center">
                        <div class="col-3">
                            <div class="p-3 bg-white text-dark rounded">
                                <h3 class="mb-0 text-primary">{{ countdown.days }}</h3>
                                <small>Jours</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-white text-dark rounded">
                                <h3 class="mb-0 text-primary">{{ countdown.hours }}</h3>
                                <small>Heures</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-white text-dark rounded">
                                <h3 class="mb-0 text-primary">{{ countdown.minutes }}</h3>
                                <small>Minutes</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-white text-dark rounded">
                                <h3 class="mb-0 text-primary">{{ countdown.seconds }}</h3>
                                <small>Secondes</small>
                            </div>
                        </div>
                    </div>
                    <div v-else class="my-4">
                        <div class="p-3 bg-danger text-white rounded"><h3 class="mb-0">Offre Terminée!</h3></div>
                    </div>
                    <Link :href="`/product/detail/${topDeal.slug}`" class="btn btn-light btn-lg">Acheter Maintenant</Link>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0">
                        <div class="row g-0">
                            <div class="col-md-6">
                                <img :src="topDeal.image_url" class="img-fluid rounded-start" :alt="topDeal.name">
                            </div>
                            <div class="col-md-6">
                                <div class="card-body">
                                    <h4 class="card-title">{{ topDeal.name }}</h4>
                                    <div class="mb-3">
                                        <span class="fw-bold text-primary">{{ topDeal.reduce_price }} Fcfa</span>
                                        <span v-if="topDeal.reduce_price" class="text-muted text-decoration-line-through ms-2">{{ topDeal.price }} Fcfa</span>
                                    </div>
                                    <Link :href="`/product/detail/${topDeal.slug}`" class="btn btn-primary">Ajouter au Panier</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Deals / Promotions -->
    <section id="promotions_section" class="related-product-area py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-6 mx-auto text-center">
                    <h2 class="display-6 fw-bold">Occasions de la semaine</h2>
                    <p class="lead text-muted">{{ getConfig('deal_of_week', '') }}</p>
                </div>
            </div>

            <!-- With promotions -->
            <template v-if="promotedProducts.length > 0">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div v-for="item in promotedProducts" :key="item.id" class="bg-white rounded-lg shadow-sm hover:shadow transition-shadow duration-200">
                                <div class="flex items-center p-2">
                                    <div class="w-1/3 flex-shrink-0">
                                        <Link :href="`/product/detail/${item.slug}`" class="block">
                                            <img :src="item.image_url" class="w-full aspect-square object-cover rounded-md" :alt="item.name">
                                        </Link>
                                    </div>
                                    <div class="w-2/3 pl-3">
                                        <p class="fs-5 text-gray-800 mb-1">{{ item.name }}</p>
                                        <div class="flex flex-wrap items-center">
                                            <span class="text-sm font-bold text-primary">{{ Number(item.reduce_price).toLocaleString() }} F</span>
                                            <span v-if="item.reduce_price < item.price" class="text-xs text-gray-400 line-through ml-2">{{ Number(item.price).toLocaleString() }} F</span>
                                        </div>
                                        <div class="hidden sm:block mt-2">
                                            <Link :href="`/product/detail/${item.slug}`" class="w-full py-1 px-2 btn btn-primary text-white text-xs font-medium rounded-md">
                                                <i class="fas fa-shopping-cart mr-1"></i>Ajouter
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-4 mt-lg-0">
                        <div class="card border-0 shadow">
                            <img class="img-fluid rounded" src="/assets/img/category/c5.jpg" alt="Banner">
                        </div>
                    </div>
                </div>
            </template>

            <!-- No promotions -->
            <template v-else>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="bg-white rounded-lg shadow p-5 text-center">
                            <div class="mb-4"><i class="fas fa-tags fa-3x text-primary opacity-75"></i></div>
                            <h3 class="h4 mb-3">Pas de promotions en ce moment</h3>
                            <p class="text-muted mb-4">Nos meilleures offres sont temporairement indisponibles. Revenez bientôt!</p>
                            <div class="mt-4 pt-3 border-top" v-if="!$page.props.auth.isLoggedIn">
                                <p class="small mb-3">Soyez informé(e) en premier des prochaines promotions</p>
                                <form @submit.prevent="subscribeNewsletter" class="row g-2 justify-content-center">
                                    <div class="col-md-7">
                                        <input v-model="newsletterForm.email" type="email" class="form-control" :class="{ 'is-invalid': newsletterForm.errors.email }" placeholder="Votre email" required>
                                        <div v-if="newsletterForm.errors.email" class="invalid-feedback">{{ newsletterForm.errors.email }}</div>
                                    </div>
                                    <div class="col-md-auto">
                                        <button type="submit" class="btn btn-primary w-100" :disabled="newsletterForm.processing">M'alerter</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-4 mt-lg-0">
                        <div class="card border-0 shadow h-100">
                            <div class="card-body d-flex flex-column justify-content-center">
                                <h4 class="mb-3">Explorez nos catégories</h4>
                                <p class="text-muted mb-4">Découvrez notre sélection de produits à prix réguliers</p>
                                <Link href="/product/bycategory" class="btn btn-outline-primary">Voir les catégories</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>
</template>
