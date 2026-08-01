<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });
</script>

<template>
    <Head title="Qui sommes-nous">
        <meta name="description" content="Découvrez l'histoire, les valeurs et l'équipe de Douxelia Boutique.">
    </Head>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card overflow-hidden border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-12 position-relative bg-dark" style="height: 300px;">
                                <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                                    <h1 class="fw-bold mb-0">QUI SOMMES-NOUS</h1>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="p-4 p-md-5">
                                    <div class="row mb-5">
                                        <div class="col-md-6 mb-4 mb-md-0">
                                            <h3 class="fw-bold text-primary mb-4">Notre Histoire</h3>
                                            <p class="text-muted">Fondée à Abidjan, Douxelia est une marque de Boue Company spécialisée dans la distribution de produits cosmétiques, de literie, d'ameublement, de chaussures, de baskets et de vêtements streetwear de qualité.</p>
                                            <p class="text-muted">Notre mission est simple : vous offrir des produits de qualité qui allient confort, style et durabilité, le tout à des prix accessibles et avec un service client irréprochable.</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h3 class="fw-bold text-primary mb-4">Notre Vision</h3>
                                            <p class="text-muted">Nous aspirons à devenir la référence en Côte d'Ivoire dans nos domaines d'activité en proposant une expérience d'achat en ligne fluide et sécurisée.</p>
                                            <p class="text-muted">Chez Douxelia, nous croyons que chaque client mérite le meilleur, c'est pourquoi nous sélectionnons rigoureusement chaque produit proposé sur notre plateforme.</p>
                                        </div>
                                    </div>

                                    <div class="row mb-5">
                                        <div class="col-12">
                                            <h3 class="fw-bold text-primary mb-4">Nos Valeurs</h3>
                                            <div class="row g-4">
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-medal fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Qualité</h5>
                                                            <p class="text-muted mb-0">Nous nous engageons à proposer uniquement des produits qui répondent à nos standards de qualité élevés.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-handshake fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Confiance</h5>
                                                            <p class="text-muted mb-0">La transparence et l'honnêteté sont au cœur de notre relation avec nos clients.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="card h-100 border-0 shadow-sm">
                                                        <div class="card-body text-center p-4">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                                                <i class="fas fa-heart fa-2x"></i>
                                                            </div>
                                                            <h5 class="fw-bold">Passion</h5>
                                                            <p class="text-muted mb-0">Nous sommes passionnés par ce que nous faisons et cela se reflète dans chaque aspect de notre service.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact section -->
                                    <div class="row mb-5">
                                        <div class="col-12">
                                            <h3 class="fw-bold text-primary mb-4">Nous Contacter</h3>
                                            <div class="row g-4">
                                                <div class="col-md-4">
                                                    <div class="d-flex">
                                                        <div class="icon me-3 text-primary"><i class="fas fa-map-marker-alt fa-2x"></i></div>
                                                        <div>
                                                            <h6 class="fw-bold">Adresse</h6>
                                                            <p class="text-muted mb-0">Abidjan – Cocody Riviera Deux, Anono</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex">
                                                        <div class="icon me-3 text-primary"><i class="fas fa-phone-alt fa-2x"></i></div>
                                                        <div>
                                                            <h6 class="fw-bold">Téléphone</h6>
                                                            <p class="text-muted mb-0"><a href="tel:0142397104" class="text-reset">0142397104</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex">
                                                        <div class="icon me-3 text-primary"><i class="fas fa-envelope fa-2x"></i></div>
                                                        <div>
                                                            <h6 class="fw-bold">Email</h6>
                                                            <p class="text-muted mb-0"><a href="mailto:douxelia@gmail.com" class="text-reset">douxelia@gmail.com</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
