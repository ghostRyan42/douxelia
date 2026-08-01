<script setup>
defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
});
</script>

<template>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="card overflow-hidden border-0 shadow-lg">
                    <div class="p-4 p-md-5">
                        <h3 class="text-center mb-2 fw-bold">{{ title }}</h3>
                        <p v-if="subtitle" class="text-center text-muted mb-4">{{ subtitle }}</p>

                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
