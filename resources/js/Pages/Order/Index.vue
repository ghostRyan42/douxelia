<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    cartDetails: { type: Array, default: () => [] },
    subtotal: { type: Number, default: 0 },
    user: { type: Object, default: null },
});

const SHIPPING_FEE = 1500;

const COMMUNES = [
    'Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Plateau', 'Koumassi',
    'Marcory', 'Port-Bouët', 'Treichville', 'Yopougon', 'Songon', 'Bingerville',
];

const total = computed(() => Number(props.subtotal) + SHIPPING_FEE);

const form = useForm({
    coupon_code: '',
    last_name: props.user?.last_name ?? '',
    name: props.user?.name ?? '',
    company_name: props.user?.details?.company_name ?? '',
    phone: props.user?.details?.phone ?? '',
    email: props.user?.email ?? '',
    country: "Côte d'Ivoire",
    city: 'Abidjan',
    commune: props.user?.details?.address_line2 ?? '',
    address_line1: props.user?.details?.address_line1 ?? '',
    order_notes: props.user?.details?.order_notes ?? '',
    total_amount: total.value,
    paymentMethod: 'cash_on_delivery',
    terms_accepted: false,
});

function submit() {
    form.total_amount = total.value;
    form.post('/order/storeClient');
}
</script>

<template>
    <Head title="Validation de commande" />

    <section class="py-5 pt-0 bg-light">
        <section class="banner-area organic-breadcrumb bg-light mb-4">
            <div class="w-100 position-relative" style="height: 300px;">
                <img src="/assets/img/banner/banner_billing.jpg" alt="Bannière facturation" class="w-100 h-100 object-fit-fill rounded shadow-sm position-absolute top-0 start-0 z-0">
                <div class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end h-100 position-relative z-1">
                    <div class="col-first text-white p-4">
                        <h1 class="display-4 mb-3">Validation de commande</h1>
                        <nav class="d-flex align-items-center">
                            <Link href="/home" class="text-white text-decoration-none">Accueil<span class="mx-2">></span></Link>
                            <Link href="/product/bycategory" class="text-white text-decoration-none">Boutique<span class="mx-2">></span></Link>
                            <Link href="/cart/details" class="text-white text-decoration-none">Panier<span class="mx-2">></span></Link>
                            <a class="text-white text-decoration-none">Validation</a>
                        </nav>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">
            <form @submit.prevent="submit" id="form">

                <!-- Coupon -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-5 fs-6">
                                <p class="mb-md-0 text-primary">Vous avez un coupon ? <a href="#" class="text-decoration-none">Cliquez ici pour saisir votre code</a></p>
                            </div>
                            <div class="col-md-5 mt-3 mt-md-0">
                                <input type="text" v-model="form.coupon_code" class="form-control form-control-lg" placeholder="Entrez votre code coupon">
                            </div>
                            <div class="col-md-2 mt-3 mt-md-0">
                                <button type="button" class="btn btn-primary text-white w-100 py-2">APPLIQUER</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Billing Details -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h3 class="mb-0 py-2 text-secondary">Détails utilisateurs</h3>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Prénom <span class="text-danger">*</span></label>
                                        <input name="last_name" type="text" v-model="form.last_name" :class="['form-control', form.errors.last_name ? 'is-invalid' : '']" required>
                                        <div v-if="form.errors.last_name" class="invalid-feedback">{{ form.errors.last_name }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nom <span class="text-danger">*</span></label>
                                        <input name="name" type="text" v-model="form.name" :class="['form-control', form.errors.name ? 'is-invalid' : '']" required>
                                        <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Nom de l'entreprise</label>
                                        <input name="company_name" type="text" v-model="form.company_name" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Numéro de téléphone <span class="text-danger">*</span></label>
                                        <input name="phone" type="tel" v-model="form.phone" :class="['form-control', form.errors.phone ? 'is-invalid' : '']" required>
                                        <div v-if="form.errors.phone" class="invalid-feedback">{{ form.errors.phone }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Adresse e-mail <span class="text-danger">*</span></label>
                                        <input type="email" name="email" v-model="form.email" class="form-control" required readonly>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Pays</label>
                                        <select class="form-select" disabled><option selected>Côte d'Ivoire</option></select>
                                        
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Ville <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="city" v-model="form.city" required readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Commune</label>
                                        <select name="commune" v-model="form.commune" class="form-select">
                                            <option value="">Sélectionnez une commune</option>
                                            <option v-for="commune in COMMUNES" :key="commune" :value="commune">{{ commune }}</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Adresse<span class="text-danger">*</span></label>
                                        <input type="text" name="address_line1" v-model="form.address_line1" :class="['form-control', form.errors.address_line1 ? 'is-invalid' : '']" required>
                                        <div v-if="form.errors.address_line1" class="invalid-feedback">{{ form.errors.address_line1 }}</div>
                                    </div>
                                </div>
                                <hr class="my-4">
                                <h4 class="mb-3 text-secondary">Détails de livraison</h4>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Notes de commande</label>
                                    <textarea class="form-control" name="order_notes" v-model="form.order_notes" rows="3" placeholder="Notes concernant votre commande"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h3 class="mb-0 py-2">Votre Commande</h3>
                            </div>
                            <div class="card-body">
                                <ul class="list-group mb-3">
                                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                        <strong>Produit</strong><strong>Total</strong>
                                    </li>
                                    <li v-for="item in cartDetails" :key="item.id" class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>{{ item.product_name }} <span class="badge bg-secondary rounded-pill ms-2">x {{ item.quantity }}</span></div>
                                        <span>{{ item.total_price }} FCFA</span>
                                    </li>
                                </ul>
                                <ul class="list-group mb-4">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">Sous-total<span>{{ subtotal }}</span></li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">Livraison<span>Tarif fixe: {{ SHIPPING_FEE.toLocaleString('fr-FR') }} FCFA</span></li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">Total<span class="text-primary">{{ total.toLocaleString('fr-FR') }} FCFA</span></li>
                                </ul>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input class="form-check-input" value="cash_on_delivery" type="radio" v-model="form.paymentMethod" name="paymentMethod" id="checkPayment">
                                            <label class="form-check-label fw-bold" for="checkPayment">Paiement en espèce</label>
                                        </div>
                                        <p class="mt-2 mb-0 small text-muted">Vous allez payez directement à la livraison.</p>
                                    </div>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="termsConditions" name="terms_accepted" v-model="form.terms_accepted" required>
                                    <label class="form-check-label" for="termsConditions">
                                        J'ai lu et j'accepte les <a href="/conditionsGenerales" class="text-decoration-none">conditions générales*</a>
                                    </label>
                                </div>
                                <button type="submit" :disabled="!form.terms_accepted || form.processing" class="btn btn-primary w-100 btn-lg py-3">VALIDER LA COMMANDE</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</template>

<style scoped>
.breadcrumb-banner {
    background-size: cover;
    background-position: center;
    border-radius: 8px;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.breadcrumb-banner::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(0,0,0,0.4));
    z-index: 1;
}
.breadcrumb-banner .col-first {
    position: relative;
    z-index: 2;
}
</style>
