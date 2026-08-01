<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCatalogue from '@/Components/ProductCatalogue.vue';

defineOptions({ layout: AppLayout });

defineProps({
    categories: { type: Array, default: () => [] },
    filters: { type: Array, default: () => [] },
});

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.isLoggedIn));
</script>

<template>
    <Head title="Boutique">
        <meta name="description" content="Parcourez toutes les catégories et tous les articles de la boutique Douxelia.">
    </Head>

    <section class="features-area py-5 pt-0">
        <div class="w-100">
            <ProductCatalogue
                :categories="categories"
                :filters="filters"
                :is-logged-in="isLoggedIn"
            />
        </div>
    </section>
</template>
