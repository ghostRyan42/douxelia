<template>
    <header class="header_area sticky-header">
      <div class="main_menu">
        <nav class="navbar navbar-expand-lg navbar-light main_box">
          <div class="container">
            <!-- Brand and toggle get grouped for better mobile display -->
            <router-link class="navbar-brand d-flex align-items-center logo_h" to="/">
              <img src="/assets/logo/logo_douxelia.png">
              <span class="meaculpa-text">Douxelia</span>
            </router-link>
            <button 
              class="navbar-toggler" 
              type="button" 
              @click="isMenuCollapsed = !isMenuCollapsed"
              aria-controls="navbarSupportedContent" 
              aria-expanded="false" 
              aria-label="Toggle navigation"
            >
              <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div 
              class="collapse navbar-collapse offset" 
              id="navbarSupportedContent" 
              :class="{'show': !isMenuCollapsed}"
            >
              <ul class="navbar-nav ms-auto menu_nav">
                <li class="nav-item" :class="{ active: currentRoute === '/' }">
                  <router-link class="nav-link bg-primary" to="/">Home</router-link>
                </li>
                
                <li class="nav-item dropdown">
                  <a 
                    href="#" 
                    class="nav-link dropdown-toggle" 
                    @click.prevent="toggleDropdown('shop')"
                    :class="{'show': activeDropdown === 'shop'}"
                    role="button" 
                    aria-expanded="false"
                  >
                    Shop
                  </a>
                  <ul 
                    class="dropdown-menu"
                    :class="{'show': activeDropdown === 'shop'}"
                  >
                    <li><router-link class="dropdown-item" to="/category">Shop Category</router-link></li>
                    <li><router-link class="dropdown-item" to="/product">Product Details</router-link></li>
                    <li><router-link class="dropdown-item" to="/checkout">Product Checkout</router-link></li>
                    <li><router-link class="dropdown-item" to="/cart">Shopping Cart</router-link></li>
                    <li><router-link class="dropdown-item" to="/confirmation">Confirmation</router-link></li>
                  </ul>
                </li>
                
                <li class="nav-item dropdown">
                  <a 
                    href="#" 
                    class="nav-link dropdown-toggle" 
                    @click.prevent="toggleDropdown('blog')"
                    :class="{'show': activeDropdown === 'blog'}"
                    role="button"
                    aria-expanded="false"
                  >
                    Blog
                  </a>
                  <ul 
                    class="dropdown-menu"
                    :class="{'show': activeDropdown === 'blog'}"
                  >
                    <li><router-link class="dropdown-item" to="/blog">Blog</router-link></li>
                    <li><router-link class="dropdown-item" to="/blog-details">Blog Details</router-link></li>
                  </ul>
                </li>
                
                <li class="nav-item dropdown">
                  <a 
                    href="#" 
                    class="nav-link dropdown-toggle" 
                    @click.prevent="toggleDropdown('pages')"
                    :class="{'show': activeDropdown === 'pages'}"
                    role="button"
                    aria-expanded="false"
                  >
                    Pages
                  </a>
                  <ul 
                    class="dropdown-menu"
                    :class="{'show': activeDropdown === 'pages'}"
                  >
                    <li><router-link class="dropdown-item" to="/login">Login</router-link></li>
                    <li><router-link class="dropdown-item" to="/tracking">Tracking</router-link></li>
                    <li><router-link class="dropdown-item" to="/elements">Elements</router-link></li>
                  </ul>
                </li>
                
                <li class="nav-item">
                  <router-link class="nav-link" to="/contact">Contact</router-link>
                </li>
              </ul>
              
              <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                  <router-link to="/cart" class="nav-link position-relative">
                    <i class="bi bi-bag"></i>
                    <span 
                      v-if="cartCount > 0" 
                      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    >
                      {{ cartCount }}
                    </span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <button class="btn nav-link" @click="toggleSearch">
                    <i class="bi bi-search"></i>
                  </button>
                </li>

                <li class="nav-item2">
                  <router-link to="/logout" class="nav-link2 position-relative">
                    <i class="bi bi-sign-out"></i>
                  </router-link>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
      
      <!-- Search Input Box -->
      <div class="search_input" id="search_input_box" v-if="isSearchActive">
        <div class="container">
          <form class="d-flex justify-content-between" @submit.prevent="handleSearch">
            <input 
              type="text" 
              class="form-control" 
              id="search_input" 
              placeholder="Search Here"
              v-model="searchQuery"
            >
            <button type="submit" class="btn btn-primary">Search</button>
            <button 
              type="button" 
              class="btn-close text-reset" 
              @click="isSearchActive = false" 
              aria-label="Close"
            ></button>
          </form>
        </div>
      </div>
    </header>
  </template>
  
  <script>
  export default {
    name: 'HeaderComponent',
    
    data() {
      return {
        isMenuCollapsed: true,
        activeDropdown: null,
        isSearchActive: false,
        searchQuery: '',
        cartCount: 0
      };
    },
    
    computed: {
      currentRoute() {
        return this.$route.path;
      }
    },
    
    mounted() {
      // Close dropdown when clicking outside
      document.addEventListener('click', this.closeDropdownOnClickOutside);
      
      // Get initial cart count - in a real app, use Vuex or similar
      // this.getCartCount();
      
      // Listen for cart updates
      // this.$root.$on('cart-updated', this.updateCartCount);
    },
    
    beforeDestroy() {
      // Clean up listeners
      document.removeEventListener('click', this.closeDropdownOnClickOutside);
      this.$root.$off('cart-updated', this.updateCartCount);
    },
    
    methods: {
      toggleDropdown(dropdown) {
        if (this.activeDropdown === dropdown) {
          this.activeDropdown = null;
        } else {
          this.activeDropdown = dropdown;
        }
      },
      
      closeDropdownOnClickOutside(event) {
        if (!event.target.closest('.dropdown')) {
          this.activeDropdown = null;
        }
      },
      
      toggleSearch() {
        this.isSearchActive = !this.isSearchActive;
        if (this.isSearchActive) {
          this.$nextTick(() => {
            document.getElementById('search_input').focus();
          });
        }
      },
      
      handleSearch() {
        if (this.searchQuery.trim()) {
          // Navigate to search results page with query parameter
          this.$router.push({
            path: '/search',
            query: { q: this.searchQuery }
          });
          this.isSearchActive = false;
          this.searchQuery = '';
        }
      },
      
      getCartCount() {
        // In a real application, you would get this from your Vuex store or API
        // For demo purposes, we'll use a placeholder
        axios.get('/api/cart/count')
          .then(response => {
            this.cartCount = response.data.count;
          })
          .catch(error => {
            console.error('Failed to fetch cart count:', error);
          });
      },
      
      updateCartCount(count) {
        this.cartCount = count;
      }
    }
  };
  </script>
  
  <style scoped>
  /* Custom styles to enhance Bootstrap */
  .header_area .nav-item2{
    background-color: red;
    width: 30px ;
    height: 30px;

  }

  .header_area {
    position: sticky;
    top: 0;
    width: 100%;
    z-index: 999;
    background: #fff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }

  li{
    color: aqua;
    background-color: red;
  }


  .header_area1{
    position: absolute;
    top: 20px;
    width: 100%;
    background-color: #fff;
  }
 
  
  .navbar-brand img {
    max-height: 40px;
  }
  
  .search_input {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: rgba(146, 51, 51, 0.95);
    z-index: 1000;
    padding: 10px 0;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }
  
  .dropdown-menu {
    border-radius: 0;
    margin-top: 0;
    border: none;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
  }
  
  .dropdown-item {
    padding: 8px 20px;
    font-size: 14px;
  }
  
  .dropdown-item:hover {
    background-color: rgba(var(--bs-primary-rgb),0.2);
  }
  
  .nav-item.active .nav-link {
    color: var(--bs-primary);
    font-weight: 500;
  }

  .nav-item .nav-link {
    color: black;
    font-size: 13px;
    background-color: transparent; /* Changez de rouge à transparent */
    transition: color 0.3s ease;
}

  .nav-item .nav-link:hover{
    color: var(--bs-primary);
    transition: all .3s;
}

  
  /* Ensure Bootstrap 5 compatibility */
  @media (max-width: 991.98px) {
    .navbar-nav .dropdown-menu {
      position: static;
      float: none;
      width: auto;
      margin-top: 0;
      background-color: transparent;
      border: 0;
      box-shadow: none;
      padding-left: 15px;
    }
    
    .navbar-nav .dropdown-item {
      padding: 5px 15px;
      color: rgba(0, 0, 0, 0.55);
    }
    
    .navbar-nav .dropdown-item:hover {
      color: rgba(0, 0, 0, 0.7);
    }

   
  }
  </style>