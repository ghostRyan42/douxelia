<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const form = useForm({
    name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/register');
}
</script>

<template>
    <Head title="Créer un compte" />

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
                                    <h2 class="mb-4 fw-bold">Déjà membre ?</h2>
                                    <p class="mb-4">Connectez-vous à votre compte pour accéder à toutes les fonctionnalités</p>
                                    <Link href="/login" class="btn btn-primary text-white btn-lg px-4 py-2 fw-bold">SE CONNECTER</Link>
                                </div>
                            </div>
                        </div>

                        <!-- Right side: form -->
                        <div class="col-md-6">
                            <div class="p-4 p-md-5">
                                <h3 class="text-center mb-4 fw-bold">CRÉER UN COMPTE</h3>

                                <form @submit.prevent="submit" novalidate>
                                    <div class="mb-3">
                                        <input type="text" v-model="form.name" :class="['form-control', form.errors.name ? 'is-invalid' : '']" placeholder="Nom" required autofocus>
                                        <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" v-model="form.last_name" :class="['form-control', form.errors.last_name ? 'is-invalid' : '']" placeholder="Prénoms" required>
                                        <div v-if="form.errors.last_name" class="invalid-feedback">{{ form.errors.last_name }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="email" v-model="form.email" :class="['form-control', form.errors.email ? 'is-invalid' : '']" placeholder="Adresse email" required>
                                        <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="password" v-model="form.password" :class="['form-control', form.errors.password ? 'is-invalid' : '']" placeholder="Mot de passe" required>
                                        <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
                                    </div>
                                    <div class="mb-4">
                                        <input type="password" v-model="form.password_confirmation" class="form-control" placeholder="Confirmer mot de passe" required>
                                    </div>
                                    <div class="mb-4">
                                        <button type="submit" class="btn btn-primary text-white w-100 py-2 fw-bold" :disabled="form.processing">S'INSCRIRE</button>
                                    </div>
                                </form>

                                <div class="d-block d-md-none text-center mt-4">
                                    <p>Déjà membre ?</p>
                                    <Link href="/login" class="btn btn-outline-secondary">SE CONNECTER</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
