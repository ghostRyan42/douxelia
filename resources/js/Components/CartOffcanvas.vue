<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const MODES = {
    cart: { title: 'Votre panier', url: '/cart/contents' },
    wishlist: { title: 'Vos favoris', url: '/wishlist/contents' },
};

const mode = ref('cart');
const loading = ref(false);
const failed = ref(false);
const cartItems = ref([]);
const subtotal = ref(0);
const favorites = ref([]);

const panel = ref(null);
let offcanvas = null;

const title = computed(() => MODES[mode.value].title);
const isEmpty = computed(() => (mode.value === 'cart' ? cartItems.value.length === 0 : favorites.value.length === 0));

function show(nextMode) {
    mode.value = nextMode;
    load();

    if (!offcanvas && window.bootstrap && panel.value) {
        offcanvas = new window.bootstrap.Offcanvas(panel.value);
    }
    offcanvas?.show();
}

function hide() {
    offcanvas?.hide();
}

async function load() {
    loading.value = true;
    failed.value = false;

    try {
        const { data } = await axios.get(MODES[mode.value].url);

        if (mode.value === 'cart') {
            cartItems.value = data.cartDetails ?? [];
            subtotal.value = Number(data.subtotal ?? 0);
        } else {
            favorites.value = data.favorites ?? [];
        }
    } catch (error) {
        failed.value = true;
    } finally {
        loading.value = false;
    }
}

async function updateQuantity(item, quantity) {
    if (quantity < 1) return;

    const { data } = await axios.post('/cart/update-quantity', { cart_id: item.id, quantity });
    if (data.success) {
        window.$emitter?.emit('cart:updated', data.cart_count);
        await load();
    }
}

async function removeItem(item) {
    const { data } = await axios.post('/cart/remove', { cart_id: item.id, product_id: item.product_id });
    if (data.success !== false) {
        window.$emitter?.emit('cart:updated', data.cart_count);
        await load();
    }
}

async function removeFavorite(favorite) {
    const { data } = await axios.post('/wishlist/remove', { product_id: favorite.product_id });
    if (data.success) {
        window.$emitter?.emit('wishlist:updated', data);
        await load();
    }
}

function goTo(url) {
    hide();
    router.visit(url);
}

function onDelegatedClick(event) {
    const cartTrigger = event.target.closest?.('.open-cart-sidebar');
    if (cartTrigger) {
        event.preventDefault();
        show('cart');
        return;
    }

    const wishlistTrigger = event.target.closest?.('.open-favorite-sidebar');
    if (wishlistTrigger) {
        event.preventDefault();
        show('wishlist');
    }
}

const money = (value) => `${Number(value ?? 0).toLocaleString('fr-FR')} Fcfa`;

onMounted(() => {
    document.addEventListener('click', onDelegatedClick);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', onDelegatedClick);
    offcanvas?.dispose();
    offcanvas = null;
});
</script>

<template>
    <div ref="panel" class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="cartOffcanvasLabel">{{ title }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
        </div>

        <div class="offcanvas-body p-0">
            <div class="h-100 d-flex flex-column">
                <!-- Chargement -->
                <div v-if="loading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement en cours...</p>
                </div>

                <!-- Erreur -->
                <div v-else-if="failed" class="p-4 text-center">
                    <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                    <p>Impossible de charger le contenu. Veuillez réessayer.</p>
                    <button class="btn btn-outline-primary mt-2" @click="load">
                        <i class="fas fa-sync-alt me-2"></i>Réessayer
                    </button>
                </div>

                <!-- Vide -->
                <div v-else-if="isEmpty" class="p-4 text-center my-auto">
                    <i :class="mode === 'cart' ? 'fas fa-shopping-bag' : 'far fa-heart'" class="fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-3">
                        {{ mode === 'cart' ? 'Votre panier est vide.' : "Vous n'avez pas encore de favoris." }}
                    </p>
                    <button class="btn btn-primary" @click="goTo('/product/bycategory')">Découvrir la boutique</button>
                </div>

                <!-- Panier -->
                <template v-else-if="mode === 'cart'">
                    <div class="flex-grow-1 overflow-auto">
                        <div v-for="item in cartItems" :key="item.id" class="d-flex gap-3 p-3 border-bottom">
                            <img :src="item.image" :alt="item.product_name" class="rounded" width="72" height="72" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <p class="mb-1 fw-semibold">{{ item.product_name }}</p>
                                <p class="mb-1 small text-muted">
                                    <span v-if="item.size">Taille : {{ item.size }}</span>
                                    <span v-if="item.size && item.color"> · </span>
                                    <span v-if="item.color">Couleur : {{ item.color }}</span>
                                </p>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item, item.quantity - 1)">−</button>
                                    <span>{{ item.quantity }}</span>
                                    <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item, item.quantity + 1)">+</button>
                                    <span class="ms-auto fw-bold text-primary">{{ money(item.total_price) }}</span>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-link text-danger align-self-start" @click="removeItem(item)" aria-label="Retirer">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="border-top p-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-semibold">Sous-total</span>
                            <span class="fw-bold text-primary">{{ money(subtotal) }}</span>
                        </div>
                        <button class="btn btn-outline-primary w-100 mb-2" @click="goTo('/cart/details')">Voir le panier</button>
                        <button class="btn btn-primary w-100" @click="goTo('/order/check-out')">Commander</button>
                    </div>
                </template>

                <!-- Favoris -->
                <template v-else>
                    <div class="flex-grow-1 overflow-auto">
                        <div v-for="favorite in favorites" :key="favorite.id" class="d-flex gap-3 p-3 border-bottom">
                            <img :src="favorite.image" :alt="favorite.product_name" class="rounded" width="72" height="72" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <p class="mb-1 fw-semibold">{{ favorite.product_name }}</p>
                                <p class="mb-2 fw-bold text-primary">{{ money(favorite.product_price) }}</p>
                                <button class="btn btn-sm btn-outline-primary" @click="goTo(`/product/detail/${favorite.product_slug}`)">
                                    Voir le produit
                                </button>
                            </div>
                            <button class="btn btn-sm btn-link text-danger align-self-start" @click="removeFavorite(favorite)" aria-label="Retirer">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="border-top p-3">
                        <button class="btn btn-outline-primary w-100" @click="goTo('/wishlist/details')">Voir tous mes favoris</button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>
