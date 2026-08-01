<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const today = new Date().toLocaleDateString('fr-FR');
</script>

<template>
    <Head title="Conditions générales d'utilisation">
        <meta name="description" content="Conditions générales d'utilisation de la boutique en ligne Douxelia.">
    </Head>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card overflow-hidden border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-12 position-relative bg-dark" style="height: 250px;">
                                <img src="/assets/logo/logo_douxelia.png" alt="Conditions d'utilisation" class="w-100 h-100" style="object-fit: cover; opacity: 0.6;">
                                <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                                    <h1 class="fw-bold mb-0">CONDITIONS GÉNÉRALES D'UTILISATION</h1>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="p-4 p-md-5">
                                    <!-- Table of contents -->
                                    <div class="card mb-5 border-0 shadow-sm">
                                        <div class="card-body bg-light">
                                            <h5 class="fw-bold mb-3">Table des matières</h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <ul class="list-unstyled">
                                                        <li class="mb-2"><a href="#section1" class="text-decoration-none">1. Présentation du site</a></li>
                                                        <li class="mb-2"><a href="#section2" class="text-decoration-none">2. Acceptation des CGU</a></li>
                                                        <li class="mb-2"><a href="#section3" class="text-decoration-none">3. Services proposés</a></li>
                                                        <li class="mb-2"><a href="#section4" class="text-decoration-none">4. Compte client</a></li>
                                                        <li class="mb-2"><a href="#section5" class="text-decoration-none">5. Commandes et paiements</a></li>
                                                        <li class="mb-2"><a href="#section6" class="text-decoration-none">6. Livraison</a></li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <ul class="list-unstyled">
                                                        <li class="mb-2"><a href="#section7" class="text-decoration-none">7. Droit de rétractation et retours</a></li>
                                                        <li class="mb-2"><a href="#section8" class="text-decoration-none">8. Propriété intellectuelle</a></li>
                                                        <li class="mb-2"><a href="#section9" class="text-decoration-none">9. Données personnelles</a></li>
                                                        <li class="mb-2"><a href="#section10" class="text-decoration-none">10. Responsabilité</a></li>
                                                        <li class="mb-2"><a href="#section11" class="text-decoration-none">11. Modification des CGU</a></li>
                                                        <li class="mb-2"><a href="#section12" class="text-decoration-none">12. Droit applicable</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="section1" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">1. Présentation du site</h3>
                                        <p class="text-muted">Le présent site internet, accessible à l'adresse <strong>www.douxelia.com</strong>, est édité par Douxelia, entreprise basée à Abidjan – Cocody Riviera Deux, Abobo.</p>
                                        <p class="text-muted mb-0"><strong>Contact :</strong><br>Téléphone : 0142397104<br>E-mail : douxelia@gmail.com</p>
                                    </div>

                                    <div id="section2" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">2. Acceptation des CGU</h3>
                                        <p class="text-muted mb-0">L'accès et l'utilisation du Site impliquent l'acceptation pleine et entière des présentes Conditions Générales d'Utilisation par tout utilisateur.</p>
                                    </div>

                                    <div id="section3" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">3. Services proposés</h3>
                                        <p class="text-muted">Boue company via Douxelia permet aux utilisateurs d'accéder à une plateforme de vente en ligne proposant divers produits :</p>
                                        <ul class="text-muted">
                                            <li>Cosmétiques</li>
                                            <li>Literie et ameublement</li>
                                            <li>Chaussures, baskets et streetwear</li>
                                        </ul>
                                    </div>

                                    <div id="section4" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">4. Compte client</h3>
                                        <p class="text-muted mb-0">Pour passer commande, l'utilisateur peut créer un compte personnel. Il s'engage à fournir des informations exactes, complètes et à jour.</p>
                                    </div>

                                    <div id="section5" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">5. Commandes et paiements</h3>
                                        <p class="text-muted mb-0">Les prix affichés sont en Franc CFA, toutes taxes comprises. Toute commande est définitive après validation du paiement.</p>
                                    </div>

                                    <div id="section6" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">6. Livraison</h3>
                                        <p class="text-muted mb-0">Les livraisons sont assurées sur l'ensemble du territoire ivoirien. Douxelia s'engage à respecter les délais annoncés.</p>
                                    </div>

                                    <div id="section7" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">7. Droit de rétractation et retours</h3>
                                        <p class="text-muted mb-0">L'utilisateur dispose d'un délai de 7 jours après réception pour retourner un produit non conforme ou défectueux.</p>
                                    </div>

                                    <div id="section8" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">8. Propriété intellectuelle</h3>
                                        <p class="text-muted mb-0">Tous les éléments du Site sont la propriété exclusive de Douxelia / Boue company. Toute reproduction non autorisée est interdite.</p>
                                    </div>

                                    <div id="section9" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">9. Données personnelles</h3>
                                        <p class="text-muted mb-0">Boue Company s'engage à protéger la vie privée de ses utilisateurs conformément à la réglementation en vigueur.</p>
                                    </div>

                                    <div id="section10" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">10. Responsabilité</h3>
                                        <p class="text-muted mb-0">Boue Company ne saurait être tenue responsable des dommages résultant de l'utilisation du Site.</p>
                                    </div>

                                    <div id="section11" class="mb-5">
                                        <h3 class="fw-bold text-primary mb-3">11. Modification des CGU</h3>
                                        <p class="text-muted mb-0">Boue Company se réserve le droit de modifier les présentes CGU à tout moment.</p>
                                    </div>

                                    <div id="section12">
                                        <h3 class="fw-bold text-primary mb-3">12. Droit applicable</h3>
                                        <p class="text-muted mb-0">Les présentes CGU sont soumises au droit ivoirien. Tout litige sera de la compétence des tribunaux d'Abidjan.</p>
                                    </div>

                                    <div class="text-center mt-5 pt-4 border-top">
                                        <p class="text-muted small mb-0">Dernière mise à jour : {{ today }}</p>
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
