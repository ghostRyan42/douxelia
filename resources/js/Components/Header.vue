<template>
  <header class="bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-2" aria-label="Global">
      <div class="flex lg:flex-1">
        <a href="/home" class="-m-1.5 p-1.5 flex">
          <img class="h-12 w-auto" src="/assets/logo/logo_douxelia.png" alt="" />
          <span class="meaculpa-text text-black">Douxelia</span>
        </a>
      </div>
      
      <!-- Search component (visible on desktop) -->
      <div class="hidden lg:flex lg:flex-1 lg:justify-center px-4">
        <div class="relative w-full max-w-lg">
          <div class="relative">
            <input 
              type="text" 
              class="form-control border-secondary rounded-full  transition-all duration-300"
              placeholder="Rechercher un produit..."
              v-model="searchQuery"
              @focus="showPreview = true"
              @blur="handleBlur"
            />
            <button 
              class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-all duration-300"
              @click="submitSearch"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </div>
          
          <!-- Search preview dropdown (desktop) -->
          <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
          >
            <div v-if="showPreview && searchQuery.length > 1" class="absolute z-50 mt-2 w-full bg-white rounded-lg shadow-lg border overflow-hidden" style="width: 100vh; height: 70vh;">
              <div v-if="isLoading" class="flex justify-center items-center py-4">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
              </div>
              <div 
                v-else-if="showPreview && searchQuery.length > 1" 
                class="absolute z-50 bg-white rounded-lg shadow-lg border overflow-hidden"
                style="width: 100vh; height:70vh; left: 50%; transform: translateX(-50%);"
              >
                <!-- En-tête avec titre et bouton de fermeture -->
                <div class="sticky top-0 z-10 bg-white border-b px-4 pt-0 flex items-center justify-between">
                  <h3 class="text-lg font-semibold text-gray-800">Résultats pour "{{ searchQuery }}"</h3>
                  <button @click="showPreview = false" class="text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>

                <!-- Contenu principal défilant avec les résultats -->
                <div class="h-[calc(70vh-90px)] overflow-y-auto">
                  <!-- État de chargement -->
                  <div v-if="isLoading" class="flex justify-center items-center h-full">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
                  </div>
                  
                  <!-- Aucun résultat trouvé -->
                  <div v-else-if="getTotalResultsCount() === 0" class="py-12 px-4 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Aucun résultat trouvé</h3>
                    <p class="text-gray-500">Essayez avec des termes différents ou vérifiez l'orthographe</p>
                  </div>
                  
                  <!-- Liste des résultats par section -->
                  <div v-else class="pb-2">
                    <!-- Section Produits -->
                    <div v-if="productResults.length > 0" class="py-2">
                      <div class="px-6 mx-1 py-1 pt-2 rounded-top border-b border-secondary bg-light">
                        <div class="flex items-center justify-between">
                          <h3 class="text-xs fs-6 text-gray-500 uppercase tracking-wider">Produits ({{ productResults.length }})</h3>
                        </div>
                      </div>
                      
                      <div class="divide-y divide-gray-100">
                        <a
                          v-for="result in productResults"
                          :key="result.id"
                          :href="`/product/detail/${result.slug}`"
                          class="flex items-center p-4 hover:bg-gray-50 transition-colors duration-200"
                        >
                          <div class="flex-shrink-0 h-16 w-16 bg-gray-100 rounded-md overflow-hidden">
                            <img :src="result.image_url" :alt="result.title" class="h-full w-full object-cover" />
                          </div>
                          <div class="ml-4 flex-1">
                            <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ result.title }}</p>
                            <div class="flex items-center mt-1">
                              <span class="text-sm font-bold text-primary">{{ result.price }} F</span>
                              <span v-if="result.old_price" class="ml-2 text-xs text-gray-500 line-through">{{ result.old_price }} F</span>
                            </div>
                            <p v-if="result.description" class="mt-1 text-xs text-gray-500 line-clamp-1">{{ result.description }}</p>
                          </div>
                        </a>
                      </div>
                    </div>
                    
                    <!-- Section Catégories -->
                    <div v-if="categoryResults.length > 0" class="py-2">
                      <div class="px-6 mx-1 py-1 pt-2 rounded-top border-b border-secondary bg-light">
                        <div class="flex items-center justify-between">
                          <h3 class="text-xs fs-6 text-gray-500 uppercase tracking-wider">Catégories ({{ categoryResults.length }})</h3>
                        </div>
                      </div>
                      
                      <div class="grid grid-cols-2 gap-3 p-3">
                        <a
                          v-for="category in categoryResults"
                          :key="category.id"
                          :href="`/product/bycategory#${category.slug}`"
                          class="flex items-center p-3 rounded-md border hover:bg-gray-50 transition-colors duration-200"
                        >
                          <div class="flex-shrink-0 h-10 w-10 bg-primary bg-opacity-10 rounded-md flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                          </div>
                          <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ category.name }}</p>
                            <p class="text-xs text-gray-500">{{ category.product_count }} produits</p>
                          </div>
                        </a>
                      </div>
                    </div>
                    
                    <!-- Section Commentaires -->
                    <div v-if="commentResults.length > 0" class="py-2">
                      <div class="px-6 mx-1 py-1 pt-2 rounded-top border-b border-secondary bg-light">
                        <div class="flex items-center justify-between">
                          <h3 class="text-xs fs-6 text-gray-500 uppercase tracking-wider">Commentaires ({{ commentResults.length }})</h3>
                        </div>
                      </div>
                      
                      <div class="divide-y divide-gray-100">
                        <a
                          v-for="comment in commentResults"
                          :key="comment.id"
                          :href="`/product/${comment.product_slug}#comment-${comment.id}`"
                          class="block p-4 hover:bg-gray-50 transition-colors duration-200"
                        >
                          <div class="flex items-center mb-2">
                            <div class="flex-shrink-0">
                              <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-600">{{ comment.author.charAt(0) }}</span>
                              </div>
                            </div>
                            <div class="ml-3">
                              <p class="text-sm font-medium text-gray-900">{{ comment.author }}</p>
                              <div class="flex items-center">
                                <div class="flex items-center text-yellow-400">
                                  <svg v-for="i in 5" :key="i" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="i <= comment.rating ? 'text-yellow-400' : 'text-gray-300'" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                  </svg>
                                </div>
                                <span class="text-xs text-gray-500 ml-1">sur {{ comment.product_name }}</span>
                              </div>
                            </div>
                          </div>
                          <p class="text-sm text-gray-600 line-clamp-2">{{ comment.content }}</p>
                          <div class="mt-2 flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded overflow-hidden">
                              <img :src="comment.product_image" :alt="comment.product_name" class="h-full w-full object-cover" />
                            </div>
                            <div class="ml-2">
                              <p class="text-xs font-medium text-gray-900">{{ comment.product_name }}</p>
                              <p class="text-xs text-primary">{{ comment.product_price }} F</p>
                            </div>
                          </div>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Pied du dropdown avec actions -->
                <div class="sticky bottom-0 bg-white border-t py-3 px-4 flex justify-between items-center">
                  <span class="text-sm text-gray-500">
                    {{ getTotalResultsCount() }} résultats trouvés
                  </span>
                  <a 
                    href="/search/integral" 
                    @click.prevent="goToSearchPage" 
                    class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-primary-dark transition-colors duration-200"
                  >
                    Voir tous les résultats
                  </a>
                </div>
              </div>
              <div v-else-if="searchQuery.length > 1" class="py-4 px-3 text-center text-gray-500">
                Aucun résultat trouvé pour "{{ searchQuery }}"
              </div>
            </div>
          </transition>
        </div>
      </div>

      <div class="flex items-center lg:hidden">
        <div v-if="isLogedIn" class="notification-bell-mobile mb-0 mr-3" style="height: fit-content;" @click="toggleMobileNotifications">
          <div class="relative">
            <BellIcon class="size-6 text-secondary" aria-hidden="true" />
            <!-- Badge de notification si notifications non lues -->
            <span 
              v-if="unreadCount > 0" 
              class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full"
            >
              {{ unreadCount > 9 ? '9+' : unreadCount }}
            </span>
          </div>
        </div>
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
        <!-- <a href="./#nouveaute" class="text-sm/6 font-semibold text-gray-900">Nouveautés</a> -->
        <a href="/aboutUs" class="text-sm/6 font-semibold text-gray-900">Contacts</a>
      </PopoverGroup>
      <div class="hidden lg:flex lg:flex-1 w-full lg:justify-end lg:items-center lg:gap-2 px-3">
        <!-- Cart component with notification badge -->
        <div class="relative lg:flex h-full items-center">
          <div v-if="isLogedIn" class="mr-4">
            <button 
              @click="toggleNotifications" 
              class="relative focus:outline-none" 
              aria-label="Notifications"
            >
              <BellIcon class="size-6 text-secondary notification-bell-mobile mb-0" aria-hidden="true" />
              <!-- Badge de notification si notifications non lues -->
              <span 
                v-if="unreadCount > 0" 
                class="absolute -top-1 -right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full"
              >
                {{ unreadCount > 9 ? '9+' : unreadCount }}
              </span>
            </button>

            <!-- Popup de notifications -->
            <transition
              enter-active-class="transition ease-out duration-200"
              enter-from-class="opacity-0 scale-95"
              enter-to-class="opacity-100 scale-100"
              leave-active-class="transition ease-in duration-150"
              leave-from-class="opacity-100 scale-100"
              leave-to-class="opacity-0 scale-95"
            >
              <div 
                v-if="showNotifications" 
                class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg overflow-hidden z-50 border border-gray-200"
                style="max-height: 400px;"
              >
                <div class="py-2 px-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center sticky top-0">
                  <h3 class="text-sm fs-5 text-gray-700">Notifications</h3>
                  <div class="flex items-center">
                    <button 
                      v-if="unreadCount > 0" 
                      @click="markAllAsRead" 
                      class="text-xs fs-6 text-primary hover:text-primary-dark mark-all-notifs-as-read"
                    >
                      Tout marquer comme lu
                    </button>
                  </div>
                </div>

                <div class="overflow-y-auto" style="max-height: 350px;">
                  <div v-if="notifications.length === 0" class="py-6 px-4 text-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <p>Aucune notification</p>
                  </div>

                  <div v-else>
                    <a 
                      v-for="(notification, index) in notificationsList" 
                      :key="index"
                      :href="notification.data.type.includes('commande') ? notification.data.url + `&notifId=${notification.id}`  : notification.data.url || '#'"
                      @click="markAsRead(notification)"
                      class="block px-4 py-3 hover:bg-gray-50 transition-colors notification-item duration-150 border-b border-gray-100 last:border-0"
                      :class="{'bg-blue-50 unread': !notification.read_at}"
                      :data-id="notification.id"
                    >
                      <div class="flex items-start">
                        <div class="flex-shrink-0">
                          <div :class="['flex items-center justify-center h-8 w-8 rounded-full', getNotificationIconClass(notification)]">
                            <component :is="getNotificationIcon(notification)" class="h-4 w-4 text-white" />
                          </div>
                        </div>
                        <div class="ml-3 flex-1">
                          <p class="text-sm font-medium text-black">{{notification.data.titre  ?? 'Sans titre'}}</p>
                          <p class="text-xs text-gray-500 mt-1" v-if="notification.data.message" v-html="notification.data.message"></p>
                          <p class="text-xs text-gray-400 mt-1">{{ formatTimeAgo(notification.created_at) }}</p>
                        </div>
                        <div v-if="!notification.read_at" class="flex-shrink-0 ml-2">
                          <div class="h-2 w-2 bg-primary rounded-full"></div>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>

                <div class="py-2 px-3 bg-gray-50 border-t border-gray-200 text-center">
                  <a href="javascript:;" id="voirNotifs" class="text-xs voirNotifs text-primary hover:text-primary-dark font-medium">
                    Voir toutes les notifications
                  </a>
                </div>
              </div>
            </transition>
          </div>
          <div v-if="isLogedIn" class="cart-container d-flex align-item-center justify-content-center mr-4">
            <CartNotificationBadge :count="cartItemsCount" class="" color="#ff6b00" />
          </div>
        </div>
        <a href="" @click.prevent="logout()" v-if="isLogedIn" class="text-sm/6 d-inline font-semibold py-2 px-4 rounded-full bg-primary cursor-pointer text-white">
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
        
        <!-- Mobile search component -->
        <div class="mt-6">
          <div class="relative">
            <input
              type="text"
              class="form-control border-secondary rounded-full focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300"
              placeholder="Rechercher un produit..."
              v-model="searchQuery"
              @focus="showMobilePreview = true"
            />
            <button
              class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-all duration-300"
              @click="submitSearch"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </div>
          
          <!-- Mobile search preview -->
          <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
          >
            <div v-if="showMobilePreview && searchQuery.length > 1" class="mt-2 bg-white rounded-lg shadow-md border overflow-hidden">
              <div v-if="isLoading" class="flex justify-center items-center py-4">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
              </div>
              
              <!-- Aucun résultat trouvé -->
              <div v-else-if="getTotalResultsCount() === 0" class="py-4 px-3 text-center text-gray-500">
                Aucun résultat trouvé pour "{{ searchQuery }}"
              </div>
              
              <!-- Résultats -->
              <div v-else class="max-h-96 overflow-y-auto py-2">
                <!-- Section Produits -->
                <div v-if="productResults.length > 0">
                  <div class="px-3 mx-1 rounded-top py-2 bg-gray-50 border-b">
                    <h3 class="text-sm fs-6 text-gray-500">
                      Produits <span class="rounded bg-secondary px-2 py-1 text-white font-bold">{{ productResults.length }}</span>
                    </h3>
                  </div>
                  <div class="divide-y divide-gray-100">
                    <a
                      v-for="result in productResults"
                      :key="result.id"
                      :href="`/product/detail/${result.slug}`"
                      class="flex items-center p-3 hover:bg-gray-50 transition-colors duration-200"
                      @click="showMobilePreview = false"
                    >
                      <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-md overflow-hidden">
                        <img :src="result.image_url" :alt="result.title" class="h-full w-full object-cover" />
                      </div>
                      <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ result.title }}</p>
                        <div class="flex items-center">
                          <span class="text-sm text-primary font-medium">{{ result.price }} F</span>
                          <span v-if="result.old_price" class="ml-2 text-xs text-gray-500 line-through">{{ result.old_price }} F</span>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
                
                <!-- Section Catégories -->
                <div v-if="categoryResults.length > 0">
                  <div class="px-3 py-2 pt-3 flex items-center bg-gray-50 border-b">
                    <h3 class="text-sm fs-6 text-gray-500">Catégories <span class="rounded bg-secondary px-2 py-1 text-white font-bold">{{ categoryResults.length }}</span></h3>
                  </div>
                  <div class="divide-y divide-gray-100">
                    <a
                      v-for="category in categoryResults"
                      :key="category.id"
                      :href="`/product/bycategory#${category.slug}`"
                      class="flex items-center p-3 hover:bg-gray-50 transition-colors duration-200"
                      @click="showMobilePreview = false"
                    >
                      <div class="flex-shrink-0 h-8 w-8 bg-primary bg-opacity-10 rounded-md flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                      </div>
                      <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ category.name }}</p>
                        <p class="text-xs text-gray-500">{{ category.product_count }} produits</p>
                      </div>
                    </a>
                  </div>
                </div>
                
                <!-- Section Commentaires -->
                <div v-if="commentResults.length > 0">
                  <div class="px-3 py-2 bg-gray-50 border-b">
                    <h3 class="text-sm fs-6 text-gray-500">Commentaires <span class="rounded bg-secondary fs-6 px-2 py-1 text-white font-bold">{{ commentResults.length }}</span></h3>
                  </div>
                  <div class="divide-y divide-gray-100">
                    <a
                      v-for="comment in commentResults"
                      :key="comment.id"
                      :href="`/product/${comment.product_slug}#comment-${comment.id}`"
                      class="block p-3 hover:bg-gray-50 transition-colors duration-200"
                      @click="showMobilePreview = false"
                    >
                      <div class="flex items-center mb-1">
                        <div class="flex-shrink-0">
                          <div class="h-7 w-7 rounded-full bg-gray-200 flex items-center justify-center">
                            <span class="text-xs font-medium text-gray-600">{{ comment.author.charAt(0) }}</span>
                          </div>
                        </div>
                        <div class="ml-2">
                          <p class="text-sm font-medium text-gray-900">{{ comment.author }}</p>
                          <div class="flex items-center">
                            <div class="flex items-center text-yellow-400">
                              <svg v-for="i in 5" :key="i" xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" :class="i <= comment.rating ? 'text-yellow-400' : 'text-gray-300'" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                      <p class="text-xs text-gray-600 line-clamp-2 mt-1">{{ comment.content }}</p>
                      <div class="mt-2 flex items-center">
                        <div class="flex-shrink-0 h-8 w-8 bg-gray-100 rounded overflow-hidden">
                          <img :src="comment.product_image" :alt="comment.product_name" class="h-full w-full object-cover" />
                        </div>
                        <div class="ml-2">
                          <p class="text-xs font-medium text-gray-900">{{ comment.product_name }}</p>
                          <p class="text-xs text-primary">{{ comment.product_price }} F</p>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
                
                <!-- Voir tous les résultats -->
                <div class="bg-gray-50 px-3 py-2 border-t">
                  <a 
                    href="/search/integral" 
                    @click.prevent="goToSearchPage" 
                    class="block text-center text-sm text-primary font-medium hover:text-primary-dark transition-colors duration-200"
                  >
                    Voir tous les résultats ({{ getTotalResultsCount() }})
                  </a>
                </div>
              </div>
            </div>
          </transition>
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
                          
                          <component @click="!isLogedIn && (item.name=='Favoris' || item.name == 'Panier' || item.name == 'Commandes') ? goLogin($event) : null " :is="item.icon" class="size-5 mr-3 text-gray-600" aria-hidden="true"
                            :class="{'open-favorite-sidebar': item.name === 'Favoris' && isLogedIn ,'open-cart-sidebar': item.name === 'Panier' && isLogedIn }" />
                            <a @click="!isLogedIn && (item.name=='Favoris' || item.name == 'Panier' || item.name == 'Commandes') ? goLogin($event) : null " :href="item.href" :class="{'open-favorite-sidebar': item.name === 'Favoris' && isLogedIn ,'open-cart-sidebar': item.name === 'Panier' && isLogedIn }">
                            {{ item.name }}
                              <span class="absolute inset-0" />
                            </a>
                        </div>
                      </DisclosureButton>
                    </div>
                  </DisclosurePanel>
                </transition>
              </Disclosure>
              <a href="/product/bycategory" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Shop</a>
              <!-- <a href="./#nouveaute" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Nouveautés</a> -->
              <a href="/aboutUs" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-gray-900 hover:bg-gray-50 transition-colors duration-200 mobile-menu-category">Contacts</a>
            </div>
            <div class="py-6 flex items-center justify-between">
              
              <!-- Cart in mobile menu with animation -->
              <div v-if="isLogedIn" class="cart-container-mobile" @click="closeMobileMenu">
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
    <Transition 
  enter-active-class="transition transform duration-300 ease-out" 
  enter-from-class="translate-y-full" 
  enter-to-class="translate-y-0" 
  leave-active-class="transition transform duration-200 ease-in" 
  leave-from-class="translate-y-0" 
  leave-to-class="translate-y-full"
>
  <div 
    v-if="showMobileNotifications" 
    class="fixed inset-x-0 bottom-0 z-50 bg-white rounded-t-xl shadow-lg border-t border-gray-200 notification-component max-h-[80vh] flex flex-col"
  >
    <div class="sticky top-0 z-10 bg-white rounded-t-xl border-b py-3 px-4 flex justify-between items-center">
      <h3 class="text-lg font-semibold text-gray-800">Notifications</h3>
      <div class="flex items-center">
        <button 
          v-if="unreadCount > 0" 
          @click="markAllAsRead" 
          class="mr-4 text-sm text-primary hover:text-primary-dark mark-all-notifs-as-read"
        >
          Tout marquer comme lu
        </button>
        <button @click="showMobileNotifications = false" class="text-gray-400 hover:text-gray-600">
          <XMarkIcon class="size-6" aria-hidden="true" />
        </button>
      </div>
    </div>
    
    <div class="overflow-y-auto flex-1">
      <div v-if="notifications.length === 0" class="py-12 px-4 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <p class="text-gray-500">Aucune notification</p>
      </div>
      
      <div v-else>
        <a 
          v-for="(notification, index) in notificationsList" 
          :key="index"
          :href="notification.data.type.includes('commande') ? notification.data.url + `&notifId=${notification.id}`  : notification.data.url || '#'"
          @click="markAsRead(notification); showMobileNotifications = false;"
          class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-0"
          :class="{'bg-blue-50': !notification.read_at}"
          :data-id="notification.id"
        >
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <div :class="['flex items-center justify-center h-8 w-8 rounded-full', getNotificationIconClass(notification)]">
                <component :is="getNotificationIcon(notification)" class="h-4 w-4 text-white" />
              </div>
            </div>
            <div class="ml-3 flex-1">
              <p class="text-sm font-medium text-black">{{notification.data.titre ?? 'Sans titre'}}</p>
              <p class="text-xs text-gray-500 mt-1" v-if="notification.data.message" v-html="notification.data.message"></p>
              <p class="text-xs text-gray-400 mt-1">{{ formatTimeAgo(notification.created_at) }}</p>
            </div>
            <div v-if="!notification.read_at" class="flex-shrink-0 ml-2">
              <div class="h-2 w-2 bg-primary rounded-full"></div>
            </div>
          </div>
        </a>
      </div>
    </div>
    
    <div v-if="notifications.length > 0" class="py-3 px-4 bg-gray-50 border-t text-center sticky bottom-0">
      <a href="javascript:;" id="voirAllNotifs" class="text-sm  voirNotifs text-primary hover:text-primary-dark font-medium" @click="showMobileNotifications = false">
        Voir toutes les notifications
      </a>
    </div>
  </div>
</Transition>
  </header>
</template>

<style scoped>

.notification-bell-mobile {
  position: relative;
  cursor: pointer;
  transition: transform 0.2s ease;
}

.notification-bell-mobile:hover, 
.notification-bell-mobile:active {
  transform: scale(1.2);
}

/* Styles pour le bouton de fermeture dans la liste des notifications mobiles */
.notification-component {
  box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
}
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

.line-clamp-1 {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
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

.text-primary {
  color: #ff6b00;
}

.text-primary-dark {
  color: #e65f00;
}

.focus\:ring-primary:focus {
  --tw-ring-color: #ff6b00;
}

.focus\:border-primary:focus {
  border-color: #ff6b00;
}
</style>

<script setup>
import { onMounted, ref, onUnmounted, watch, computed } from 'vue'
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
  MagnifyingGlassIcon,
} from '@heroicons/vue/24/outline'
import { ChevronDownIcon, BellIcon } from '@heroicons/vue/20/solid'
import axios from 'axios'
import CartNotificationBadge from '@/Components/CartBadge.vue'

const products = [
  { name: 'Nouveautés', description: 'Découvrez nos derniers produits', href: '/#nouveaute', icon: FingerPrintIcon },
  { name: 'Favoris', description: 'Retrouvez vos produits préférés', href: '#', icon: HeartIcon },
  { name: 'Panier', description: 'Consultez votre panier d\'achats', href: '#', icon: ShoppingCartIcon },
  { name: 'Commandes', description: 'Suivez vos commandes en cours', href: '/order/list', icon: ArchiveBoxIcon },
]
const callsToAction = []

// Search related refs and functions
const searchQuery = ref('')
const showPreview = ref(false)
const showMobilePreview = ref(false)
const isLoading = ref(false)
const searchResults = ref([])
const searchTimeout = ref(null)
const productResults= ref([])
const categoryResults= ref([])
const commentResults= ref([])
const notifications = ref([]);
const showNotifications = ref(false);
const showMobileNotifications = ref(false);

// Handle search input
watch(searchQuery, (newQuery) => {
  clearTimeout(searchTimeout.value)
  
  if (newQuery.length > 1) {
    isLoading.value = true
    
    // Debounce search requests
    searchTimeout.value = setTimeout(() => {
      fetchSearchResults(newQuery)
    }, 300)
  } else {
    searchResults.value = []
    isLoading.value = false
  }
})

const unreadCount = computed(() => {
   return notifications.value.filter(notif => !notif.read_at).length;;
});

const notificationsList = computed(() => {
  return notifications.value;
});

const toggleMobileNotifications = () => {
  showMobileNotifications.value = !showMobileNotifications.value;
  if (showMobileNotifications.value) {
    closeMobileMenu(); // Fermer le menu mobile si ouvert
  }
};

const handleClickOutside = (event) => {
  if (showNotifications.value) {
    const notificationElement = event.target.closest('.notification-component');
    const notificationButton = event.target.closest('[aria-label="Notifications"]');
    if (!notificationElement && !notificationButton) {
      showNotifications.value = false;
    }
  }
};

const toggleNotifications = () => {
  showNotifications.value = !showNotifications.value;
};
// Fetch search results from API
const fetchSearchResults = async (query) => {
  try {
    const response = await axios.get("/search", {
      params: { q: query, limit: 5 }
    })
    
    searchResults.value = response.data || []
    productResults.value = response.data.products || [];
    categoryResults.value = response.data.categories || [];
    commentResults.value = response.data.reviews || [];
    isLoading.value = false
  } catch (error) {
    console.error('Erreur lors de la recherche:', error)
    productResults.value = []
    categoryResults.value = []
    commentResults.value = []
    isLoading.value = false
  }
}

// Handle search submission
const submitSearch = () => {
  if (searchQuery.value.trim().length > 0) {
    window.location.href = `/search?q=${encodeURIComponent(searchQuery.value)}`
  }
}

// Go to search results page
const goToSearchPage = () => {
  window.location.href = `/search/integral?q=${encodeURIComponent(searchQuery.value)}`
}

const getTotalResultsCount = () => {
  return productResults.value.length + categoryResults.value.length + commentResults.value.length
}

// Close preview when clicking outside
const handleBlur = (e) => {
  // Small delay to allow for clicks on results
  setTimeout(() => {
    showPreview.value = false
  }, 200)
}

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
  },
  notifications:{
    type:Array,
    default:[]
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
  showMobilePreview.value = false
}

const getNotificationIcon = (notification) => {
  const type = notification.data?.type || 'default';

  if (type.includes('commande')) {
    return ArchiveBoxIcon;
  } else if (type.includes('payment')) {
    return CreditCardIcon;
  } else if (type.includes('cart')) {
    return ShoppingCartIcon;
  } else if (type.includes('wishlist')) {
    return HeartIcon;
  } else if (type.includes('user')) {
    return UserIcon;
  } else {
    return BellIcon;
  }
};

const formatTimeAgo = (dateString) => {
  const date = new Date(dateString);
  const now = new Date();
  const diffInSeconds = Math.floor((now - date) / 1000);
  
  if (diffInSeconds < 60) {
    return 'à l\'instant';
  }
  
  const diffInMinutes = Math.floor(diffInSeconds / 60);
  if (diffInMinutes < 60) {
    return `il y a ${diffInMinutes} min${diffInMinutes > 1 ? 's' : ''}`;
  }
  
  const diffInHours = Math.floor(diffInMinutes / 60);
  if (diffInHours < 24) {
    return `il y a ${diffInHours} heure${diffInHours > 1 ? 's' : ''}`;
  }
  
  const diffInDays = Math.floor(diffInHours / 24);
  if (diffInDays < 7) {
    return `il y a ${diffInDays} jour${diffInDays > 1 ? 's' : ''}`;
  }
  
  // Format date comme "10 avr."
  const options = { day: 'numeric', month: 'short' };
  return date.toLocaleDateString('fr-FR', options);
};

// Obtenir la classe d'icône appropriée selon le type de notification
const getNotificationIconClass = (notification) => {
  const type = notification.data?.type || 'default';
  
  switch (type) {
    case 'commande':
      return 'bg-purple-500';
    case 'payment':
      return 'bg-green-500';
    case 'cart':
      return 'bg-blue-500';
    case 'wishlist':
      return 'bg-red-500';
    case 'user':
      return 'bg-yellow-500';
    default:
      return 'bg-primary';
  }
};

const fetchNotifications = async () => {
    try {
      const response = await axios.get('/notifications/get-all-json');
      // window.$emitter?.emit('notification:updated', notifications.length);
        notifications.value = response.data.notifications || [];
    } catch (error) {
      console.error('Error fetching notifications:', error);
    }
  };

// Ces écouteurs sont enregistrés au montage uniquement : `window` et `document`
// n'existent pas pendant le rendu serveur (SSR).
const onDocumentClick = (e) => {
  const notifMobileContainer = document.querySelector('.notification-component');
  const notifButton = e.target.closest('.notification-bell-mobile');
  if (showMobileNotifications.value && notifMobileContainer && !notifMobileContainer.contains(e.target) && !notifButton) {
    showMobileNotifications.value = false;
  }

  const searchContainer = document.querySelector('.search-container')
  if (searchContainer && !searchContainer.contains(e.target)) {
    showPreview.value = false
  }
  handleClickOutside(e);
}

// Gestion de la fermeture du menu lors du redimensionnement de l'écran
const onWindowResize = () => {
  if (window.innerWidth >= 1024 && mobileMenuOpen.value) {
    closeMobileMenu()
  }
}

onMounted(() => {
  fetchCartItems()
  notifications.value = props.notifications

  window.$emitter?.on('cart:updated', (count) => {
    cartItemsCount.value = parseInt(count)
  })

  window.$emitter?.on('notifications:updated', () => {
    fetchNotifications();
  });

  document.addEventListener('click', onDocumentClick)
  window.addEventListener('resize', onWindowResize)
})

// Nettoyage des écouteurs d'événements
onUnmounted(() => {
  window.removeEventListener('resize', onWindowResize)
  document.removeEventListener('click', onDocumentClick)
  window.$emitter?.off('cart:updated')
  window.$emitter?.off('notifications:updated')
  clearTimeout(searchTimeout.value)
})
</script>