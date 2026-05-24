<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import AppFooter from '@/Components/Footer.vue';

const page = usePage();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);

const preloaderVisible = ref(true);

onMounted(() => {
    setTimeout(() => {
        preloaderVisible.value = false;
    }, 600);
    showFlashMessages(flash.value);
});

watch(flash, (newFlash) => {
    if (newFlash) showFlashMessages(newFlash);
}, { deep: true });

function showFlashMessages(flashData) {
    if (!window.Swal || !flashData) return;
    if (flashData.success) {
        window.Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: flashData.success, showConfirmButton: false, timer: 5000 });
    }
    if (flashData.error) {
        window.Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: flashData.error, showConfirmButton: false, timer: 3000 });
    }
    if (flashData.warning) {
        window.Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: flashData.warning, showConfirmButton: false, timer: 5000 });
    }
    if (flashData.message) {
        window.Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: flashData.message, showConfirmButton: false, timer: 5000 });
    }
}
</script>

<template>
    <div>
        <!-- Preloader -->
        <div class="preloader" v-show="preloaderVisible">
            <l-bouncy size="45" speed="1.95" color="#0d6efd"></l-bouncy>
        </div>

        <div id="app">
            <!-- Header -->
            <header-component-2
                v-if="auth.isLoggedIn"
                :notifications="JSON.stringify(auth.notifications)"
                :is-loged-in="JSON.stringify(true)"
            ></header-component-2>
            <header-component-2 v-else></header-component-2>

            <main class="py-4 my-auto pt-0">
                <!-- Email verification alert -->
                <div
                    v-if="auth.isLoggedIn && auth.user && !auth.user.email_verified_at"
                    class="alert email-verification-alert alert-warning text-center mb-0"
                >
                    ⚠️ Veuillez <a href="/email/verify">vérifier votre adresse email</a> pour accéder à toutes les fonctionnalités.
                </div>

                <!-- Page slot -->
                <slot />

                <!-- Footer -->
                <AppFooter :auth="auth" />
            </main>

            <!-- Cart Offcanvas -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title" id="cartOffcanvasLabel"></h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <div id="cart-content" class="h-100 d-flex flex-column">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
</style>
