<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    cartDetails: Array,
    subtotal: Number,
});

const page = usePage();

function updateQuantity(itemId, action) {
    const item = props.cartDetails.find(i => i.id === itemId);
    if (!item) return;
    let newQty = action === 'increase' ? item.quantity + 1 : Math.max(1, item.quantity - 1);
    if (newQty === item.quantity) return;

    window.axios.post('/cart/updateQuantity', { cart_id: itemId, quantity: newQty })
        .then(res => {
            if (res.data.success) {
                router.reload({ only: ['cartDetails', 'subtotal'] });
                if (res.data.cart_count !== undefined) window.$emitter.emit('cart:updated', res.data.cart_count);
            }
        })
        .catch(() => window.Swal?.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Impossible de mettre à jour la quantité.', showConfirmButton: false, timer: 3000 }));
}

function removeItem(itemId) {
    window.Swal?.fire({
        title: 'Supprimer cet article ?',
        text: 'Voulez-vous vraiment retirer cet article de votre panier ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Supprimer',
        cancelButtonText: 'Annuler',
        buttonsStyling: false,
        customClass: { confirmButton: 'btn btn-danger mx-2', cancelButton: 'btn btn-outline-secondary mx-2' }
    }).then(result => {
        if (result.isConfirmed) {
            window.axios.post('/cart/remove', { cart_id: itemId })
                .then(res => {
                    if (res.data.success) {
                        router.reload({ only: ['cartDetails', 'subtotal'] });
                        if (res.data.cart_count !== undefined) window.$emitter.emit('cart:updated', res.data.cart_count);
                        window.Swal?.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Article supprimé du panier', showConfirmButton: false, timer: 3000 });
                    }
                });
        }
    });
}
</script>

<template>
    <div v-if="cartDetails.length > 0" class="container py-5">
        <h2 class="mb-4">Votre Panier</h2>
        <div class="cart-items">
            <div v-for="item in cartDetails" :key="item.id" class="cart-item p-3 border-bottom" :data-item-id="item.id">
                <div class="d-flex">
                    <div class="cart-item-img me-3">
                        <img :src="item.image" :alt="item.product_name" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <div class="cart-item-details flex-grow-1">
                        <div class="d-flex flex-column">
                            <h6 class="mb-1">{{ item.product_name }}</h6>
                            <div v-if="item.size || item.color" class="d-flex align-items-center">
                                <span v-if="item.size" class="me-2 text-muted">Taille: {{ item.size }}</span>
                                <span v-if="item.color" class="d-inline-block rounded" :style="`width: 16px; height: 16px; background-color: ${item.color}; border: 1px solid #ccc;`"></span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-primary fw-bold">{{ Number(item.product_price).toFixed(2) }} XOF</span>
                            <div class="quantity-control d-flex align-items-center">
                                <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item.id, 'decrease')"><i class="fas fa-minus"></i></button>
                                <span class="mx-2">{{ item.quantity }}</span>
                                <button class="btn btn-sm btn-outline-secondary" @click="updateQuantity(item.id, 'increase')"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total: <span class="fw-bold">{{ Number(item.total_price).toFixed(2) }} XOF</span></span>
                            <button class="btn btn-sm text-danger" @click="removeItem(item.id)"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cart-summary p-3 border-top mt-3">
            <div class="d-flex justify-content-between mb-2">
                <span>Sous-total: {{ subtotal }} Fcfa</span>
            </div>
            <div class="d-grid gap-2">
                <Link href="/product/bycategory" class="btn btn-primary"><i class="fas fa-shopping-bag me-2"></i>Continuer mes achats</Link>
                <Link href="/order/place" class="btn btn-outline-primary"><i class="fas fa-credit-card me-2"></i>Commander</Link>
            </div>
        </div>
    </div>
    <div v-else class="container py-5 text-center">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <h5>Votre panier est vide</h5>
        <p class="text-muted">Ajoutez des produits à votre panier pour les voir apparaître ici.</p>
        <Link href="/product/bycategory" class="btn btn-outline-primary mt-3"><i class="fas fa-store me-2"></i>Continuer vos achats</Link>
    </div>
</template>
