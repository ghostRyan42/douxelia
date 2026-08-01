<script setup>
import { Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    auth: Object,
});

const newsletterForm = useForm({ email: '' });

function subscribeNewsletter() {
    newsletterForm.post('/newsletter/subscribe', {
        preserveScroll: true,
        onSuccess: () => newsletterForm.reset('email'),
    });
}

function logout() {
    // Inertia ajoute le jeton CSRF depuis le cookie XSRF-TOKEN.
    router.post('/logout');
}
</script>

<template>
    <footer class="footer-area bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Logo et à propos -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <div class="mb-4 bg-white rounded" style="width: fit-content;">
                            <img src="/assets/logo/logo_douxelia.png" alt="Douxelia" class="img-fluid" style="max-height: 60px;">
                        </div>
                        <p class="text-light-50 mb-4">
                            Fondée à Abidjan, Douxelia est une marque de Boue Company spécialisée dans la distribution de produits de qualité et au style unique.
                        </p>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/share/16LE7WxSNC/" target="_blank" class="social-icon me-3">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Liens rapides -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title position-relative mb-4">Liens rapides</h4>
                        <div class="row">
                            <div class="col-6">
                                <ul class="footer-links list-unstyled">
                                    <li class="mb-2"><Link href="/home">Accueil</Link></li>
                                    <li class="mb-2"><Link href="/product/bycategory">Boutique</Link></li>
                                    <li class="mb-2"><Link href="/aboutUs">À propos</Link></li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="footer-links list-unstyled">
                                    <li class="mb-2"><Link href="/conditionsGenerales">CGU</Link></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Newsletter ou Mon compte -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <!-- Guest: Newsletter -->
                        <template v-if="!auth.isLoggedIn">
                            <h4 class="footer-title position-relative mb-4">Newsletter</h4>
                            <p class="text-light-50 mb-3">Recevez nos offres exclusives et nos dernières nouveautés</p>
                            <form @submit.prevent="subscribeNewsletter" class="newsletter-form mb-3">
                                <div class="input-group">
                                    <input type="email" v-model="newsletterForm.email" :class="['form-control bg-dark text-white border-secondary', newsletterForm.errors.email ? 'is-invalid' : '']" placeholder="Votre email" required>
                                    <button class="btn btn-primary" type="submit" :disabled="newsletterForm.processing">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                    <div v-if="newsletterForm.errors.email" class="invalid-feedback">{{ newsletterForm.errors.email }}</div>
                                </div>
                                <div class="form-text text-light-50 small mt-2">
                                    Nous respectons votre vie privée. Désabonnement à tout moment.
                                </div>
                            </form>
                        </template>

                        <!-- Auth: Mon compte -->
                        <template v-else>
                            <h4 class="footer-title position-relative mb-4">Mon compte</h4>
                            <ul class="footer-links list-unstyled">
                                <li class="mb-2"><a class="cursor-pointer open-cart-sidebar" style="cursor:pointer;">Panier</a></li>
                                <li class="mb-2"><Link href="/order/list">Mes commandes</Link></li>
                                <li class="mb-2"><a class="cursor-pointer open-favorite-sidebar" style="cursor:pointer;">Ma liste de souhaits</a></li>
                                <li class="mb-2">
                                    <a style="cursor:pointer;" @click.prevent="logout">Déconnexion</a>
                                </li>
                            </ul>
                        </template>
                    </div>
                </div>

                <!-- Coordonnées -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title position-relative mb-4">Nous contacter</h4>
                        <div class="contact-info">
                            <div class="d-flex mb-3">
                                <div class="icon me-3"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="text text-light-50">Abidjan – Cocody Riviera Deux, Anono</div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="icon me-3"><i class="fas fa-phone-alt"></i></div>
                                <div class="text text-light-50">
                                    <a href="tel:0142397104" class="text-reset">0142397104</a>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="icon me-3"><i class="fas fa-envelope"></i></div>
                                <div class="text text-light-50">
                                    <a href="mailto:douxelia@gmail.com" class="text-reset">douxelia@gmail.com</a>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="icon me-3"><i class="fas fa-clock"></i></div>
                                <div class="text text-light-50">Lun-Sam: 9h - 18h</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer bottom -->
            <hr class="border-secondary mt-5">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-light-50 mb-0">© {{ new Date().getFullYear() }} Douxelia. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>
</template>
