<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import AppHeader from '@/Components/Header.vue';
import AppFooter from '@/Components/Footer.vue';
import CartOffcanvas from '@/Components/CartOffcanvas.vue';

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

        <div>
            <!-- Header -->
            <AppHeader
                :is-loged-in="auth.isLoggedIn"
                :notifications="auth.notifications || []"
            />

            <main class="py-4 my-auto pt-0">
                <!-- Email verification alert -->
                <div
                    v-if="auth.isLoggedIn && auth.user && !auth.user.email_verified_at"
                    class="alert email-verification-alert alert-warning text-center mb-0"
                >
                    ⚠️ Veuillez <Link href="/email/verify">vérifier votre adresse email</Link> pour accéder à toutes les fonctionnalités.
                </div>

                <!-- Page slot -->
                <slot />

                <!-- Footer -->
                <AppFooter :auth="auth" />
            </main>

            <!-- Panier / favoris (panneau latéral) -->
            <CartOffcanvas v-if="auth.isLoggedIn" />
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
