<script setup>
import { ref, nextTick } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthCard from '@/Components/AuthCard.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const useRecoveryCode = ref(false);
const codeInput = ref(null);
const recoveryInput = ref(null);

const form = useForm({
    code: '',
    recovery_code: '',
});

async function toggleRecovery() {
    useRecoveryCode.value = !useRecoveryCode.value;
    await nextTick();

    if (useRecoveryCode.value) {
        form.code = '';
        recoveryInput.value?.focus();
    } else {
        form.recovery_code = '';
        codeInput.value?.focus();
    }
}

function submit() {
    form.post('/two-factor-challenge');
}
</script>

<template>
    <Head title="Double authentification" />

    <AuthCard
        title="DOUBLE AUTHENTIFICATION"
        :subtitle="useRecoveryCode
            ? 'Saisissez l\'un de vos codes de récupération.'
            : 'Saisissez le code affiché par votre application d\'authentification.'"
    >
        <form @submit.prevent="submit">
            <div v-if="!useRecoveryCode" class="mb-4">
                <input
                    ref="codeInput"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    v-model="form.code"
                    :class="['form-control', form.errors.code ? 'is-invalid' : '']"
                    placeholder="Code à 6 chiffres"
                    autofocus
                >
                <div v-if="form.errors.code" class="invalid-feedback">{{ form.errors.code }}</div>
            </div>

            <div v-else class="mb-4">
                <input
                    ref="recoveryInput"
                    type="text"
                    autocomplete="one-time-code"
                    v-model="form.recovery_code"
                    :class="['form-control', form.errors.recovery_code ? 'is-invalid' : '']"
                    placeholder="Code de récupération"
                >
                <div v-if="form.errors.recovery_code" class="invalid-feedback">{{ form.errors.recovery_code }}</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3" :disabled="form.processing">
                VALIDER
            </button>

            <div class="text-center">
                <button type="button" class="btn btn-link text-secondary" @click="toggleRecovery">
                    {{ useRecoveryCode ? 'Utiliser un code d\'authentification' : 'Utiliser un code de récupération' }}
                </button>
            </div>
        </form>
    </AuthCard>
</template>
