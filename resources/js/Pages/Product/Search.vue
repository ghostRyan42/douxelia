<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({ layout: AppLayout });

const props = defineProps({
    products: Array,
    categories: Array,
    comments: Array,
    searchQuery: String,
    totalResults: Number,
});

const activeFilter = ref('all');
const searchInput = ref(props.searchQuery);

function setFilter(filter) {
    activeFilter.value = filter;
}

function submitSearch() {
    // `/search` renvoie du JSON (suggestions du header) : la page de résultats
    // complète est servie par `/search/integral`.
    router.get('/search/integral', { q: searchInput.value });
}
</script>

<template>
    <Head :title="`Recherche : ${searchQuery}`">
        <meta name="description" :content="`${totalResults} résultat(s) pour « ${searchQuery} » dans la boutique Douxelia.`">
        <meta name="robots" content="noindex, follow">
    </Head>

    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="border-b border-gray-200 pb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Résultats de recherche</h1>
                <p class="mt-2 text-sm text-gray-500">
                    {{ totalResults }} résultats trouvés pour "<span class="font-medium text-gray-900">{{ searchQuery }}</span>"
                </p>
            </div>

            <!-- Search bar -->
            <div class="mt-6 mb-8">
                <form @submit.prevent="submitSearch">
                    <div class="flex rounded-lg shadow-sm">
                        <input
                            type="text"
                            v-model="searchInput"
                            class="form-control block w-full pl-5 pr-12 py-3 border border-gray-300 rounded-l-lg"
                            placeholder="Rechercher un produit, une catégorie..."
                            autofocus
                        />
                        <button type="submit" class="px-6 bg-primary text-white rounded-r-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-3 mb-8">
                <span class="text-sm font-medium text-gray-700">Filtrer par:</span>
                <div class="flex flex-wrap gap-2">
                    <button @click="setFilter('all')" :class="['inline-flex items-center px-4 py-2 rounded-full text-sm font-medium', activeFilter === 'all' ? 'bg-primary text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800']">Tous</button>
                    <button @click="setFilter('products')" :class="['inline-flex items-center px-4 py-2 rounded-full text-sm font-medium', activeFilter === 'products' ? 'bg-primary text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800']">Produits ({{ products.length }})</button>
                    <button @click="setFilter('categories')" :class="['inline-flex items-center px-4 py-2 rounded-full text-sm font-medium', activeFilter === 'categories' ? 'bg-primary text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800']">Catégories ({{ categories.length }})</button>
                    <button @click="setFilter('comments')" :class="['inline-flex items-center px-4 py-2 rounded-full text-sm font-medium', activeFilter === 'comments' ? 'bg-primary text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800']">Commentaires ({{ comments.length }})</button>
                </div>
            </div>

            <!-- No results -->
            <div v-if="totalResults === 0" class="bg-white rounded-lg shadow-sm border border-gray-100 py-16 flex flex-col items-center justify-center text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="text-xl font-medium text-gray-900 mb-2">Aucun résultat trouvé</h2>
                <p class="text-gray-500 max-w-md mx-auto">Nous n'avons trouvé aucun résultat pour "{{ searchQuery }}".</p>
                <Link href="/home" class="mt-6 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary">Retour à l'accueil</Link>
            </div>

            <template v-else>
                <!-- Products -->
                <section v-if="(activeFilter === 'all' || activeFilter === 'products') && products.length > 0" id="products" class="mb-12">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Produits</h2>
                        <span class="text-sm text-gray-500">{{ products.length }} produits trouvés</span>
                    </div>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-8">
                        <div v-for="product in products" :key="product.id" class="group relative bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                            <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100">
                                <img :src="product.image_url" :alt="product.name" class="object-center object-cover w-full h-full">
                            </div>
                            <div class="mt-4">
                                <div class="text-xs text-primary mb-1">{{ product.category?.name ?? '' }}</div>
                                <h3 class="text-sm font-medium text-gray-900">
                                    <Link :href="`/product/detail/${product.slug}`">{{ product.name }}</Link>
                                </h3>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-primary">{{ Number(product.reduce_price).toLocaleString() }} F</p>
                                    <p v-if="product.activePromotion" class="text-xs text-gray-500 line-through">{{ Number(product.price).toLocaleString() }} F</p>
                                </div>
                            </div>
                            <p v-if="product.description" class="mt-2 text-sm text-gray-500 line-clamp-2">{{ product.description }}</p>
                        </div>
                    </div>
                </section>

                <!-- Categories -->
                <section v-if="(activeFilter === 'all' || activeFilter === 'categories') && categories.length > 0" id="categories" class="mb-12">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Catégories</h2>
                        <span class="text-sm text-gray-500">{{ categories.length }} catégories trouvées</span>
                    </div>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <Link v-for="category in categories" :key="category.id" :href="`/product/bycategory#${category.slug}`" class="flex items-center p-4 rounded-lg shadow-sm border border-gray-100 bg-white hover:shadow-md hover:border-primary transition-all duration-200">
                            <div class="flex-shrink-0 h-12 w-12 bg-primary bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-base font-medium text-gray-900">{{ category.name }}</h3>
                            </div>
                        </Link>
                    </div>
                </section>

                <!-- Comments -->
                <section v-if="(activeFilter === 'all' || activeFilter === 'comments') && comments.length > 0" id="comments" class="mb-12">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Commentaires</h2>
                        <span class="text-sm text-gray-500">{{ comments.length }} commentaires trouvés</span>
                    </div>
                    <div class="mt-6 space-y-6">
                        <div v-for="comment in comments" :key="comment.id" class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200">
                            <div class="px-4 py-5 sm:p-6">
                                <p class="mt-4 text-gray-700">{{ comment.comment }}</p>
                                <div class="mt-4 flex items-center justify-between">
                                    <Link v-if="comment.products" :href="`/product/detail/${comment.products.slug}`" class="text-sm text-primary hover:underline">Voir le produit</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </template>
        </div>
    </div>
</template>
