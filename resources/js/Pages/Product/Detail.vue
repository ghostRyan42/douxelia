<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductDetail from '@/Components/ProductDetail.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    product: { type: Object, required: true },
});

const page = usePage();
const isLoggedIn = computed(() => Boolean(page.props.auth?.isLoggedIn));

const metaDescription = computed(() => {
    const raw = props.product?.details?.about || props.product?.description || '';
    return String(raw).replace(/<[^>]*>/g, '').slice(0, 160);
});
</script>

<template>
    <Head :title="product.name">
        <meta name="description" :content="metaDescription">
        <meta property="og:type" content="product">
        <meta property="og:title" :content="product.name">
        <meta property="og:description" :content="metaDescription">
        <meta property="og:image" :content="product.image_url">
    </Head>

    <section class="features-area py-5 pt-0">
        <div class="w-100">
            <ProductDetail :product="product" :is-logged-in="isLoggedIn" />
        </div>
    </section>
</template>
