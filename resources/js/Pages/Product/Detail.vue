<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePage } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    product: Object,
});

const page = usePage();
</script>

<template>
    <section class="features-area py-5 pt-0">
        <div class="w-100">
            <product-single
                :product="JSON.stringify(product)"
                :is-logged-in="JSON.stringify($page.props.auth.isLoggedIn)"
            ></product-single>
        </div>
    </section>
</template>
