<template>
  <!-- Composant mobile qui utilise Flickity -->
  <div v-if="isMobile" class="carousel-container mobile">
    <div class="carousel">
      <div class="carousel-cell" v-for="(product, i) in products" :key="i">
        <div class="card">
          <div class="card__image">
            <img :src="product.image_url" alt="Product image">
            <div class="badge" v-if="product.active_promotion">
              <i class="fa fa-tag"></i>
            </div>
          </div>
          <div class="card__info">
            <h2 class="card__title">
              {{product.name}}
            </h2>
            <div class="card__desc">{{ product.description }}</div>
            <div class="card__price-container">
              <span class="card__reduced-price text-primary" v-if="product.reduce_price">
                {{ formatPrice(product.reduce_price) }} fcfa
              </span>
              <span v-if="product.active_promotion" class="card__price" :class="{ 'reduced': product.reduce_price }">
                {{ formatPrice(product.price) }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
      
    <!-- Indicateurs de pagination pour mobile -->
    <div class="carousel-indicators">
      <div 
        v-for="i in products.length" 
        :key="i-1" 
        class="carousel-indicator"
        :class="{ 'active bg-secondary': currentSlide === i-1 }"
        @click="goToSlide(i-1)"
      ></div>
    </div>
  </div>

  <!-- Composant desktop/tablette avec défilement mécanique élégant -->
  <div v-else class="desktop-carousel" :class="deviceClass">
    <button class="nav-button prev" @click="scrollLeft" :disabled="scrollPosition <= 0">
      <i class="fa fa-chevron-left"></i>
    </button>
    
    <div class="desktop-track-container" ref="trackContainer">
      <div class="desktop-track" ref="track" :style="{ transform: `translateX(-${scrollPosition}px)` }">
        <div 
          v-for="(product, index) in products" 
          :key="index" 
          class="product-slide"
        >
          <div class="product-card">
            <div class="product-image">
              <img :src="product.image_url" alt="Product image">
              <div class="promotion-tag" v-if="product.active_promotion">
                <i class="fa fa-tag"></i>
              </div>
            </div>
            <div class="product-details">
              <h3 class="product-title">{{ product.name }}</h3>
              <p class="product-description">{{ product.description }}</p>
              <div class="price-display">
                <span class="sale-price text-secondary" v-if="product.reduce_price">
                  {{ formatPrice(product.reduce_price) }} fcfa
                </span>
                <span v-if="product.active_promotion" class="regular-price" :class="{ 'strikethrough': product.reduce_price }">
                  {{ formatPrice(product.price) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <button class="nav-button next" @click="scrollRight" :disabled="scrollPosition >= maxScroll">
      <i class="fa fa-chevron-right"></i>
    </button>
    
    <!-- Points de navigation -->
    <div class="scroll-indicators">
      <div 
        v-for="(_, i) in Math.ceil(products.length / itemsPerPage)" 
        :key="i" 
        class="scroll-indicator"
        :class="{ 'active bg-secondary': isActiveIndicator(i) }"
        @click="scrollToPage(i)"
      ></div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref, computed, onBeforeUnmount, watch } from 'vue';
// Flickity touche `window` au chargement du module : on l'importe donc
// paresseusement, au montage, pour ne pas casser le rendu SSR.
import 'flickity/css/flickity.css';

let Flickity = null;

// Props pour accepter les produits
const props = defineProps({
  products: {
    type: Array,
    required: true,
    default: () => []
  }
});

// Variables pour la version mobile
let flkty = null;
const currentSlide = ref(0);

// Variables pour la version desktop/tablette
const deviceClass = ref('tablet');
const isMobile = ref(true);
const track = ref(null);
const trackContainer = ref(null);
const scrollPosition = ref(0);
const slideWidth = ref(0);
const scrollStep = ref(0);
const maxScroll = ref(0);

// Calculer le nombre d'éléments par page
const itemsPerPage = computed(() => {
  return deviceClass.value === 'desktop' ? 3 : 2; // 3 pour desktop, 2 pour tablette
});

// Fonctions pour la version mobile
const goToSlide = (index) => {
  if (flkty) {
    flkty.select(index);
  }
};

// Fonctions pour la version desktop/tablette avec défilement mécanique
const calculateDimensions = () => {
  if (track.value && trackContainer.value) {
    // Calculer la largeur totale du track
    const containerWidth = trackContainer.value.clientWidth;
    const trackWidth = track.value.scrollWidth;
    
    // Calculer la largeur d'une slide
    if (props.products.length > 0) {
      const itemsVisible = deviceClass.value === 'desktop' ? 3 : 2;
      slideWidth.value = containerWidth / itemsVisible;
      
      // Défiler d'un élément à la fois pour un effet plus fluide
      scrollStep.value = slideWidth.value;
      
      // Calculer le maximum de scroll possible
      maxScroll.value = Math.max(0, trackWidth - containerWidth);
    }
  }
};

const scrollLeft = () => {
  if (scrollPosition.value > 0) {
    scrollPosition.value = Math.max(0, scrollPosition.value - scrollStep.value);
  }
};

const scrollRight = () => {
  if (scrollPosition.value < maxScroll.value) {
    scrollPosition.value = Math.min(maxScroll.value, scrollPosition.value + scrollStep.value);
  }
};

const isActiveIndicator = (pageIndex) => {
  if (track.value && trackContainer.value) {
    const containerWidth = trackContainer.value.clientWidth;
    const slidesPerPage = deviceClass.value === 'desktop' ? 3 : 2;
    const currentPage = Math.floor(scrollPosition.value / (slideWidth.value * slidesPerPage));
    return currentPage === pageIndex;
  }
  return false;
};

const scrollToPage = (pageIndex) => {
  if (track.value && trackContainer.value) {
    const slidesPerPage = deviceClass.value === 'desktop' ? 3 : 2;
    scrollPosition.value = Math.min(maxScroll.value, pageIndex * slidesPerPage * slideWidth.value);
  }
};

// Formatter le prix
const formatPrice = (price) => {
  return typeof price === 'number' 
    ? new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(price)
    : price;
};

// Détecter la taille de l'écran et adapter le composant
const handleResize = () => {
  const width = window.innerWidth;
  
  // Déterminer le type d'appareil
  if (width >= 1200) {
    deviceClass.value = 'desktop';
    isMobile.value = false;
  } else if (width >= 768) {
    deviceClass.value = 'tablet';
    isMobile.value = false;
  } else {
    deviceClass.value = 'mobile';
    isMobile.value = true;
  }
  
  // Réinitialiser le scroll position
  scrollPosition.value = 0;
  
  // Si on est sur mobile, initialiser Flickity, sinon le détruire
  if (isMobile.value) {
    initFlickity();
  } else {
    if (flkty) {
      flkty.destroy();
      flkty = null;
    }
    // Recalculer les dimensions pour le défilement desktop/tablette
    setTimeout(calculateDimensions, 100);
  }
};

// Initialiser Flickity pour la version mobile
const initFlickity = async () => {
  if (!Flickity) {
    Flickity = (await import('flickity')).default;
  }

  // Attendre que le DOM soit prêt
  setTimeout(() => {
    if (flkty) {
      flkty.destroy();
    }
    
    const elem = document.querySelector('.carousel');
    if (!elem) return;
    
    const options = {
      imagesLoaded: true,
      wrapAround: false,
      pageDots: false,
      prevNextButtons: true,
      contain: true,
      cellAlign: 'center',
      adaptiveHeight: true
    };
    
    flkty = new Flickity(elem, options);
    
    // Effet parallaxe sur les images
    const imgs = document.querySelectorAll(".card__image img");
    const docStyle = document.documentElement.style;
    const transformProp = typeof docStyle.transform === 'string' ? 'transform' : 'WebkitTransform';
    
    flkty.on('scroll', function() {
      flkty.slides.forEach(function(slide, i) {
        if (imgs[i]) {
          const img = imgs[i];
          const x = (slide.target + flkty.x) * -1/3;
          img.style[transformProp] = `translateX(${x}px) scale(1.3)`;
        }
      });
    });
    
    // Mise à jour de l'indicateur actif
    flkty.on('change', function(index) {
      currentSlide.value = index;
    });
  }, 100);
};

// Observer les changements de produits pour recalculer les dimensions
watch(() => props.products, () => {
  if (!isMobile.value) {
    setTimeout(calculateDimensions, 100);
  }
}, { deep: true });

onMounted(() => {
  handleResize();
  window.addEventListener('resize', handleResize);
  
  // Calculer les dimensions initiales après montage du composant
  if (!isMobile.value) {
    setTimeout(calculateDimensions, 100);
  }
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', handleResize);
  if (flkty) {
    flkty.destroy();
  }
});
</script>

<style scoped>
/* ------ STYLES COMMUNS ------ */
img {
  max-width: 100%;
}

/* ------ STYLES POUR MOBILE (FLICKITY) ------ */
.carousel-container {
  width: 100%;
  max-width: 100%;
  margin: 0 auto;
  position: relative;
}

.carousel {
  width: 100%;
  overflow: hidden;
}

.carousel-cell {
  width: 100%;
  padding: 15px;
  display: flex;
  justify-content: center;
}

.carousel-indicators {
  display: flex;
  justify-content: center;
  margin-top: 15px;
  gap: 10px;
}

.carousel-indicator {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background-color: #ddd;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.carousel-indicator.active {
  background-color: #666;
  transform: scale(1.2);
}

.card {
  background-color: white;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
  width: 100%;
  max-width: 300px;
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card__image {
  overflow: hidden;
  position: relative;
  height: 200px;
}

.card__image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scale(1.2);
  object-position: center;
}

.card__image .badge {
  position: absolute;
  left: 0;
  top: 0;
  right: 0;
  bottom: 0;
  margin: auto;
  background-color: #ff5722;
  color: white;
  padding: 10px;
  border-radius: 10px;
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
}

.card__info {
  padding: 20px;
}

.card__title {
  font-weight: 400;
  margin-top: 0;
  line-height: 1;
  font-size: 1.5rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card__desc {
  opacity: 0.7;
  margin: 8px 0 12px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card__price-container {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 10px;
}

.card__price {
  font-size: 1.2rem;
  font-weight: 600;
}

.card__price.reduced {
  text-decoration: line-through;
  opacity: 0.5;
  font-size: 1rem;
  font-weight: normal;
}

.card__reduced-price {
  font-size: 1.2rem;
  font-weight: 600;
  color: #ff5722;
}

/* ------ STYLES POUR LE CAROUSEL DESKTOP/TABLETTE ------ */
.desktop-carousel {
  width: 100%;
  position: relative;
  display: flex;
  flex-direction: column;
  padding: 20px 0;
}

.desktop-track-container {
  width: 100%;
  overflow: hidden;
  position: relative;
}

.desktop-track {
  display: flex;
  transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
  will-change: transform;
}

.product-slide {
  flex: 0 0 auto;
  padding: 15px;
  box-sizing: border-box;
  transition: opacity 0.3s ease;
}

.tablet .product-slide {
  width: 50%;
}

.desktop .product-slide {
  width: 33.333%;
}

.nav-button {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 10;
  background-color: white;
  border: none;
  border-radius: 50%;
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  color: #333;
  cursor: pointer;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: all 0.2s ease;
}

.nav-button.prev {
  left: 10px;
}

.nav-button.next {
  right: 10px;
}

.nav-button:hover {
  background-color: #f8f8f8;
  transform: translateY(-50%) scale(1.05);
}

.nav-button:disabled {
  opacity: 0.4;
  cursor: not-allowed;
  transform: translateY(-50%) scale(1);
}

/* Styles des cartes de produit pour desktop/tablette */
.product-card {
  background-color: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 16px rgba(0,0,0,0.08);
  height: 100%;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.12);
}

.product-image {
  position: relative;
  height: 220px;
  overflow: hidden;
}

.product-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
  transform: scale(1.05);
}

.promotion-tag {
  position: absolute;
  top: 15px;
  right: 15px;
  background-color: #ff5722;
  color: white;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  box-shadow: 0 3px 8px rgba(255, 87, 34, 0.3);
}

.product-details {
  padding: 20px;
}

.product-title {
  font-size: 18px;
  font-weight: 600;
  margin: 0 0 8px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-description {
  font-size: 14px;
  color: #666;
  margin: 0 0 15px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
  line-height: 1.4;
  height: 40px;
}

.price-display {
  display: flex;
  align-items: center;
  gap: 12px;
}

.sale-price {
  font-size: 18px;
  font-weight: 700;
  color: #ff5722;
}

.regular-price {
  font-size: 16px;
  font-weight: 500;
  color: #333;
}

.regular-price.strikethrough {
  text-decoration: line-through;
  color: #999;
  font-size: 14px;
}

/* Indicateurs de défilement */
.scroll-indicators {
  display: flex;
  justify-content: center;
  margin-top: 25px;
  gap: 8px;
}

.scroll-indicator {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background-color: #ddd;
  transition: transform 0.3s ease, background-color 0.3s ease;
  cursor: pointer;
}

.scroll-indicator.active {
  background-color: #ff5722;
  transform: scale(1.2);
}

/* Responsive adjustments */
@media (min-width: 768px) {
  .desktop-carousel {
    padding: 0 20px;
    margin: 20px 0;
  }
  
  .nav-button.prev {
    left: -5px;
  }
  
  .nav-button.next {
    right: -5px;
  }
}

@media (min-width: 1200px) {
  .desktop-carousel {
    padding: 0 30px;
    margin: 30px 0;
  }
  
  .nav-button.prev {
    left: -10px;
  }
  
  .nav-button.next {
    right: -10px;
  }
}
</style>