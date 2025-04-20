<template>
<<<<<<< HEAD
    <!-- Détection de la taille d'écran et affichage conditionnel -->
    <div>
      <!-- Version mobile et tablette (affichée uniquement sur les petits écrans) -->
      <div v-if="isMobileOrTablet" class="slider mobile-slider" ref="sliderMobile">
        <div class="list" ref="sliderListMobile">
          <div class="item" v-for="(product, index) in products" :key="product.id">
            <img :src="product.image_url || product.image" :alt="product.name">
            <div class="content">
              <div class="title fs-1 fs-lg-1">{{ product.name }}</div>
              <div class="type fs-1 fs-lg-1">{{ getStatusLabel(product.product_status) }}</div>
              <div class="description">
                <p class="d-block mb-0 py-3 fs-5 rounded px-1" style="background-color: rgba(0, 0, 0, 0.4); width:fit-content;">
                  {{ product.description.length > 65 ? product.description.substring(0, 100) + '...' : product.description }}
                </p>
                <div class="price text-primary fw-bold">
                  {{ formatPrice(product.price) }}
                </div>
              </div>
              <div class="buttons">
                <button class="btn btn-secondary bg-secondary text-white" @click="seeMore(product)">VOIR PLUS</button>
              </div>
            </div>
          </div>
        </div>
  
        <div class="thumbnail" ref="thumbnailMobile">
          <div class="item" v-for="(product, index) in products" :key="product.id">
            <img :src="product.image_url || product.image" :alt="product.name">
          </div>
        </div>
  
        <div class="nextPrevArrows">
          <button class="prev bg-primary" @click="moveSlider('prev', 'mobile')"> &lt; </button>
          <button class="next bg-primary" @click="moveSlider('next', 'mobile')"> &gt; </button>
        </div>
      </div>
  
      <!-- Version desktop améliorée (affichée uniquement sur les grands écrans) -->
      <div v-else class="desktop-slider">
        <div class="desktop-container">
          <div class="split-view">
            <!-- Panneau de gauche avec image principale et statut -->
            <div class="product-showcase">
              <div class="status-indicator">
                <span>{{ getStatusLabel(currentDesktopProduct.product_status) }}</span>
              </div>
              <transition name="slide-fade" mode="out-in">
                <div 
                  :key="currentDesktopIndex" 
                  class="product-image-container" 
                  style="width: 70%; height: 70%; overflow: hidden;"
                >
                  <img 
                    :src="currentDesktopProduct.image_url || currentDesktopProduct.image" 
                    :alt="currentDesktopProduct.name" 
                    class="main-product-image rounded shadow-sm img-fluid"
                    style="width: 100%; height: 100%; object-fit: fill;"
                  >
                </div>
              </transition>
              <div class="navigation-dots">
                <span 
                  v-for="(product, index) in products" 
                  :key="`dot-${product.id}`"
                  class="dot"
                  :class="{ active: index === currentDesktopIndex }"
                  @click="setCurrentDesktopProduct(index)"
                ></span>
              </div>
            </div>
            
            <!-- Panneau de droite avec informations du produit -->
            <div class="product-info">
              <transition name="fade" mode="out-in">
                <div :key="currentDesktopIndex" class="product-content">
                  <div class="product-header">
                    <h1 class="product-title">{{ currentDesktopProduct.name }}</h1>
                    <div class="price-tag">{{ formatPrice(currentDesktopProduct.price) }}</div>
                  </div>
                  
                  <div class="product-description">
                    <p>{{ currentDesktopProduct.description.length > 400 ? currentDesktopProduct.description.slice(0, 400) + '...' : currentDesktopProduct.description }}</p>
                  </div>
                  
                  <div class="action-area">
                    <button class="action-button" @click="seeMore(currentDesktopProduct)">
                      <span class="button-text">VOIR PLUS</span>
                      <span class="button-icon">→</span>
                    </button>
                  </div>
                </div>
              </transition>
              
              <div class="product-thumbnails">
                <div class="thumbnails-header">
                  <h5>Autres produits</h5>
                  <div class="navigation-controls">
                    <button class="nav-button" @click="changeDesktopProduct(-1)">
                      <span class="nav-icon">&lt;</span>
                    </button>
                    <button class="nav-button" @click="changeDesktopProduct(1)">
                      <span class="nav-icon">&gt;</span>
                    </button>
                  </div>
                </div>
                
                <transition-group 
                  name="thumbnail-slide" 
                  tag="div" 
                  class="thumbnails-carousel"
                >
                <div 
                    v-for="(product, index) in visibleThumbnails" 
                    :key="`thumb-${product.id}`" 
                    class="thumbnail-item"
                    :class="{ active: thumbnailStartIdx + index === currentDesktopIndex }"
                    @click="setCurrentDesktopProduct(thumbnailStartIdx + index)">
                    <div class="thumb-image-container">
                      <img :src="product.image_url || product.image" :alt="product.name" style="object-fit: fill;">
                    </div>
                    <div class="thumb-info">
                      <div class="thumb-title">{{ product.name }}</div>
                      <div class="thumb-price">{{ formatPrice(product.price) }}</div>
                    </div>
                  </div>
                </transition-group>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  import { ref, onMounted, computed, onBeforeUnmount, watch } from "vue";
  
  export default {
    props: {
      products: {
        type: Array,
        required: true,
        default: () => []
      },
      statusMap: {
        type: Object,
        default: () => ({
          'new_arrival': 'NOUVEAU',
          'best_seller': 'MEILLEURE VENTE',
          'featured': 'EN VEDETTE',
          'on_sale': 'SOLDES'
        })
      }
    },
    
    setup(props, { emit }) {
      // Références pour la version mobile
      const sliderMobile = ref(null);
      const sliderListMobile = ref(null);
      const thumbnailMobile = ref(null);
      
      // État pour la version desktop
      const currentDesktopIndex = ref(0);
      const isMobileOrTablet = ref(true);
      const thumbnailStartIdx = ref(0);
      const maxVisibleThumbnails = 3; // Nombre maximum de miniatures visibles
      const isTransitioning = ref(false); // État pour suivre les transitions
      
      // Détermine le produit actuel pour la version desktop
      const currentDesktopProduct = computed(() => {
        return props.products[currentDesktopIndex.value] || {};
      });
      
      const visibleThumbnails = computed(() => {
        if (!props.products.length) return [];
        
        // Calculer l'index de départ en fonction de l'index actuel
        let start = currentDesktopIndex.value;
        // S'assurer que les miniatures visibles incluent toujours le produit actuel
        // et montrent jusqu'à maxVisibleThumbnails éléments
        start = Math.max(0, Math.min(start, props.products.length - maxVisibleThumbnails));
        thumbnailStartIdx.value = start; // Mettre à jour l'index de départ
        
        return props.products.slice(start, start + maxVisibleThumbnails);
        });

        // Remplacer la méthode changeDesktopProduct par celle-ci
        const changeDesktopProduct = (direction) => {
        if (isTransitioning.value) return;
        
        isTransitioning.value = true;
        
        let newIndex = currentDesktopIndex.value + direction;
        
        // Gestion circulaire des indices
        if (newIndex < 0) {
            newIndex = props.products.length - 1;
        } else if (newIndex >= props.products.length) {
            newIndex = 0;
        }
        
        // Mettre à jour l'index courant
        currentDesktopIndex.value = newIndex;
        
        // Ajuster l'index de départ des miniatures pour que l'élément actif soit visible
        if (newIndex < thumbnailStartIdx.value || 
            newIndex >= thumbnailStartIdx.value + maxVisibleThumbnails) {
            // Si l'élément actif n'est pas dans la vue, ajuster l'index de départ
            if (direction > 0) {
            thumbnailStartIdx.value = Math.min(newIndex, props.products.length - maxVisibleThumbnails);
            } else {
            thumbnailStartIdx.value = Math.max(0, newIndex - maxVisibleThumbnails + 1);
            }
        }
        
        setTimeout(() => {
            isTransitioning.value = false;
        }, 500);
        };

        // Remplacer la méthode setCurrentDesktopProduct par celle-ci
        const setCurrentDesktopProduct = (index) => {
        if (isTransitioning.value || index === currentDesktopIndex.value) return;
        
        isTransitioning.value = true;
        
        // Calculer la direction pour l'animation
        const direction = index > currentDesktopIndex.value ? 1 : -1;
        
        // Mettre à jour l'index courant
        currentDesktopIndex.value = index;
        
        // Ajuster l'index de départ des miniatures si nécessaire
        if (index < thumbnailStartIdx.value || 
            index >= thumbnailStartIdx.value + maxVisibleThumbnails) {
            if (direction > 0) {
            thumbnailStartIdx.value = Math.min(index, props.products.length - maxVisibleThumbnails);
            } else {
            thumbnailStartIdx.value = Math.max(0, index);
            }
        }
        
        setTimeout(() => {
            isTransitioning.value = false;
        }, 500);
        };
      
      // Méthodes communes
      const getStatusLabel = (status) => {
        return props.statusMap[status] || status;
      };
      
      const formatPrice = (price) => {
        return new Intl.NumberFormat('fr-FR', { 
          style: 'currency', 
          currency: 'XOF' 
        }).format(parseFloat(price));
      };
      
      const seeMore = (product) => {
        window.location.href = 'product/detail/' + product.slug;
      };
      
      // Fonctionnalité pour la version mobile
      const moveSlider = (direction, version) => {
        if (version === 'mobile') {
          if (!sliderMobile.value || !sliderListMobile.value || !thumbnailMobile.value) return;
          
          let sliderItems = sliderListMobile.value.children;
          let thumbnailItems = thumbnailMobile.value.children;
          
          if (direction === "next") {
            sliderListMobile.value.appendChild(sliderItems[0]);
            thumbnailMobile.value.appendChild(thumbnailItems[0]);
            sliderMobile.value.classList.add("next");
          } else {
            sliderListMobile.value.prepend(sliderItems[sliderItems.length - 1]);
            thumbnailMobile.value.prepend(thumbnailItems[thumbnailItems.length - 1]);
            sliderMobile.value.classList.add("prev");
          }
          
          sliderMobile.value.addEventListener(
            "animationend",
            () => {
              sliderMobile.value.classList.remove(direction);
            },
            { once: true }
          );
        }
      };
      
      // Fonction pour vérifier la taille de l'écran
      const checkScreenSize = () => {
        isMobileOrTablet.value = window.innerWidth < 992; // 992px est la limite standard pour les tablettes
      };
      
      onMounted(() => {
        // Vérifie la taille d'écran au chargement
        checkScreenSize();
        
        // Ajoute un écouteur d'événement pour le redimensionnement
        window.addEventListener('resize', checkScreenSize);
        
        // Pour la version mobile, s'assurer que le premier élément de la miniature passe à la fin
        if (thumbnailMobile.value && thumbnailMobile.value.children.length > 0) {
          thumbnailMobile.value.appendChild(thumbnailMobile.value.children[0]);
        }
      });
      
      onBeforeUnmount(() => {
        // Nettoie l'écouteur d'événement
        window.removeEventListener('resize', checkScreenSize);
      });
      
      return {
        // Références mobile
        sliderMobile,
        sliderListMobile,
        thumbnailMobile,
        moveSlider,
        
        // État et méthodes desktop
        currentDesktopIndex,
        currentDesktopProduct,
        changeDesktopProduct,
        setCurrentDesktopProduct,
        isMobileOrTablet,
        thumbnailStartIdx,
        visibleThumbnails,
        isTransitioning,
        
        // Méthodes communes
        getStatusLabel,
        formatPrice,
        seeMore
      };
    },
  };
  </script>
  
  <style scoped>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
  
  /* Styles communs */
  button {
    cursor: pointer;
  }
  
  /* ===== STYLES POUR MOBILE ET TABLETTE ===== */
  .slider.mobile-slider {
=======
    <div class="slider" ref="slider">
        <div class="list" ref="sliderList">
            <div class="item" v-for="(product, index) in products" :key="product.id">
                <img :src="product.image_url || product.image" :alt="product.name">
                <div class="content">
                    <div class="title fs-1 fs-lg-1">{{ product.name }}</div>
                    <div class="type fs-1 fs-lg-1">{{ getStatusLabel(product.product_status) }}</div>
                    <div class="description">
                        <p class="d-block mb-0 py-3 fs-5 rounded px-1" style="background-color: rgba(0, 0, 0, 0.4); width:fit-content;">{{ product.description.length > 65 ? product.description.substring(0, 100) + '...' : product.description }}</p>
                        <div class="price text-primary fw-bold">
                            {{ formatPrice(product.price) }}
                        </div>
                    </div>
                    <div class="buttons btn btn-secondary text-white">
                        <button @click="seeMore(product)">VOIR PLUS</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="thumbnail" ref="thumbnail">
            <div class="item" v-for="(product, index) in products" :key="product.id">
                <img :src="product.image_url || product.image" :alt="product.name">
            </div>
        </div>

        <div class="nextPrevArrows">
            <button class="prev bg-primary" @click="moveSlider('prev')"> &lt; </button>
            <button class="next bg-primary" @click="moveSlider('next')"> &gt; </button>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, defineProps } from "vue";

export default {
    props: {
        products: {
            type: Array,
            required: true,
            default: () => []
        },
        statusMap: {
            type: Object,
            default: () => ({
                'new_arrival': 'NOUVEAU',
                'best_seller': 'MEILLEURE VENTE',
                'featured': 'EN VEDETTE',
                'on_sale': 'SOLDES'
            })
        }
    },
    
    setup(props, { emit }) {
        const slider = ref(null);
        const sliderList = ref(null);
        const thumbnail = ref(null);

        const getStatusLabel = (status) => {
            const statusmap = props.statusMap;
            
            return statusmap[status] || status;
        };
        
        const formatPrice = (price) => {
            return new Intl.NumberFormat('fr-FR', { 
                style: 'currency', 
                currency: 'XOF' 
            }).format(parseFloat(price));
        };
        
        const seeMore = (product) => {
            window.location.href = 'product/detail/'+product.slug;
        };

        const moveSlider = (direction) => {
            if (!slider.value || !sliderList.value || !thumbnail.value) return;

            let sliderItems = sliderList.value.children;
            let thumbnailItems = thumbnail.value.children;

            if (direction === "next") {
                sliderList.value.appendChild(sliderItems[0]);
                thumbnail.value.appendChild(thumbnailItems[0]);
                slider.value.classList.add("next");
            } else {
                sliderList.value.prepend(sliderItems[sliderItems.length - 1]);
                thumbnail.value.prepend(thumbnailItems[thumbnailItems.length - 1]);
                slider.value.classList.add("prev");
            }

            slider.value.addEventListener(
                "animationend",
                () => {
                    slider.value.classList.remove(direction);
                },
                { once: true }
            );
        };

        onMounted(() => {
            // S'assurer que le premier élément de la miniature passe à la fin
            if (thumbnail.value && thumbnail.value.children.length > 0) {
                thumbnail.value.appendChild(thumbnail.value.children[0]);
            }
        });

        return {
            slider,
            sliderList,
            thumbnail,
            moveSlider,
            getStatusLabel,
            formatPrice,
            seeMore
        };
    },
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

/* slider section  */

.price{
    mix-blend-mode: difference;
}

.slider{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    height: 100vh;
    margin-top: -50px;
    width: 100%;
    overflow: hidden;
    position: relative;
<<<<<<< HEAD
  }
  
  .mobile-slider .list .item {
=======
}
.slider .list .item{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0 0 0 0;
<<<<<<< HEAD
  }
  
  .mobile-slider .list .item img {
    width: 100%;
    height: 100%;
    object-fit: fill;
  }
  
  .mobile-slider .list .item .content {
=======
}
.slider .list .item img{
    width: 100%;
    height: 100%;
    object-fit: fill;
}
.slider .list .item .content{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    position: absolute;
    top: 20%;
    width: 1140px;
    max-width: 80%;
    left: 50%;
    transform: translateX(-50%);
    padding-right: 30%;
    box-sizing: border-box;
    color: #fff;
    text-shadow: 0 5px 10px #0004;
<<<<<<< HEAD
  }
  
  .mobile-slider .list .item .content .title,
  .mobile-slider .list .item .content .type {
    font-size: 5em;
    font-weight: bold;
    line-height: 1.3em;
  }
  
  .mobile-slider .list .item .type {
    color: var(--bs-primary);
  }
  
  .mobile-slider .list .item .buttons {
=======
}

.slider .list .item .content .title,
.slider .list .item .content .type{
    font-size: 5em;
    font-weight: bold;
    line-height: 1.3em;
}
.slider .list .item .type{
    color: var(--bs-primary);
}
.slider .list .item .button{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    display: grid;
    grid-template-columns: repeat(2, 130px);
    grid-template-rows: 40px;
    gap: 5px;
    margin-top: 20px;
<<<<<<< HEAD
  }
  
  .mobile-slider .list .item .buttons button {
=======
}
.slider .list .item .button button{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    border: none;
    background-color: #eee;
    font-family: Poppins;
    font-weight: 500;
    cursor: pointer;
    transition: 0.4s;
    letter-spacing: 2px;
<<<<<<< HEAD
  }
  
  .mobile-slider .list .item .buttons button:hover {
    letter-spacing: 3px;
  }
  
  .mobile-slider .price {
    mix-blend-mode: difference;
  }
  
  /* Thumbnail Section pour mobile */
  .mobile-slider .thumbnail {
=======
}


.slider .list .item .button button:hover{
    letter-spacing: 3px;
}
.slider .list .item .button button:nth-child(2){
    background-color: transparent;
    border: 1px solid #fff;
    color: #eee;
}





/* Thumbnail Section  */
.thumbnail{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    position: absolute;
    bottom: 50px;
    left: 50%;
    width: max-content;
    z-index: 100;
    display: flex;
    gap: 20px;
<<<<<<< HEAD
  }
  
  .mobile-slider .thumbnail .item {
=======
}

.thumbnail .item{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 150px;
    height: 220px;
    flex-shrink: 0;
    position: relative;
<<<<<<< HEAD
  }
  
  .mobile-slider .thumbnail .item img {
=======
}

.thumbnail .item img{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 5px 0 15px rgba(0, 0, 0, 0.3);
<<<<<<< HEAD
  }
  
  /* nextPrevArrows Section pour mobile */
  .mobile-slider .nextPrevArrows {
=======
}


/* nextPrevArrows Section  */
.nextPrevArrows{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    position: absolute;
    top: 80%;
    right: 52%;
    z-index: 100;
    width: 300px;
    max-width: 30%;
    display: flex;
    gap: 10px;
    align-items: center;
<<<<<<< HEAD
  }
  
  .mobile-slider .nextPrevArrows button {
=======
}
.nextPrevArrows button{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #14ff72cb;
    border: none;
    color: #fff;
    font-family: monospace;
    font-weight: bold;
    transition: .5s;
<<<<<<< HEAD
  }
  
  .mobile-slider .nextPrevArrows button:hover {
    background-color: #fff;
    color: #000;
  }
  
  /* Animation pour mobile */
  .mobile-slider .list .item:nth-child(1) {
    z-index: 1;
  }
  
  /* Animation text in first item */
  .mobile-slider .list .item:nth-child(1) .content .title,
  .mobile-slider .list .item:nth-child(1) .content .type,
  .mobile-slider .list .item:nth-child(1) .content .description,
  .mobile-slider .list .item:nth-child(1) .content .buttons {
=======
    cursor: pointer;
}
.nextPrevArrows button:hover{
    background-color: #fff;
    color: #000;
}

/* Animation Part */
.slider .list .item:nth-child(1){
    z-index: 1;
}


/* animation text in first item */
.slider .list .item:nth-child(1) .content .title,
.slider .list .item:nth-child(1) .content .type,
.slider .list .item:nth-child(1) .content .description,
.slider .list .item:nth-child(1) .content .buttons
{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    transform: translateY(50px);
    filter: blur(20px);
    opacity: 0;
    animation: showContent .5s 1s linear 1 forwards;
<<<<<<< HEAD
  }
  
  @keyframes showContent {
    to {
      transform: translateY(0px);
      filter: blur(0px);
      opacity: 1;
    }
  }
  
  .mobile-slider .list .item:nth-child(1) .content .title {
    animation-delay: 0.4s !important;
  }
  
  .mobile-slider .list .item:nth-child(1) .content .type {
    animation-delay: 0.6s !important;
  }
  
  .mobile-slider .list .item:nth-child(1) .content .description {
    animation-delay: 0.8s !important;
  }
  
  .mobile-slider .list .item:nth-child(1) .content .buttons {
    animation-delay: 1s !important;
  }
  
  /* Animation pour les boutons next et prev sur mobile */
  .mobile-slider.next .list .item:nth-child(1) img {
=======
}
@keyframes showContent{
    to{
        transform: translateY(0px);
        filter: blur(0px);
        opacity: 1;
    }
}
.slider .list .item:nth-child(1) .content .title{
    animation-delay: 0.4s !important;
}
.slider .list .item:nth-child(1) .content .type{
    animation-delay: 0.6s !important;
}
.slider .list .item:nth-child(1) .content .description{
    animation-delay: 0.8s !important;
}
.slider .list .item:nth-child(1) .content .buttons{
    animation-delay: 1s !important;
}




/* Animation for next button click */
.slider.next .list .item:nth-child(1) img{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 150px;
    height: 220px;
    position: absolute;
    bottom: 50px;
    left: 50%;
    border-radius: 30px;
    animation: showImage .5s linear 1 forwards;
<<<<<<< HEAD
  }
  
  @keyframes showImage {
    to {
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border-radius: 0;
    }
  }
  
  .mobile-slider.next .thumbnail .item:nth-last-child(1) {
    overflow: hidden;
    animation: showThumbnail .5s linear 1 forwards;
  }
  
  .mobile-slider.prev .list .item img {
    z-index: 100;
  }
  
  @keyframes showThumbnail {
    from {
      width: 0;
      opacity: 0;
    }
  }
  
  .mobile-slider.next .thumbnail {
    animation: effectNext .5s linear 1 forwards;
  }
  
  @keyframes effectNext {
    from {
      transform: translateX(150px);
    }
  }
  
  /* Animation pour le clic sur prev */
  .mobile-slider.prev .list .item:nth-child(2) {
    z-index: 2;
  }
  
  .mobile-slider.prev .list .item:nth-child(2) img {
=======
}

@keyframes showImage{
    to{
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 0;
    }
}

.slider.next .thumbnail .item:nth-last-child(1){
    overflow: hidden;
    animation: showThumbnail .5s linear 1 forwards;
}
.slider.prev .list .item img{
    z-index: 100;
}


@keyframes showThumbnail{
    from{
        width: 0;
        opacity: 0;
    }
}


.slider.next .thumbnail{
    animation: effectNext .5s linear 1 forwards;
}

@keyframes effectNext{
    from{
        transform: translateX(150px);
    }
}



/* Animation for prev button click */
.slider.prev .list .item:nth-child(2){
    z-index: 2;
}

.slider.prev .list .item:nth-child(2) img{
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    animation: outFrame 0.5s linear 1 forwards;
    position: absolute;
    bottom: 0;
    left: 0;
<<<<<<< HEAD
  }
  
  @keyframes outFrame {
    to {
      width: 150px;
      height: 220px;
      bottom: 50px;
      left: 50%;
      border-radius: 20px;
    }
  }
  
  .mobile-slider.prev .thumbnail .item:nth-child(1) {
    overflow: hidden;
    opacity: 0;
    animation: showThumbnail .5s linear 1 forwards;
  }
  
  .mobile-slider.next .nextPrevArrows button,
  .mobile-slider.prev .nextPrevArrows button {
    pointer-events: none;
  }
  
  .mobile-slider.prev .list .item:nth-child(2) .content .title,
  .mobile-slider.prev .list .item:nth-child(2) .content .type,
  .mobile-slider.prev .list .item:nth-child(2) .content .description,
  .mobile-slider.prev .list .item:nth-child(2) .content .buttons {
    animation: contentOut 1.5s linear 1 forwards !important;
  }
  
  @keyframes contentOut {
    to {
      transform: translateY(-150px);
      filter: blur(20px);
      opacity: 0;
    }
  }
  
  /* Responsive mobile */
  @media screen and (max-width: 678px) {
    .mobile-slider .list .item .content {
      padding-right: 0;
    }
    
    .mobile-slider .list .item .content .title {
      font-size: 50px;
    }
  }
  
  /* ===== STYLES AMÉLIORÉS POUR DESKTOP ===== */
  .desktop-slider {
    height: 90vh;
    position: relative;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
  }
  
  .desktop-container {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    display: flex;
    height: 100vh;
  }
  
  /* Vue divisée pour design élégant */
  .split-view {
    display: flex;
    width: 100%;
    height: 100%;
  }
  
  /* Section de gauche avec image principale */
  .product-showcase {
    flex: 1;
    position: relative;
    background-color: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }
  
  .product-image-container {
    position: relative;
    width: 80%;
    height: 80%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .main-product-image {
    max-width: 90%;
    max-height: 90%;
    object-fit: fill;
    transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
  
  .product-showcase:hover .main-product-image {
    transform: scale(1.05);
  }
  
  .status-indicator {
    position: absolute;
    top: 40px;
    left: 40px;
    z-index: 10;
  }
  
  .status-indicator span {
    display: inline-block;
    background-color: var(--bs-primary);
    color: white;
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 1rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    animation: slideInLeft 0.5s ease-out;
  }
  
  @keyframes slideInLeft {
    0% { transform: translateX(-50px); opacity: 0; }
    100% { transform: translateX(0); opacity: 1; }
  }
  
  .navigation-dots {
    position: absolute;
    bottom: 40px;
    display: flex;
    justify-content: center;
    gap: 12px;
  }
  
  .dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(0, 0, 0, 0.2);
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .dot.active {
    background-color: var(--bs-primary);
    transform: scale(1.3);
  }
  
  .dot:hover {
    background-color: rgba(0, 0, 0, 0.4);
  }
  
  /* Section de droite avec informations du produit */
  .product-info {
    flex: 1;
    padding: 60px;
    display: flex;
    flex-direction: column;
    background-color: white;
    overflow-y: auto;
    position: relative;
  }
  
  .product-content {
    flex: 1;
    display: flex;
    flex-direction: column;
  }
  
  .product-header {
    margin-bottom: 10px;
  }
  
  .product-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    letter-spacing: -0.5px;
    color: #333;
    line-height: 1.1;
  }
  
  .price-tag {
    font-size: 1.0rem;
    font-weight: 700;
    color: var(--bs-primary);
  }
  
  .product-description {
    flex: 1;
    margin-bottom: 10px;
  }
  
  .product-description p {
    font-size: 0.9rem;
    line-height: 1.8;
    color: #666;
    margin-bottom: 0px;
  }
  
  .action-area {
    margin-bottom: 5px;
  }
  
  .action-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    background-color: var(--bs-primary);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 5px 10px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 2px;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
  }
  
  .button-text {
    position: relative;
    z-index: 2;
    transition: transform 0.3s ease;
  }
  
  .button-icon {
    position: relative;
    z-index: 2;
    font-size: 1.4rem;
    transition: transform 0.3s ease;
  }
  
  .action-button::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.2);
    transition: width 0.4s ease;
    z-index: 1;
  }
  
  .action-button:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.15);
  }
  
  .action-button:hover::after {
    width: 120%;
  }
  
  .action-button:hover .button-icon {
    transform: translateX(5px);
  }
  
  /* Section des miniatures */
  .product-thumbnails {
    margin-top: 20px;
  }
  
  .thumbnails-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }
  
  .thumbnails-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
  }
  
  .navigation-controls {
    display: flex;
    gap: 10px;
  }
  
  .nav-button {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f0f0f0;
    border: 1px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }
  
  .nav-icon {
    color: #666;
    font-size: 1.2rem;
    transition: transform 0.3s ease;
  }
  
  .nav-button:hover {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
  }
  
  .nav-button:hover .nav-icon {
    color: white;
  }
  
  .thumbnails-carousel {
    display: flex;
    gap: 20px;
    overflow-x: hidden;
  }
  
  .thumbnail-item {
    flex: 0 0 calc(33.333% - 14px);
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    position: relative;
  }
  
  .thumbnail-item::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 3px;
    background-color: var(--bs-primary);
    transition: width 0.3s ease;
  }
  
  .thumbnail-item.active::after,
  .thumbnail-item:hover::after {
    width: 100%;
  }
  
  .thumb-image-container {
    height: 140px;
    overflow: hidden;
  }
  
  .thumb-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  
  .thumbnail-item:hover .thumb-image-container img {
    transform: scale(1.1);
  }
  
  .thumb-info {
    padding: 15px;
    background-color: white;
  }
  
  .thumb-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 8px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #333;
  }
  
  .thumb-price {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--bs-primary);
  }
  
  .thumbnail-item.active {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }
  
  /* Animations et transitions pour un affichage fluide */
  .slide-fade-enter-active, .slide-fade-leave-active {
    transition: all 0.5s cubic-bezier(0.55, 0.085, 0.68, 0.53);
  }
  
  .slide-fade-enter-from, .slide-fade-leave-to {
    opacity: 0;
    transform: translateY(30px);
  }
  
  .fade-enter-active, .fade-leave-active {
    transition: opacity 0.5s ease;
  }
  
  .fade-enter-from, .fade-leave-to {
    opacity: 0;
  }
  
  .thumbnail-slide-enter-active, .thumbnail-slide-leave-active {
    transition: all 0.3s ease;
  }
  
  .thumbnail-slide-enter-from {
    opacity: 0;
    transform: translateX(30px);
  }
  
  .thumbnail-slide-leave-to {
    opacity: 0;
    transform: translateX(-30px);
  }
  
  .thumbnail-slide-move {
    transition: transform 0.5s ease;
  }
  
  /* Médias queries pour différentes tailles d'écran */
  @media (max-width: 1200px) {
    .product-showcase, .product-info {
      padding: 40px;
    }
    
    .product-title {
      font-size: 2rem;
    }
    
    .thumb-image-container {
      height: 120px;
    }
  }
  
  @media (max-width: 1024px) {
    .split-view {
      flex-direction: column;
    }
    
    .product-showcase, .product-info {
      flex: none;
      width: 100%;
    }
    
    .product-showcase {
      height: 50vh;
    }
    
    .product-info {
      height: auto;
      padding: 30px;
    }
    
    .product-content {
      padding-bottom: 20px;
    }
    
    .thumbnails-carousel {
      overflow-x: auto;
      padding-bottom: 15px;
    }
    
    .thumbnail-item {
      flex: 0 0 180px;
    }
  }
  
  /* Styles pour les écrans très larges */
  @media (min-width: 1600px) {
    .desktop-container {
      max-width: 1500px;
      margin: 0 auto;
    }
    
    .product-title {
      font-size: 3rem;
    }
    
    .product-description p {
      font-size: 1.25rem;
    }
    
    .thumb-image-container {
      height: 160px;
    }
  }
  </style>
=======
}
@keyframes outFrame{
    to{
        width: 150px;
        height: 220px;
        bottom: 50px;
        left: 50%;
        border-radius: 20px;
    }
}

.slider.prev .thumbnail .item:nth-child(1){
    overflow: hidden;
    opacity: 0;
    animation: showThumbnail .5s linear 1 forwards;
}
.slider.next .nextPrevArrows button,
.slider.prev .nextPrevArrows button{
    pointer-events: none;
}


.slider.prev .list .item:nth-child(2) .content .title,
.slider.prev .list .item:nth-child(2) .content .type,
.slider.prev .list .item:nth-child(2) .content .description,
.slider.prev .list .item:nth-child(2) .content .buttons
{
    animation: contentOut 1.5s linear 1 forwards!important;
}

@keyframes contentOut{
    to{
        transform: translateY(-150px);
        filter: blur(20px);
        opacity: 0;
    }
}
@media screen and (max-width: 678px) {
    .slider .list .item .content{
        padding-right: 0;
    }
    .slider .list .item .content .title{
        font-size: 50px;
    }
}
</style>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
