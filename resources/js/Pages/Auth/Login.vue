<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    errors: Object,
    siteConfig: Object,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login');
}
</script>

<template>
    <Head title="Connexion" />

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card overflow-hidden border-0 shadow-lg">
                    <div class="row g-0">
                        <!-- Left side -->
                        <div class="col-md-6 bg-dark d-none d-md-block position-relative">
                            <div class="h-100 d-flex align-items-center justify-content-center overflow-hidden" style="min-height: 500px;">
                                <img src="/assets/img/douxelia_login.jpg" alt="Background" class="position-absolute w-100 h-100" style="object-fit: cover; opacity: 0.5; top: 0; left: 0;">
                                <div class="text-center text-white p-4 position-relative" style="z-index: 1;">
                                    <h2 class="mb-4 fw-bold">Nouveau sur notre site ?</h2>
                                    <p class="mb-4">{{ siteConfig?.connexion_msg ?? 'Créez votre compte pour profiter de toutes nos offres.' }}</p>
                                    <Link href="/register" class="btn btn-primary btn-lg px-4 py-2 fw-bold">CRÉER UN COMPTE</Link>
                                </div>
                            </div>
                        </div>

                        <!-- Right side: form -->
                        <div class="col-md-6">
                            <div class="p-4 p-md-5">
                                <h3 class="text-center mb-4 fw-bold">CONNECTEZ-VOUS</h3>

                                <form @submit.prevent="submit">
                                    <div class="mb-4">
                                        <input type="email" v-model="form.email" :class="['form-control', form.errors.email ? 'is-invalid' : '']" placeholder="Adresse e-mail" required autofocus>
                                        <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <input type="password" v-model="form.password" :class="['form-control', form.errors.password ? 'is-invalid' : '']" placeholder="Mot de passe" required>
                                        <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" v-model="form.remember" id="remember">
                                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <button type="submit" class="btn btn-primary w-100" :disabled="form.processing">CONNEXION</button>
                                    </div>
                                    <div class="text-center">
                                        <Link href="/forgot-password" class="text-secondary">Mot de passe oublié ?</Link>
                                    </div>
                                </form>

                                <div class="d-block d-md-none text-center mt-4">
                                    <p>Nouveau sur notre site ?</p>
                                    <Link href="/register" class="btn btn-outline-secondary">CRÉER UN COMPTE</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
