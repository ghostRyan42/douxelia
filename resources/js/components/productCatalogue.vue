<template>
  <div class="shop-category container-fluid px-0">
    <!-- Banner Area -->
    <section class="banner-area organic-breadcrumb bg-light mb-4">
      <div class="container">
        <div 
          :style="{backgroundImage: bannerImg}" 
          class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end rounded shadow-sm"
        >
          <div class="col-first text-white p-4">
            <h1 class="display-4 mb-3">{{ pageTitle }}</h1>
            <nav class="d-flex align-items-center">
              <a href="/" class="text-white text-decoration-none">Home<span class="mx-2">›</span></a>
              <a href="/shop" class="text-white text-decoration-none">Shop<span class="mx-2">›</span></a>
              <a href="/category" class="text-white text-decoration-none">{{ pageTitle }}</a>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <div class="container-fluid px-4">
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
            <h5 class="mb-0">Filters</h5>
            <button @click="toggleSidebar" class="sidebar-close" aria-label="Close filters">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <!-- Categories Filter -->
          <div class="card sidebar-categories shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Browse Categories</h5>
            </div>
            <ul class="list-group list-group-flush">
              <li 
                v-for="category in categories" 
                :key="category.id" 
                class="list-group-item"
              >
                <a 
                  :href="`#${category.slug}`"
                  class="text-decoration-none d-flex justify-content-between align-items-center"
                >
                  {{ category.name }}
                  <span class="badge bg-secondary rounded-pill">{{ category.productCount }}</span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Product Filters -->
          <div class="card sidebar-filter mt-4 shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Product Filters</h5>
            </div>
            <div class="card-body">
              <!-- Brands Filter -->
              <div class="mb-3">
                <h6 class="card-subtitle mb-2 text-muted">Brands</h6>
                <div class="form-check" 
                  v-for="brand in brands" 
                  :key="brand.id"
                >
                  <input 
                    class="form-check-input" 
                    type="radio" 
                    :id="brand.slug" 
                    name="brand"
                    v-model="selectedBrand"
                    :value="brand.slug"
                  >
                  <label class="form-check-label" :for="brand.slug">
                    {{ brand.name }}
                    <small class="text-muted">({{ brand.productCount }})</small>
                  </label>
                </div>
              </div>

              <!-- Color Filter -->
              <div class="mb-3">
                <h6 class="card-subtitle mb-2 text-muted">Color</h6>
                <div class="form-check" 
                  v-for="color in colors" 
                  :key="color.id"
                >
                  <input 
                    class="form-check-input" 
                    type="radio" 
                    :id="color.slug" 
                    name="color"
                    v-model="selectedColor"
                    :value="color.slug"
                  >
                  <label class="form-check-label" :for="color.slug">
                    {{ color.name }}
                    <small class="text-muted">({{ color.productCount }})</small>
                  </label>
                </div>
              </div>

              <!-- Price Range Filter -->
              <div>
                <h6 class="card-subtitle mb-2 text-muted">Price Range</h6>
                <input 
                  type="range" 
                  class="form-range" 
                  v-model.number="priceRange" 
                  :min="minPrice" 
                  :max="maxPrice" 
                  step="10"
                >
                <div class="d-flex justify-content-between">
                  <span>${{ minPrice }}</span>
                  <span>${{ priceRange }}</span>
                  <span>${{ maxPrice }}</span>
                </div>
              </div>
              
              <!-- Apply filters button (mobile only) -->
              <button 
                @click="toggleSidebar" 
                class="btn btn-primary w-100 mt-4 d-md-none"
              >
                Apply Filters
              </button>
            </div>
          </div>
        </div>

        <!-- Product Listing -->
        <div class="col-xl-9 col-lg-8 col-md-7">
          <!-- Filter Bar -->
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center mb-2 mb-sm-0">
              <select class="form-select form-select-sm me-2" v-model="sortOption">
                <option value="default">Default sorting</option>
                <option value="price-low">Price: Low to High</option>
                <option value="price-high">Price: High to Low</option>
                <option value="newest">Newest Arrivals</option>
              </select>
              <select class="form-select form-select-sm" v-model="pageSize">
                <option value="12">Show 12</option>
                <option value="24">Show 24</option>
                <option value="36">Show 36</option>
              </select>
            </div>
            <div class="d-md-none">
              <button 
                @click="toggleSidebar" 
                class="btn btn-sm btn-outline-primary"
              >
                <i class="fas fa-filter me-1"></i>Filters
              </button>
            </div>
          </div>

          <!-- Product Grid -->
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <div 
              v-for="product in paginatedProducts" 
              :key="product.id" 
              class="col"
            >
              <div class="card h-100 product-card shadow-sm">
                <img 
                  :src="product.image" 
                  :alt="product.name" 
                  class="card-img-top object-fit-cover"
                >
                <div class="card-body">
                  <h5 class="card-title">{{ product.name }}</h5>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="price">
                      <strong class="text-primary">${{ product.currentPrice.toFixed(2) }}</strong>
                      <small v-if="product.originalPrice" class="text-muted text-decoration-line-through ms-2">
                        ${{ product.originalPrice.toFixed(2) }}
                      </small>
                    </div>
                  </div>
                </div>
                <div class="card-footer bg-transparent">
                  <div class="d-flex justify-content-between">
                    <button 
                      class="btn btn-sm btn-outline-primary" 
                      @click.prevent="addToCart(product)"
                    >
                      <i class="fas fa-shopping-bag me-1"></i>Add to Bag
                    </button>
                    <button 
                      class="btn btn-sm btn-outline-secondary" 
                      @click.prevent="toggleWishlist(product)"
                    >
                      <i class="far fa-heart me-1"></i>Wishlist
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty state for no products -->
          <div v-if="paginatedProducts.length === 0" class="text-center py-5">
            <div class="py-4">
              <i class="fas fa-search fa-3x text-muted mb-3"></i>
              <h4>No products found</h4>
              <p class="text-muted">Try adjusting your search or filter criteria</p>
              <button @click="resetFilters" class="btn btn-outline-primary mt-2">
                Reset Filters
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
                  Previous
                </a>
              </li>
              <li 
                v-for="page in totalPages" 
                :key="page"
                class="page-item" 
                :class="{ 'active': page === currentPage }"
              >
                <a 
                  class="page-link" 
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
                  Next
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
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
  height: 220px;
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

.form-check-input:checked {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
}

/* Style pour les sélecteurs */
.form-select {
  cursor: pointer;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
  box-shadow: none;
}

.form-select:focus {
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
  
  <script setup>
    import { ref, computed, onMounted, onUnmounted } from 'vue'
    
    // Props
    const props = defineProps({
        pageTitle: {
        type: String,
        default: 'Fashion Category'
        },
        bannerImg:{
            type: String,
            required:true
        },
        categories: {
        type: Array,
        default: () => [
            {
            id: 1,
            name: 'Fruits and Vegetables',
            slug: 'fruits-vegetables',
            productCount: 53,
            subcategories: [
                { id: 11, name: 'Frozen Fish', productCount: 13, link: '#' },
                { id: 12, name: 'Dried Fish', productCount: 9, link: '#' },
            ]
            },
            // Add more default categories
        ]
        },
        products: {
        type: Array,
        default: () => [
            {
            id: 1,
            name: 'Addidas New Hammer Sole',
            image: '/assets/img/product/p1.jpg',
            currentPrice: 150.00,
            originalPrice: 210.00
            },
            // Add more default products
        ]
        },
        isLoggedIn: {
        type: Boolean,
        default: false
        }
    })
    
    // State
    const selectedBrand = ref(null)
    const selectedColor = ref(null)
    const priceRange = ref(500)
    const sortOption = ref('default')
    const pageSize = ref(12)
    const currentPage = ref(1)
    
    // Brands and Colors (default data)
    const brands = ref([
        { id: 1, name: 'Apple', slug: 'apple', productCount: 29 },
        { id: 2, name: 'Asus', slug: 'asus', productCount: 29 },
        // Add more brands
    ])
    
    const colors = ref([
        { id: 1, name: 'Black', slug: 'black', productCount: 29 },
        { id: 2, name: 'Black Leather', slug: 'black-leather', productCount: 29 },
        // Add more colors
    ])
    
    // Price range
    const minPrice = ref(0)
    const maxPrice = ref(1000)
    
    // Computed Properties
    const filteredProducts = computed(() => {
        return props.products.filter(product => {
        // Apply brand filter
        const brandMatch = !selectedBrand.value || product.brand === selectedBrand.value
        
        // Apply color filter
        const colorMatch = !selectedColor.value || product.color === selectedColor.value
        
        // Apply price filter
        const priceMatch = product.currentPrice <= priceRange.value
    
        return brandMatch && colorMatch && priceMatch
        })
    })
    
    const sortedProducts = computed(() => {
        const productsToSort = [...filteredProducts.value]
        
        switch(sortOption.value) {
        case 'price-low':
            return productsToSort.sort((a, b) => a.currentPrice - b.currentPrice)
        case 'price-high':
            return productsToSort.sort((a, b) => b.currentPrice - a.currentPrice)
        case 'newest':
            return productsToSort.sort((a, b) => b.id - a.id)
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
    
    function addToCart(product) {
        if (props.isLoggedIn) {
        // Implement add to cart logic
        console.log('Added to cart:', product)
        } else {
        // Redirect to login or show login modal
        alert('Please log in to add items to cart')
        }
    }
    
    function toggleWishlist(product) {
        if (props.isLoggedIn) {
        // Implement wishlist toggle logic
        console.log('Toggled wishlist:', product)
        } else {
        alert('Please log in to add to wishlist')
        }
    }
    
    function viewProductDetails(product) {
        // Implement navigation to product details page
        console.log('View product details:', product)
    }
    
    // Optional: Reset filters
    function resetFilters() {
        selectedBrand.value = null
        selectedColor.value = null
        priceRange.value = maxPrice.value
        sortOption.value = 'default'
        pageSize.value = 12
        currentPage.value = 1
    }
    
    // Lifecycle
    onMounted(() => {
        // Any initialization logic
        window.addEventListener('resize', handleResize)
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
  
