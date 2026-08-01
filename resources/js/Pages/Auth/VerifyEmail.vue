<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const page = usePage();
const flash = page.props.flash;

const form = useForm({});

function resend() {
    form.post('/email/verification-notification');
}
</script>

<template>
    <Head title="Vérification de l'e-mail" />

    <div class="container d-flex align-items-center justify-content-center min-vh-75 py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary bg-gradient text-white py-4 px-4">
                        <h4 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-shield-check me-2"></i>
                            Vérification d'e-mail
                        </h4>
                    </div>

                    <div class="card-body p-5">
                        <div v-if="flash?.message" class="alert alert-success d-flex align-items-center border-0 shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                            <div>{{ flash.message }}</div>
                        </div>

                        <div class="text-center mb-5">
                            <div class="display-6 text-primary mb-3"><i class="bi bi-envelope-check"></i></div>
                            <h5 class="fw-bold mb-3">Un dernier pas avant de commencer</h5>
                            <p class="text-muted">
                                Nous avons envoyé un e-mail de vérification à votre adresse.
                                Veuillez cliquer sur le lien dans cet e-mail pour activer votre compte.
                            </p>
                        </div>

                        <div class="alert alert-light border bg-light bg-opacity-50 rounded-3 p-4 mb-4">
                            <div class="d-flex">
                                <div class="me-3">
                                    <span class="badge bg-info rounded-circle p-3"><i class="bi bi-info-lg"></i></span>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-2">Vous n'avez pas reçu l'e-mail ?</h6>
                                    <p class="mb-0 small">Vérifiez vos dossiers spam ou demandez un nouveau lien ci-dessous.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button @click="resend" :disabled="form.processing" class="btn btn-primary btn-lg fw-bold shadow-sm w-100 py-3">
                                <i class="bi bi-send me-2"></i>Envoyer un nouveau lien de vérification
                            </button>
                        </div>
                    </div>

                    <div class="card-footer bg-light py-4 text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <i class="bi bi-clock text-secondary me-2"></i>
                            <span class="text-muted small">Le lien expire après 24 heures</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
