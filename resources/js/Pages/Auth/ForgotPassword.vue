<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthCard from '@/Components/AuthCard.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

defineProps({
    status: { type: String, default: null },
});

const form = useForm({ email: '' });

function submit() {
    form.post('/forgot-password');
}
</script>

<template>
    <Head title="Mot de passe oublié" />

    <AuthCard
        title="MOT DE PASSE OUBLIÉ"
        subtitle="Indiquez votre adresse e-mail : nous vous enverrons un lien de réinitialisation."
    >
        <div v-if="status" class="alert alert-success">{{ status }}</div>

        <form @submit.prevent="submit">
            <div class="mb-4">
                <input
                    type="email"
                    v-model="form.email"
                    :class="['form-control', form.errors.email ? 'is-invalid' : '']"
                    placeholder="Adresse e-mail"
                    required
                    autofocus
                >
                <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3" :disabled="form.processing">
                ENVOYER LE LIEN
            </button>

            <div class="text-center">
                <Link href="/login" class="text-secondary">Retour à la connexion</Link>
            </div>
        </form>
    </AuthCard>
</template>
