<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    favorites: Array,
});

function removeFromWishlist(productId) {
    window.Swal?.fire({
        title: 'Retirer des favoris ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Retirer',
        cancelButtonText: 'Annuler',
        buttonsStyling: false,
        customClass: { confirmButton: 'btn btn-danger mx-2', cancelButton: 'btn btn-outline-secondary mx-2' }
    }).then(result => {
        if (result.isConfirmed) {
            window.axios.post('/wishlist/remove', { product_id: productId })
                .then(res => {
                    if (res.data.success) {
                        router.reload({ only: ['favorites'] });
                        if (res.data.wishlist_count !== undefined) window.$emitter.emit('wishlist:updated', res.data.wishlist_count);
                        window.Swal?.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Produit retiré des favoris', showConfirmButton: false, timer: 2000 });
                    }
                });
        }
    });
}

function addToCart(productId) {
    window.axios.post('/cart/add', { product_id: productId, quantity: 1 })
        .then(res => {
            if (res.data.success) {
                if (res.data.cart_count !== undefined) window.$emitter.emit('cart:updated', res.data.cart_count);
                window.Swal?.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Produit ajouté au panier', showConfirmButton: false, timer: 2000 });
            }
        })
        .catch(() => window.Swal?.fire({ toast: true, position: 'top-end', icon: 'error', title: "Impossible d'ajouter au panier", showConfirmButton: false, timer: 2000 }));
}
</script>

<template>
    <Head title="Mes favoris" />

    <div class="container py-5">
        <h2 class="mb-4">Mes Favoris</h2>

        <div v-if="favorites.length > 0" class="row g-3">
            <div v-for="item in favorites" :key="item.id" class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img :src="item.image" :alt="item.product_name" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">{{ item.product_name }}</h6>
                        <p class="text-primary fw-bold">{{ Number(item.product_price).toFixed(2) }} XOF</p>
                        <div class="d-grid gap-2">
                            <button class="btn btn-sm btn-primary" @click="addToCart(item.product_id)">
                                <i class="fas fa-cart-plus me-1"></i>Ajouter au panier
                            </button>
                            <button class="btn btn-sm btn-outline-danger" @click="removeFromWishlist(item.product_id)">
                                <i class="fas fa-heart-broken me-1"></i>Retirer des favoris
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="text-center py-5">
            <i class="fas fa-heart-broken fa-3x text-muted mb-3"></i>
            <h5>Aucun favori</h5>
            <p class="text-muted">Ajoutez des produits à vos favoris pour les voir apparaître ici.</p>
            <a href="/product/bycategory" class="btn btn-outline-primary mt-3">
                <i class="fas fa-store me-2"></i>Parcourir les produits
            </a>
        </div>
    </div>
</template>
