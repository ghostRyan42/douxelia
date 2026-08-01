<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    orders: Object,
    statusCounts: Object,
});

const activeTab = ref('all');
const searchInput = ref('');
const dateFilter = ref('');
const priceFilter = ref('');

const statusClasses = {
    pending: 'border-warning',
    processing: 'border-info',
    shipped: 'border-primary',
    delivered: 'border-success',
    cancelled: 'border-danger',
};

const statusBadge = {
    pending: 'bg-warning',
    processing: 'bg-info',
    shipped: 'bg-primary',
    delivered: 'bg-success',
    cancelled: 'bg-danger',
};

const statusLabels = {
    pending: 'En attente',
    processing: 'Validée',
    shipped: 'Expédiée',
    delivered: 'Livrée',
    cancelled: 'Annulée',
};

const filteredOrders = computed(() => {
    let list = props.orders.data || [];
    if (activeTab.value !== 'all') {
        list = list.filter(o => o.status === activeTab.value);
    }
    if (searchInput.value) {
        const q = searchInput.value.toLowerCase();
        list = list.filter(o => String(o.id).includes(q));
    }
    return list;
});

function formatDate(dateStr) {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
}
</script>

<template>
    <Head title="Mes commandes" />

    <!-- Banner -->
    <section class="py-5" style="background: url('/assets/img/banner/banner_order.jpg') no-repeat center center / cover; color: white; position: relative;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5);"></div>
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold mb-3">Mes Commandes</h1>
                    <p class="lead">Consultez l'historique et le statut de toutes vos commandes</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Status tabs -->
            <ul class="nav nav-tabs mb-4 bg-white" role="tablist">
                <li class="nav-item">
                    <button @click="activeTab = 'all'" :class="['nav-link', activeTab === 'all' ? 'active' : '']">Toutes les commandes</button>
                </li>
                <li class="nav-item">
                    <button @click="activeTab = 'processing'" :class="['nav-link', activeTab === 'processing' ? 'active' : '']">Validées</button>
                </li>
                <li class="nav-item">
                    <button @click="activeTab = 'shipped'" :class="['nav-link', activeTab === 'shipped' ? 'active' : '']">Expédiées</button>
                </li>
                <li class="nav-item">
                    <button @click="activeTab = 'delivered'" :class="['nav-link', activeTab === 'delivered' ? 'active' : '']">Livrées</button>
                </li>
                <li class="nav-item">
                    <button @click="activeTab = 'cancelled'" :class="['nav-link', activeTab === 'cancelled' ? 'active' : '']">Annulées</button>
                </li>
            </ul>

            <!-- Filters -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" v-model="searchInput" placeholder="Rechercher une commande...">
                        <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>

            <!-- Order list -->
            <div v-if="filteredOrders.length > 0" class="orders-list">
                <div v-for="order in filteredOrders" :key="order.id"
                    :class="['card mb-3 shadow-sm order-card', statusClasses[order.status] ?? 'border-secondary']">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="card-title">Commande #{{ order.id }}</h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="far fa-calendar-alt me-1"></i> {{ formatDate(order.created_at) }}
                                </p>
                                <span :class="['badge', statusBadge[order.status] ?? 'bg-secondary']">{{ statusLabels[order.status] ?? order.status }}</span>
                            </div>
                            <div class="col-md-3 text-md-center my-3 my-md-0">
                                <p class="mb-0 text-muted">Total</p>
                                <h5 class="fw-bold">{{ Number(order.total_price).toLocaleString() }} FCFA</h5>
                            </div>
                            <div class="col-md-3 d-flex align-items-center justify-content-md-end justify-content-start">
                                <!-- Order details modal trigger -->
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" :data-bs-target="`#orderModal${order.id}`">
                                    <i class="fas fa-eye me-1"></i> Voir détails
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-else class="text-center py-5">
                <div class="mb-4"><i class="fas fa-shopping-bag fa-4x text-muted"></i></div>
                <h3>Aucune commande trouvée</h3>
                <p class="text-muted mb-4">Vous n'avez pas encore passé de commande dans cette catégorie</p>
                <Link href="/home" class="btn btn-primary">Commencer mes achats</Link>
            </div>

            <!-- Modals for order details -->
            <template v-for="order in orders.data" :key="`modal-${order.id}`">
                <div class="modal fade" :id="`orderModal${order.id}`" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Détails de la commande #{{ order.id }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                    <thead><tr><th>Produit</th><th>Qté</th><th>Prix</th></tr></thead>
                                    <tbody>
                                        <tr v-for="item in order.order_items" :key="item.id">
                                            <td>{{ item.product?.name ?? 'Produit supprimé' }}</td>
                                            <td>{{ item.quantity }}</td>
                                            <td>{{ Number(item.price).toLocaleString() }} FCFA</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="text-end fw-bold">Total: {{ Number(order.total_price).toLocaleString() }} FCFA</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>
</template>
