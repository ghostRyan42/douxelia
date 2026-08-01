<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthCard from '@/Components/AuthCard.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    token: { type: String, required: true },
    email: { type: String, default: '' },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Nouveau mot de passe" />

    <AuthCard title="NOUVEAU MOT DE PASSE" subtitle="Choisissez un nouveau mot de passe pour votre compte.">
        <form @submit.prevent="submit">
            <div class="mb-4">
                <input
                    type="email"
                    v-model="form.email"
                    :class="['form-control', form.errors.email ? 'is-invalid' : '']"
                    placeholder="Adresse e-mail"
                    required
                >
                <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
            </div>

            <div class="mb-4">
                <input
                    type="password"
                    v-model="form.password"
                    :class="['form-control', form.errors.password ? 'is-invalid' : '']"
                    placeholder="Nouveau mot de passe"
                    required
                    autofocus
                >
                <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
            </div>

            <div class="mb-4">
                <input
                    type="password"
                    v-model="form.password_confirmation"
                    class="form-control"
                    placeholder="Confirmez le mot de passe"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100" :disabled="form.processing">
                RÉINITIALISER
            </button>
        </form>
    </AuthCard>
</template>
