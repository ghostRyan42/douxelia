<template>
  <header class="bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8" aria-label="Global">
      <div class="flex lg:flex-1">
        <a href="/home" class="-m-1.5 p-1.5 flex">
          <img class="h-12 w-auto" src="/assets/logo/logo_douxelia.png" alt="" />
          <span class="meaculpa-text text-black">Douxelia</span>
        </a>
      </div>
      <div class="flex lg:hidden">
        <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700" @click="toggleMobileMenu">
          <span class="sr-only">Open main menu</span>
          <Bars3Icon class="size-6" aria-hidden="true" />
        </button>
      </div>
      <PopoverGroup class="hidden lg:flex lg:gap-x-12">
        <Popover class="relative">
          <PopoverButton class="flex text-secondary perso items-center gap-x-1 text-sm/6 font-semibold text-gray-900">
            Pages
            <ChevronDownIcon class="size-5 flex-none text-gray-400" aria-hidden="true" />
          </PopoverButton>
        
          <PopoverPanel v-slot="{ close }" class="absolute top-full -left-8 z-10 mt-3 w-screen max-w-md overflow-hidden rounded-3xl bg-white ring-1 shadow-lg ring-gray-900/5">
            <transition
              enter-active-class="transition ease-out duration-200" 
              enter-from-class="opacity-0 translate-y-1" 
              enter-to-class="opacity-100 translate-y-0" 
              leave-active-class="transition ease-in duration-150" 
              leave-from-class="opacity-100 translate-y-0" 
              leave-to-class="opacity-0 translate-y-1"
            >
              <div>
                <div class="p-4">
                  <div v-for="item in products" :key="item.name" :class="{'group relative flex items-center gap-x-6 rounded-lg p-4 text-sm/6 hover:bg-gray-50':true}">
                    <div class="flex size-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                      <component :is="item.icon" class="size-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                    </div>
                    <div class="flex-auto">
                      <a @click="!isLogedIn && (item.name=='Favoris' || item.name == 'Panier' || item.name == 'Commandes') ? goLogin($event) : null " :href="item.href" :class="{'block font-semibold text-gray-900':true, 'open-favorite-sidebar': item.name === 'Favoris' && isLogedIn ,'open-cart-sidebar': item.name === 'Panier' && isLogedIn }">
                        {{ item.name }}
                        <span class="absolute inset-0" />
                      </a>
                      <p class="mt-1 text-gray-600">{{ item.description }}</p>
                    </div>
                  </div>
                </div>
                <div class="grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                  <a v-for="item in callsToAction" :key="item.name" :href="item.href" class="flex items-center justify-center gap-x-2.5 p-3 text-sm/6 font-semibold text-gray-900 hover:bg-gray-100">
                    <component :is="item.icon" class="size-5 flex-none text-gray-400" aria-hidden="true" />
                    {{ item.name }}
                  </a>
                </div>
              </div>
            </transition>
          </PopoverPanel>
        </Popover>
       
        <a href="/product/bycategory" class="text-sm/6 font-semibold text-gray-900">Shop</a>
        <a href="#" class="text-sm/6 font-semibold text-gray-900">Nouveautés</a>
        <a href="#" class="text-sm/6 font-semibold text-gray-900">Contacts</a>
      </PopoverGroup>
      <div class="hidden lg:flex lg:flex-1 lg:justify-end lg:items-center lg:gap-4">
        <!-- Cart component with notification badge -->
        <div v-if="isLogedIn" class="cart-container d-flex align-item-center justify-content-center mr-4">
          <CartNotificationBadge :count="cartItemsCount" color="#ff6b00" />
        </div>
        
        <a href="" @click.prevent="logout()" v-if="isLogedIn" class="text-sm/6 font-semibold py-2 px-4 rounded-full bg-primary cursor-pointer text-white">
          <i class="fas fa-sign-out mr-1"></i> Déconnexion
        </a>
        <a href="/login" v-else class="text-sm/6 font-semibold py-2 px-4 rounded-full bg-primary text-white">
          <i class="fas fa-user mr-1"></i> Se Connecter
        </a>
      </div>
    </nav>
    
    <!-- Mobile menu with improved animations -->
    <Transition 
      enter-active-class="transition duration-300 ease-out" 
      enter-from-class="opacity-0" 
      enter-to-class="opacity-100" 
      leave-active-class="transition duration-200 ease-in" 
      leave-from-class="opacity-100" 
      leave-to-class="opacity-0"
    >
      <div v-if="mobileMenuOpen" class="fixed inset-0 bg-black bg-opacity-25 z-10" @click="closeMobileMenu"></div>
    </Transition>
    
    <Transition 
      enter-active-class="transition transform duration-300 ease-out" 
      enter-from-class="translate-x-full" 
      enter-to-class="translate-x-0" 
      leave-active-class="transition transform duration-200 ease-in" 
      leave-from-class="translate-x-0" 
      leave-to-class="translate-x-full"
    >
      <div v-if="mobileMenuOpen" class="fixed inset-y-0 right-0 z-20 w-full overflow-y-auto bg-white px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
        <div class="flex items-center justify-between">
          <a href="#" class="-m-1.5 p-1.5">
            <span class="sr-only">Douxelia</span>
            <img class="h-8 w-auto" src="/assets/logo/logo_douxelia.png" alt="" />
          </a>
          <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700" @click="closeMobileMenu">
            <span class="sr-only">Close menu</span>
            <XMarkIcon class="size-6" aria-hidden="true" />
          </button>
        </div>
        <div class="mt-6 flow-root">
          <div class="-my-6 divide-y divide-gray-500/10">
            <div class="space-y-2 py-6">
              <Disclosure as="div" class="-mx-3" v-slot="{ open }">
                <DisclosureButton class="flex w-full items-center justify-between rounded-lg py-2 pr-3.5 pl-3 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">
                  Pages
                  <ChevronDownIcon :class="[open ? 'rotate-180 transform transition-transform duration-300' : 'transform transition-transform duration-300', 'size-5 flex-none']" aria-hidden="true" />
                </DisclosureButton>
                <transition
                  enter-active-class="transition duration-300 ease-out"
                  enter-from-class="transform scale-95 opacity-0"
                  enter-to-class="transform scale-100 opacity-100"
                  leave-active-class="transition duration-200 ease-in"
                  leave-from-class="transform scale-100 opacity-100"
                  leave-to-class="transform scale-95 opacity-0"
                >
                  <DisclosurePanel class="mt-2 space-y-2">
                    <div v-for="(item, index) in [...products, ...callsToAction]" :key="item.name">
                      <DisclosureButton 
                        as="a" 
                        :href="item.href" 
                        class="block rounded-lg py-2 pr-3 pl-6 text-sm/7 font-semibold text-gray-900 hover:bg-gray-50 transition-all duration-200 mobile-menu-item"
                        :style="{animationDelay: `${index * 50}ms`}"
                      >
                        <div class="flex items-center">
                          <component :is="item.icon" class="size-5 mr-3 text-gray-600" aria-hidden="true" />
                          {{ item.name }}
                        </div>
                      </DisclosureButton>
                    </div>
                  </DisclosurePanel>
                </transition>
              </Disclosure>
              <a href="/product/bycategory" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Shop</a>
              <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Nouveautés</a>
              <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Contacts</a>
            </div>
            <div class="py-6 flex items-center justify-between">
              <!-- Cart in mobile menu with animation -->
              <div v-if="isLogedIn" class="cart-container-mobile"  @click="closeMobileMenu">
                <CartNotificationBadge :count="cartItemsCount" color="#ff6b00" />
              </div>
              
              <a @click.prevent="logout()" v-if="isLogedIn" class="mobile-btn flex items-center rounded-full px-4 py-2 text-base/7 font-semibold text-white bg-primary hover:bg-primary-dark transition-all duration-300">
                <i class="fas fa-sign-out mr-2"></i> Déconnexion
              </a>
              <a href="/login" v-else class="mobile-btn flex items-center rounded-full px-4 py-2 text-base/7 font-semibold text-white bg-primary hover:bg-primary-dark transition-all duration-300">
                <i class="fas fa-user mr-2"></i> Se Connecter
              </a>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </header>
</template>

<style>
a {
  text-decoration: none;
}

.perso:focus{
  
}
header {
  position: sticky;
  top: 0;
  width: 100%;
  z-index: 999;
  background: #fff;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.cart-container {
  position: relative;
  cursor: pointer;
  transition: transform 0.2s ease;
}

.cart-container:hover {
  transform: scale(1.3);
}

.cart-container-mobile {
  position: relative;
  cursor: pointer;
  transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  animation: pulse 2s infinite;
}

.cart-container-mobile:hover {
  transform: scale(1.2);
  animation: none;
}

.mobile-menu-item {
  animation: slideInRight 0.5s forwards;
  opacity: 0;
}

.mobile-menu-category {
  animation: fadeIn 0.5s forwards;
  animation-delay: 0.2s;
  opacity: 0;
}

.mobile-btn {
  animation: scaleIn 0.5s forwards;
  animation-delay: 0.3s;
  opacity: 0;
}

@keyframes slideInRight {
  from {
    transform: translateX(30px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes scaleIn {
  from {
    transform: scale(0.8);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}

@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
  100% {
    transform: scale(1);
  }
}

.bg-primary {
  background-color: #ff6b00;
}

.bg-primary-dark {
  background-color: #e65f00;
}
</style>

<script setup>
import { onMounted, ref , onUnmounted } from 'vue'
import {
  Dialog,
  DialogPanel,
  Disclosure,
  DisclosureButton,
  DisclosurePanel,
  Popover,
  PopoverButton,
  PopoverGroup,
  PopoverPanel,
} from '@headlessui/vue'
import {
  ArrowPathIcon,
  Bars3Icon,
  ChartPieIcon,
  ArchiveBoxIcon,
  FingerPrintIcon,
  ShoppingCartIcon,
  XMarkIcon,
  HeartIcon,
} from '@heroicons/vue/24/outline'
import { ChevronDownIcon, PhoneIcon, PlayCircleIcon } from '@heroicons/vue/20/solid'
import axios from 'axios'
import CartNotificationBadge from './CartNotificationBadge.vue'

const products = [
  { name: 'Nouveautés', description: 'Découvrez nos derniers produits', href: '#', icon: FingerPrintIcon },
  { name: 'Favoris', description: 'Retrouvez vos produits préférés', href: '#', icon: HeartIcon },
  { name: 'Panier', description: 'Consultez votre panier d\'achats', href: '#', icon: ShoppingCartIcon },
  { name: 'Commandes', description: 'Suivez vos commandes en cours', href: '#', icon: ArchiveBoxIcon },
]
const callsToAction = []

const logout = () => {
  axios.post('/logout').then(() => {
    window.location.reload()
  }).catch(err => {
    console.error('Erreur de déconnexion:', err)
  })
}

const goLogin = (e) => {
  e.preventDefault()
  window.location.href = '/login'
}

const cartItemsCount = ref(0)

// Récupérer le nombre d'articles dans le panier
const fetchCartItems = async () => {
  if (props.isLogedIn) {
    try {
      const response = await axios.get('/cart/count')
      cartItemsCount.value = parseInt(response.data.cart_count)
    } catch (error) {
      console.error('Erreur lors de la récupération du panier:', error)
    }
  }
}

const props = defineProps({
  isLogedIn: {
    type: Boolean,
    required: true,
    default: false
  }
})

const mobileMenuOpen = ref(false)

// Nouvelles fonctions pour gérer le menu mobile avec plus de fluidité
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
  if (mobileMenuOpen.value) {
    document.body.style.overflow = 'hidden' // Empêche le défilement du body quand menu ouvert
  } else {
    document.body.style.overflow = '' // Restaure le défilement
  }
}

const closeMobileMenu = () => {
  mobileMenuOpen.value = false
  document.body.style.overflow = '' // Restaure le défilement
}

onMounted(() => {
  fetchCartItems()
  window.$emitter?.on('cart:updated', (count) => {
      cartItemsCount.value = parseInt(count)
  })
  
  // Gestion de la fermeture du menu lors du redimensionnement de l'écran
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024 && mobileMenuOpen.value) {
      closeMobileMenu()
    }
  })
})

// Nettoyage des écouteurs d'événements
onUnmounted(() => {
  window.removeEventListener('resize', closeMobileMenu)
  window.$emitter?.off('cart:updated')
})
</script>