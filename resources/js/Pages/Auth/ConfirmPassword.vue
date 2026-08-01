<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthCard from '@/Components/AuthCard.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const form = useForm({ password: '' });

function submit() {
    form.post('/user/confirm-password', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Confirmation du mot de passe" />

    <AuthCard
        title="CONFIRMEZ VOTRE MOT DE PASSE"
        subtitle="Cette zone est sécurisée : merci de confirmer votre mot de passe pour continuer."
    >
        <form @submit.prevent="submit">
            <div class="mb-4">
                <input
                    type="password"
                    v-model="form.password"
                    :class="['form-control', form.errors.password ? 'is-invalid' : '']"
                    placeholder="Mot de passe"
                    required
                    autofocus
                >
                <div v-if="form.errors.password" class="invalid-feedback">{{ form.errors.password }}</div>
            </div>

            <button type="submit" class="btn btn-primary w-100" :disabled="form.processing">
                CONFIRMER
            </button>
        </form>
    </AuthCard>
</template>
