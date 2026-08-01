<template>
  <div class="shop-category container-fluid px-0">
    <!-- Banner Area -->
    <section class="banner-area organic-breadcrumb bg-light mb-4">
      <div class="w-100">
        <div 
          :style="{backgroundImage: currentBannerImg}"  
          class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end rounded shadow-sm"
        >
          <div class="col-first text-white p-4">
            <h1 class="display-4 mb-3">{{ currentBannerText }}</h1>
            <nav class="d-flex align-items-center">
              <a href="/home" class="text-white text-decoration-none">Home<span class="mx-2">></span></a>
              <a href="/product/bycategory" class="text-white text-decoration-none">Shop<span class="mx-2">></span></a>
              <a class="text-white text-decoration-none">{{ seletedCateg != null ? seletedCateg.name : 'Tout les produits' }}</a>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <div class="container container-fluid px-4">
      <div class="row">
        <!-- Sidebar mobile toggle button -->
        <button 
          @click="toggleSidebar" 
          class="mobile-filter-toggle d-md-none"
          aria-label="Toggle filters"
        >
          <i class="fas fa-sliders-h"></i>
        </button>

        <!-- Sidebar backdrop for mobile -->
        <div 
          @click="toggleSidebar" 
          class="sidebar-backdrop" 
          :class="{ 'active': isSidebarOpen }"
        ></div>

        <!-- Sidebar Categories -->
        <div 
          class="col-xl-3 col-lg-4 col-md-5 mb-4 sidebar-wrapper d-md-block" 
          :class="{ 'active': isSidebarOpen }"
        >
          <!-- Sidebar header for mobile -->
          <div class="sidebar-header d-md-none">
            <h5 class="mb-0">Filtres</h5>
            <button @click="toggleSidebar" class="sidebar-close" aria-label="Close filters">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <!-- Categories Filter -->
          <div class="card sidebar-categories shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Parcourir les catégories</h5>
            </div>
            <ul class="list-group list-group-flush">
              <li 
                :class="{'list-group-item':true, 'active' : seletedCateg == null}"
              >
                <a 
                  class="text-decoration-none d-flex justify-content-between align-items-center"
                  @click.prevent="updateSelectedCategory(null)"
                >
                  Tout
                  <span class="badge bg-secondary rounded-pill">
                    {{ allProducts.length }}
                  </span>
                </a>
              </li>
              <li 
                v-for="category in categories" 
                :key="category.id" 
                :class="{'list-group-item':true, 'active' : seletedCateg != null && seletedCateg.id == category.id}"
              >
                <a 
                  href=""
                  class="text-decoration-none d-flex justify-content-between align-items-center"
                  @click.prevent="updateSelectedCategory(category.slug)"
                >
                  {{ category.name }}
                  <span class="badge bg-secondary rounded-pill">
                    {{ category.products ? category.products.length : 0 }}
                  </span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Product Filters (configurés côté admin) -->
          <div v-if="filters.length" class="card sidebar-filter mt-4 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Filtres de produits</h5>
              <button
                v-if="hasActiveFilters"
                @click="resetFilters"
                class="btn btn-sm btn-light"
                type="button"
              >
                Effacer
              </button>
            </div>
            <div class="card-body">
              <div v-for="filter in filters" :key="filter.key" class="mb-4">
                <h6 class="card-subtitle mb-2 text-muted">{{ filter.label }}</h6>

                <!-- Liste de valeurs (couleur, taille, disponibilité, statut, personnalisé) -->
                <template v-if="filter.type === 'options'">
                  <div
                    class="form-check"
                    v-for="option in filter.options"
                    :key="`${filter.key}-${option.value}`"
                  >
                    <input
                      class="form-check-input"
                      :type="filter.multiple ? 'checkbox' : 'radio'"
                      :id="`${filter.key}-${option.value}`"
                      :name="filter.key"
                      :value="option.value"
                      :checked="isOptionSelected(filter, option.value)"
                      @change="toggleOption(filter, option.value)"
                    >
                    <label class="form-check-label" :for="`${filter.key}-${option.value}`">
                      {{ option.label }}
                      <small v-if="option.count !== null && option.count !== undefined" class="text-muted">({{ option.count }})</small>
                    </label>
                  </div>
                </template>

                <!-- Note minimale -->
                <template v-else-if="filter.type === 'rating'">
                  <div
                    class="form-check"
                    v-for="option in filter.options"
                    :key="`${filter.key}-${option.value}`"
                  >
                    <input
                      class="form-check-input"
                      type="radio"
                      :id="`${filter.key}-${option.value}`"
                      :name="filter.key"
                      :value="option.value"
                      :checked="isOptionSelected(filter, option.value)"
                      @change="toggleOption(filter, option.value)"
                    >
                    <label class="form-check-label" :for="`${filter.key}-${option.value}`">
                      {{ option.label }}
                      <small v-if="option.count !== null && option.count !== undefined" class="text-muted">({{ option.count }})</small>
                    </label>
                  </div>
                </template>

                <!-- Interrupteur (promotions) -->
                <div v-else-if="filter.type === 'toggle'" class="form-check form-switch">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    :id="filter.key"
                    :checked="activeFilters[filter.key] === true"
                    @change="toggleSwitch(filter)"
                  >
                  <label class="form-check-label" :for="filter.key">
                    Uniquement les articles en promotion
                    <small v-if="filter.count" class="text-muted">({{ filter.count }})</small>
                  </label>
                </div>

                <!-- Fourchette de prix -->
                <template v-else-if="filter.type === 'range'">
                  <input
                    type="range"
                    class="form-range"
                    :min="filter.min"
                    :max="filter.max"
                    :step="filter.step"
                    :value="activeFilters[filter.key] ?? filter.max"
                    @input="setRange(filter, $event.target.value)"
                  >
                  <div class="d-flex justify-content-between">
                    <span>{{ filter.min }}f</span>
                    <span class="fw-bold">{{ activeFilters[filter.key] ?? filter.max }}f</span>
                    <span>{{ filter.max }}f</span>
                  </div>
                </template>
              </div>

              <!-- Apply filters button (mobile only) -->
              <button
                @click="toggleSidebar"
                class="btn btn-primary w-100 mt-2 d-md-none"
              >
                Appliquer les filtres
              </button>
            </div>
          </div>
        </div>

        <!-- Product Listing -->
        <div class="col-xl-9 col-lg-8 col-md-7">
          <!-- Filter Bar -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center mb-2 mb-sm-0">
              <select class="border-primary me-2" v-model="sortOption">
                <option value="default">Tri par défaut</option>
                <option value="price-low">Prix: Croissant</option>
                <option value="price-high">Prix: Décroissant</option>
                <option value="newest">Nouveautés</option>
              </select>
              <select class="border-primary" v-model="pageSize">
                <option value="12">Afficher 12</option>
                <option value="24">Afficher 24</option>
                <option value="36">Afficher 36</option>
              </select>
            </div>
            <div class="d-md-none">
              <button 
                @click="toggleSidebar" 
                class="btn btn-sm btn-outline-primary"
              >
                <i class="fas fa-filter me-1"></i>Filtres
              </button>
            </div>
          </div>

          <div v-if="seletedCateg" class="alert d-none d-lg-block d-md-block alert-primary mb-3">
            Produits dans la catégorie : <strong>{{ seletedCateg.name }}</strong>
            <button @click="updateSelectedCategory(null)" class="btn btn-sm btn-outline-secondary ms-2">
              <i class="fas fa-times"></i> Effacer
            </button>
          </div>

          <!-- Product Grid -->
          <div class=" main-product px-2 py-2" style="overflow-y: auto; width:100%; overflow-x:hidden;">
            <transition-group 
              name="product-list"
              tag="div"
              class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4"
            >
            <div 
              v-for="(product) in paginatedProducts" 
              :key="product.id" 
              class="col"
            >
              <div class="card h-100 product-card shadow-sm">
                <img
                  :src="product.image_url ?? product.image"
                  :alt="product.name"
                  @click.prevent="openProduct(product)"
                  class="card-img-top cursor-pointer object-fit-cover"
                >
                <div class="card-body">
                  <h5 class="card-title">{{ product.name }}</h5>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="price">
                      <strong class="text-primary">Fcfa {{ parseFloat(product.reduce_price).toFixed(2) }}</strong>
                      <small v-if="product.activePromotion" class="text-muted text-decoration-line-through ms-2">
                        Fcfa{{ parseFloat(product.price).toFixed(2) }}
                      </small>
                    </div>
                  </div>
                </div>
                <div class="card-footer bg-transparent">
                  <div class="d-flex  justify-content-between">
                    <button
                      class="btn btn-sm btn-outline-primary"
                      @click.prevent="openProduct(product)"
                    >
                      <i class="fas fa-shopping-bag me-1"></i><span class="d-lg-inline d-md-none d-sm-inline">Ajouter au panier</span>
                    </button>
                    <button
                      :data-product-id="product.id"
                      @click.prevent="toggleWishlist(product, $event)"
                      :class="{'btn btn-sm btn-outline-secondary toggle-wishlist-btn':true,'in-wishlist':product.is_favorite}"
                    >
                      <i  :class=" {'me-1':true, 'fas fa-heart': product.is_favorite , 'far fa-heart' : !product.is_favorite} "></i>
                      <span class="d-lg-inline d-md-none d-sm-inline">Favoris</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </transition-group>
          </div>

          <!-- Empty state for no products -->
          <div v-if="paginatedProducts.length === 0" class="text-center py-5">
            <div class="py-4">
              <i class="fas fa-search fa-3x text-muted mb-3"></i>
              <h4>Aucun produit trouvé</h4>
              <p class="text-muted">Essayez d'ajuster vos critères de recherche ou de filtrage</p>
              <button @click="resetFilters" class="btn btn-outline-primary mt-2">
                Réinitialiser les filtres
              </button>
            </div>
          </div>

          <!-- Pagination -->
          <nav v-if="paginatedProducts.length > 0" aria-label="Product pagination" class="mt-4">
            <ul class="pagination justify-content-center flex-wrap">
              <li class="page-item" :class="{ 'disabled': currentPage === 1 }">
                <a 
                  class="page-link" 
                  href="#" 
                  @click.prevent="prevPage"
                >
                  Précédent
                </a>
              </li>
              <li 
                v-for="page in totalPages" 
                :key="page"
                class="page-item" 
                :class="{ 'active': page === currentPage }"
              >
                <a 
                  class="page-link text-white" 
                  href="#"
                  @click.prevent="changePage(page)"
                >
                  {{ page }}
                </a>
              </li>
              <li class="page-item" :class="{ 'disabled': currentPage === totalPages }">
                <a 
                  class="page-link" 
                  href="#" 
                  @click.prevent="nextPage"
                >
                  Suivant
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>
  
<script setup>
  import { ref, computed, onMounted, onUnmounted } from 'vue'
  import { router } from '@inertiajs/vue3'
  
  // Props
  const props = defineProps({
    pageTitle: {
      type: String,
      default: 'Catégorie'
    },
    categories: {
      type: Array,
      default: () => []
    },
    /**
     * Filtres calculés côté serveur à partir des produits, selon la
     * configuration de l'admin (voir App\Services\CatalogFilterService).
     */
    filters: {
      type: Array,
      default: () => []
    },
    isLoggedIn: {
      type: Boolean,
      default: false
    }
  })

  // State
  const sortOption = ref('default')
  const pageSize = ref(12)
  const currentPage = ref(1)
  const isSidebarOpen = ref(false)
  const seletedCateg = ref(null)

  /**
   * Valeurs sélectionnées, indexées par clé de filtre.
   * options -> tableau de valeurs, toggle -> booléen, range/rating -> nombre.
   */
  const activeFilters = ref({})

  const hasActiveFilters = computed(() =>
    props.filters.some(filter => {
      const value = activeFilters.value[filter.key]

      if (Array.isArray(value)) return value.length > 0
      // Un curseur de prix laissé au maximum ne filtre rien.
      if (filter.type === 'range') return value !== undefined && value < filter.max

      return value !== null && value !== undefined && value !== false
    })
  )

  function slugify(value) {
    return String(value ?? '')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
  }

  function detailValues(product, attribute) {
    const values = product?.details?.[attribute]
    if (!Array.isArray(values)) return []

    return values
      .map(value => (typeof value === 'object' && value !== null ? value.name ?? value.label ?? '' : value))
      .map(slugify)
      .filter(Boolean)
  }

  function isOptionSelected(filter, value) {
    const current = activeFilters.value[filter.key]
    return filter.multiple && filter.type === 'options'
      ? Array.isArray(current) && current.includes(value)
      : current === value
  }

  function toggleOption(filter, value) {
    if (filter.multiple && filter.type === 'options') {
      const current = Array.isArray(activeFilters.value[filter.key]) ? [...activeFilters.value[filter.key]] : []
      const index = current.indexOf(value)
      index === -1 ? current.push(value) : current.splice(index, 1)
      activeFilters.value = { ...activeFilters.value, [filter.key]: current }
    } else {
      const next = activeFilters.value[filter.key] === value ? null : value
      activeFilters.value = { ...activeFilters.value, [filter.key]: next }
    }
    currentPage.value = 1
  }

  function toggleSwitch(filter) {
    activeFilters.value = { ...activeFilters.value, [filter.key]: !activeFilters.value[filter.key] }
    currentPage.value = 1
  }

  function setRange(filter, value) {
    activeFilters.value = { ...activeFilters.value, [filter.key]: Number(value) }
    currentPage.value = 1
  }

  /** Un produit passe-t-il un filtre donné ? */
  function matchesFilter(product, filter) {
    const selected = activeFilters.value[filter.key]

    switch (filter.source) {
      case 'color':
      case 'size': {
        if (!Array.isArray(selected) || selected.length === 0) return true
        const values = detailValues(product, filter.source === 'color' ? 'colors' : 'sizes')
        return selected.some(value => values.includes(value))
      }

      case 'price': {
        if (selected === null || selected === undefined) return true
        return parseFloat(product.reduce_price ?? product.price) <= Number(selected)
      }

      case 'availability': {
        const values = Array.isArray(selected) ? selected : (selected ? [selected] : [])
        if (values.length === 0) return true
        const inStock = Number(product.stock ?? 0) > 0
        return values.includes(inStock ? 'in-stock' : 'out-of-stock')
      }

      case 'promotion':
        return selected !== true || parseFloat(product.reduce_price ?? product.price) < parseFloat(product.price)

      case 'rating':
        return !selected || Number(product.rating ?? 0) >= Number(selected)

      case 'product_status': {
        const values = Array.isArray(selected) ? selected : (selected ? [selected] : [])
        return values.length === 0 || values.includes(product.product_status)
      }

      case 'custom': {
        // Filtre libre : on recherche le libellé dans le nom / la description.
        const values = Array.isArray(selected) ? selected : (selected ? [selected] : [])
        if (values.length === 0) return true
        const haystack = slugify(`${product.name ?? ''} ${product.description ?? ''} ${product.details?.about ?? ''}`)
        return values.some(value => haystack.includes(value))
      }

      default:
        return true
    }
  }

  const currentBannerImg = computed(() => {
    if (seletedCateg.value && seletedCateg.value.image) {
      return `url(${seletedCateg.value.image_url})`
    }
    return ''
  })

  const currentBannerText = computed(() => {
    if (seletedCateg.value && seletedCateg.value.name) {
      return `${seletedCateg.value.name}`
    }
    return 'Produits Par Catégorie'
  })
  
  // Get all products from all categories
  const allProducts = computed(() => {
    const products = []
    const seen = new Set()

    props.categories.forEach(category => {
      if (!Array.isArray(category.products)) return

      category.products.forEach(product => {
        if (seen.has(product.id)) return
        seen.add(product.id)
        products.push(product)
      })
    })

    return products
  })

  // Computed Properties
  const filteredProducts = computed(() => {
    const products = seletedCateg.value != null
      ? (seletedCateg.value.products || [])
      : allProducts.value

    return products.filter(product => props.filters.every(filter => matchesFilter(product, filter)))
  })
  
  const sortedProducts = computed(() => {
    const productsToSort = [...filteredProducts.value]
    
    switch(sortOption.value) {
      case 'price-low':
        return productsToSort.sort((a, b) => {
          const priceA = parseFloat(a.reduce_price || a.price)
          const priceB = parseFloat(b.reduce_price || b.price)
          return priceA - priceB
        })
      case 'price-high':
        return productsToSort.sort((a, b) => {
          const priceA = parseFloat(a.reduce_price || a.price)
          const priceB = parseFloat(b.reduce_price || b.price)
          return priceB - priceA
        })
      case 'newest':
        return productsToSort.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
      default:
        return productsToSort
    }
  })
  
  const paginatedProducts = computed(() => {
    const start = (currentPage.value - 1) * pageSize.value
    const end = start + pageSize.value
    return sortedProducts.value.slice(start, end)
  })
  
  const totalPages = computed(() => 
    Math.ceil(sortedProducts.value.length / pageSize.value)
  )
  
  // Methods
  function changePage(page) {
    currentPage.value = page
  }

  function updateSelectedCategory(categorySlug) {
    if (!categorySlug) {
      seletedCateg.value = null
      history.pushState("", document.title, window.location.pathname + window.location.search)
    } else {
      seletedCateg.value = props.categories.find(item => item.slug === categorySlug) || null      
      window.location.hash = categorySlug
    }
    
    currentPage.value = 1
  }
  
  function prevPage() {
    if (currentPage.value > 1) {
      currentPage.value--
    }
  }
  
  function nextPage() {
    if (currentPage.value < totalPages.value) {
      currentPage.value++
    }
  }
  
  // Le catalogue n'expose pas les options (taille/couleur) : on renvoie vers la
  // fiche produit, où l'ajout au panier se fait avec les bonnes options.
  function openProduct(product) {
    router.visit(`/product/detail/${product.slug}`)
  }

  function toggleWishlist(product, event) {
    if (!props.isLoggedIn) {
      window.requireLogin?.()
      return
    }

    window.toggleWishlist?.(product.id, event.currentTarget)
  }

  
  function toggleSidebar() {
    isSidebarOpen.value = !isSidebarOpen.value
    document.body.style.overflow = isSidebarOpen.value ? 'hidden' : 'auto'
  }
  
  // Optional: Reset filters
  function resetFilters() {
    activeFilters.value = {}
    sortOption.value = 'default'
    pageSize.value = 12
    currentPage.value = 1
  }
  
  // Lifecycle
  onMounted(() => {
    window.addEventListener('resize', handleResize)
    const seletedCategslug = window.location.hash.replace('#', '')
    if (seletedCategslug) {
      seletedCateg.value = props.categories.find(item => item.slug === seletedCategslug) ?? null
    }
  })
  
  const handleResize = () => {
    if (window.innerWidth > 768 && isSidebarOpen.value) {
      isSidebarOpen.value = false
      document.body.style.overflow = 'auto'
    }
  }
  
  onUnmounted(() => {
    window.removeEventListener('resize', handleResize)
    document.body.style.overflow = 'auto'
  })
</script>

<style scoped>

.main-product{
  max-height: 100vh;
  overflow-y: auto;
  
}

.product-list-enter-active,
.product-list-leave-active {
  transition: all 0.5s ease;
}

.product-list-enter-from {
  opacity: 0;
  transform: translateY(30px);
}

.product-list-leave-to {
  opacity: 0;
  transform: translateY(30px);
}

/* Animation décalée pour les éléments */
.product-list-enter-active {
  transition-delay: calc(0.1s * var(--i));
}

/* Style optionnel pour améliorer la fluidité sur l'ensemble de la page */
.sidebar-categories .list-group-item a,
.product-card {
  will-change: transform;
}
/* Styles généraux améliorés */
.shop-category {
  position: relative;
}

/* Style amélioré pour le breadcrumb banner */
.breadcrumb-banner {
  background-size: cover;
  background-position: center;
  background-blend-mode: overlay;
  background-color: rgba(0, 0, 0, 0.5);
  border-radius: 8px;
  height: 320px;
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.breadcrumb-banner::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(45deg, rgba(0, 0, 0, 0.7), rgba(var(--bs-secondary-rgb), 0.4));
  z-index: 1;
}

.breadcrumb-banner .col-first {
  position: relative;
  z-index: 2;
}

.breadcrumb-banner h1 {
  font-weight: 700;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
  margin-bottom: 1rem;
}

.breadcrumb-banner nav {
  font-size: 0.95rem;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 25px;
  padding: 6px 16px;
  display: inline-flex;
  backdrop-filter: blur(5px);
}

.breadcrumb-banner nav a {
  opacity: 0.9;
  transition: opacity 0.2s ease;
}

.breadcrumb-banner nav a:hover {
  opacity: 1;
  text-decoration: underline !important;
}

/* Améliorations pour les cartes de produits */
.product-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border: none;
  overflow: hidden;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

.product-card .card-img-top {
  height: 220px;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.product-card:hover .card-img-top {
  transform: scale(1.05);
}

.product-card .card-body {
  padding: 1.25rem;
}

.product-card .card-title {
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-card .card-footer {
  padding: 0.75rem 1.25rem;
  background-color: rgba(var(--bs-light-rgb), 0.7);
  border-top: 1px solid rgba(0, 0, 0, 0.05);
}

/* Styles pour les filtres */
.sidebar-filter, .sidebar-categories {
  border: none;
  transition: box-shadow 0.3s ease;
}

.sidebar-filter:hover, .sidebar-categories:hover {
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08) !important;
}

.sidebar-categories .list-group-item {
  transition: background-color 0.2s ease;
  border-left: 3px solid transparent;
}

.sidebar-categories .list-group-item:hover {
  background-color: var(--bs-light);
  border-left: 3px solid var(--bs-primary);
}

.sidebar-categories .list-group-item.active {
  background-color: var(--bs-secondary);
  border-left: 3px solid white;
}

.sidebar-categories .list-group-item.active a {
  color: white;
}

.form-check-input:checked {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
}



select:focus {
  border-color: var(--bs-primary);
  box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.25);
}

/* Style pour les boutons */
.btn {
  transition: all 0.3s ease;
}

.btn-outline-primary:hover {
  background-color: var(--bs-primary);
  color: white;
  transform: translateY(-2px);
}

.btn-outline-secondary:hover {
  background-color: var(--bs-secondary);
  color: white;
  transform: translateY(-2px);
}

/* Toggle filter button for mobile */
.mobile-filter-toggle {
  display: none;
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 100;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-color: var(--bs-primary);
  color: white;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.mobile-filter-toggle:hover {
  transform: scale(1.1);
}

.mobile-filter-toggle i {
  font-size: 1.25rem;
}

/* Pagination styling */
.pagination .page-link {
  color: var(--bs-primary);
  border-radius: 4px;
  margin: 0 3px;
  transition: all 0.2s ease;
}

.pagination .page-item.active .page-link {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
}

.pagination .page-link:hover {
  background-color: rgba(var(--bs-primary-rgb), 0.1);
  z-index: 1;
}

/* Améliorations responsives */
/* Tablette */
@media (max-width: 991.98px) {
  .breadcrumb-banner {
    height: 180px;
  }
  
  .breadcrumb-banner h1 {
    font-size: 2.2rem;
  }
  
  .product-card .card-img-top {
    height: 200px;
  }
  
  .row-cols-md-3 > * {
    flex: 0 0 auto;
    width: 50%;
  }
}

/* Mobile */
@media (max-width: 767.98px) {
  .breadcrumb-banner {
    height: 150px;
  }
  
  .breadcrumb-banner h1 {
    font-size: 1.8rem;
  }
  
  .breadcrumb-banner nav {
    font-size: 0.85rem;
  }
  
  .row-cols-md-3 > * {
    width: 100%;
  }
  
  .product-card .card-img-top {
    height: 250px;
  }
  
  .mobile-filter-toggle {
    display: flex;
  }
  
  /* Sidebar offcanvas style for mobile */
  .sidebar-wrapper {
    position: fixed;
    left: -100%;
    top: 0;
    width: 80%;
    height: 100%;
    background-color: white;
    z-index: 1050;
    transition: left 0.3s ease;
    overflow-y: auto;
    padding: 20px;
    box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
  }
  
  .sidebar-wrapper.active {
    left: 0;
  }
  
  .sidebar-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1040;
    display: none;
  }
  
  .sidebar-backdrop.active {
    display: block;
  }
  
  .sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--bs-gray-200);
    margin-bottom: 15px;
  }
  
  .sidebar-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--bs-gray-600);
  }
}

/* WCAG improvements for accessibility */
.form-range::-webkit-slider-thumb {
  background: var(--bs-primary);
}

.form-range::-moz-range-thumb {
  background: var(--bs-primary);
}

.form-check-label {
  cursor: pointer;
}

/* Focus visible styles for keyboard accessibility */
:focus-visible {
  outline: 3px solid rgba(var(--bs-primary-rgb), 0.5);
  outline-offset: 2px;
}

</style>
  
