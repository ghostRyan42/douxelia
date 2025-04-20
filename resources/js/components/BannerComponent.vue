<template>
  <section class="banner-area d-flex align-items-center justify-content-center py-0">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-start">
        <div class="col-lg-12">
          <div class="active-banner-slider">
            <div class="carousel-container " ref="carouselContainer">
              <div
                v-for="(product, index) in products"
                :key="product.id"
                class="carousel-slide"
                :class="{
                  'active': currentSlide === index,
                  'prev': previousSlide === index
                }"
              >
                <div class="row single-slide align-items-center d-flex">
                  <div class="col-lg-5 col-md-6">
                    <div class="banner-content">
                      <h3>{{ product.name }}</h3>
                      <p>{{ product.description.length > 150 ? product.description.substring(0, 150) + '...' : product.description }}</p>
                      <div class="price-tag">{{ formatPrice(product.price) }}</div>
                      <div class="product-status" v-if="product.product_status">
                        {{ getStatusLabel(product.product_status) }}
                      </div>
                      <div class="add-bag d-flex align-items-center">
                        <a class="add-btn d-none d-sm-block" :href="'/product/detail/' + product.slug">
                          <i class="fas fa-plus text-white"></i>
                        </a>
                        <span class="add-text d-none d-sm-block text-uppercase">Consulter</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-7">
                    <div class="banner-img d-flex align-items-center justify-content-center">
                      <a :href="'/product/detail/' + product.slug"><img :class="{'img-fluid': true, 'rounded bg-white p-2 border-secondary shadow-sm': !hasTransparency(product)}" 
                           :src="product.image_url || product.image" 
                           :alt="product.name"></a>
                    </div>
<<<<<<< HEAD
                    <div class="owl-nav d-none d-md-flex">
=======
                    <div class="owl-nav ">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                      <div class="owl-prev text-white p-2 px-3 rounded-circle" @click="prevSlide" style="background-color: gray; opacity: 1;">
                        <i class="fas fa-arrow-left"></i>
                      </div>
                      <div class="owl-next text-white p-2 px-3 rounded-circle" @click="nextSlide" style="background-color: gray; opacity: 1;">
                        <i class="fas fa-arrow-right"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="mobile-controls">
              <button class="mobile-control-button prev-button" @click="prevSlide">
                <i class="fas fa-chevron-left"></i>
              </button>
              <span class="slide-counter">{{ currentSlide + 1 }}/{{ products.length }}</span>
              <button class="mobile-control-button next-button" @click="nextSlide">
                <i class="fas fa-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
  import { ref, onMounted, onUnmounted, defineProps, defineEmits } from 'vue'

  // Define props
  const props = defineProps({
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
  })

  // Define emits
  const emit = defineEmits(['add-to-cart'])

  // State
  const currentSlide = ref(0)
  const carouselContainer = ref(null)
  const previousSlide = ref(null)
  const transparentImages = ref({})

  // Methods
  const nextSlide = () => {
    previousSlide.value = currentSlide.value
    currentSlide.value = (currentSlide.value + 1) % props.products.length
    resetAutoSlide()
  }

  const prevSlide = () => {
    previousSlide.value = currentSlide.value
    currentSlide.value = (currentSlide.value - 1 + props.products.length) % props.products.length
    resetAutoSlide()
  }

  const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', { 
      style: 'currency', 
      currency: 'XOF' 
    }).format(parseFloat(price))
  }

  const getStatusLabel = (status) => {
    return props.statusMap[status] || status;
  }

  const resetAutoSlide = () => {
    stopAutoSlide();
    startAutoSlide();
  };

  const addToCart = (product) => {
    window.location.href = 'product/detail/' + product.slug;
  }

  const hasTransparency = (product) => {
    const imageId = product.id;
    return transparentImages.value[imageId] === true;
  }

  const checkImageTransparency = () => {
    props.products.forEach(product => {
      const imageUrl = product.image_url || product.image;
      const imageId = product.id;
      
      // Set default to false (assume opaque)
      transparentImages.value[imageId] = false;
      
      if (!imageUrl) return;
      
      if (imageUrl.toLowerCase().endsWith('.png')) {
        const img = new Image();
        img.crossOrigin = "Anonymous";
        img.src = imageUrl;
        
        img.onload = () => {
          try {
            const canvas = document.createElement("canvas");
            canvas.width = img.width;
            canvas.height = img.height;
            const ctx = canvas.getContext("2d");
            
            ctx.drawImage(img, 0, 0);
            const imageData = ctx.getImageData(0, 0, img.width, img.height).data;
            
            for (let i = 3; i < imageData.length; i += 4) {
              if (imageData[i] < 255) {
                transparentImages.value[imageId] = true;
                break;
              }
            }
          } catch (e) {
            console.error("Error checking transparency", e);
          }
        };
      }
    });
  }

  // Touch events for mobile swipe
  let touchStartX = 0;
  let touchEndX = 0;
  
  const handleTouchStart = (e) => {
    touchStartX = e.changedTouches[0].screenX;
  };
  
  const handleTouchEnd = (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  };
  
  const handleSwipe = () => {
    const minSwipeDistance = 50;
    
    if (touchStartX - touchEndX > minSwipeDistance) {
      // Left swipe
      nextSlide();
    } else if (touchEndX - touchStartX > minSwipeDistance) {
      // Right swipe
      prevSlide();
    }
  };

  // Auto-slide functionality
  const autoSlideInterval = ref(null);

  const startAutoSlide = () => {
    autoSlideInterval.value = setInterval(nextSlide, 10000);
  };

  const stopAutoSlide = () => {
    if (autoSlideInterval.value) {
      clearInterval(autoSlideInterval.value);
    }
  };

  // Lifecycle hooks
  onMounted(() => {
    startAutoSlide();
    checkImageTransparency();
    
    // Add event listeners for touch
    if (carouselContainer.value) {
      carouselContainer.value.addEventListener('touchstart', handleTouchStart, false);
      carouselContainer.value.addEventListener('touchend', handleTouchEnd, false);
    }
  });

  onUnmounted(() => {
    stopAutoSlide();
    
    // Remove event listeners
    if (carouselContainer.value) {
      carouselContainer.value.removeEventListener('touchstart', handleTouchStart);
      carouselContainer.value.removeEventListener('touchend', handleTouchEnd);
    }
  });
</script>

<style scoped>

.carousel-indicators-container {
  position: absolute;
  bottom: -130px;
  left: 0;
  right: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  z-index: 10;
}

.carousel-indicator-icons {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-bottom: 15px;
}

.indicator-button {
  background: none;
  border: none;
  padding: 5px;
  cursor: pointer;
  color: rgba(0, 0, 0, 0.3);
  transition: color 0.3s ease, transform 0.2s ease;
}

.indicator-button.active {
  color: var(--bs-primary, #007bff);
  transform: scale(1.2);
}

.indicator-button:hover {
  color: rgba(0, 0, 0, 0.7);
}

.mobile-controls {
  display: none;
  align-items: center;
  justify-content: center;
  gap: 15px;
  margin-top: 10px;
}

.mobile-control-button {
  background: var(--bs-primary, #007bff);
  color: white;
  border: none;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.mobile-control-button:hover {
  background: var(--bs-primary-dark, #0069d9);
  transform: scale(1.05);
}

.slide-counter {
  font-size: 14px;
  font-weight: 500;
  color: #555;
}

@media (max-width: 992px) {
  .carousel-indicators-container {
    bottom: -110px;
  }
}

@media (max-width: 768px) {
  .carousel-indicators-container {
    bottom: -100px;
  }
  
  .mobile-controls {
    display: flex;
  }
  
  /* Cacher les contrôles originaux sur mobile */
  .owl-nav {
    display: none;
  }
}

@media (max-width: 576px) {
  .carousel-indicators-container {
    bottom: -90px;
  }
  
  .indicator-button {
    padding: 3px;
  }
  
  .mobile-control-button {
    width: 35px;
    height: 35px;
  }
}

  .carousel-container {
    position: relative;
    overflow: hidden;
  }
  
  .carousel-slide {
    display: none;
    width: 100%;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
  }
  
  .carousel-slide.active {
    display: block;
    opacity: 1;
  }
  
  .owl-nav {
    display: flex;
    height: 100%;
    justify-content: center;
    align-items: center;
  }
  
  @media (max-width: 1920px) {
    .banner-area .active-banner-slider .owl-nav {
      right: -115px;
    }
  }
  
  @media (max-width: 1680px) {
    .banner-area .active-banner-slider .owl-nav {
      right: 0px;
    }
  }

  @media (min-width: 768px) and (max-width: 991.98px) {
    /* Nouvelle disposition pour écrans moyens */
    .banner-area {
      height: auto;
      min-height: 500px;
    }
    
    /* Inversion de l'ordre: image à gauche, texte à droite */
    .row.single-slide {
      display: flex;
      flex-direction: row;
    }
    
    /* Configuration de la colonne d'image */
    .row.single-slide .col-lg-7 {
      order: 1;
      flex: 0 0 50%;
      max-width: 50%;
      padding-right: 0;
    }
    
    /* Configuration de la colonne de texte */
    .row.single-slide .col-lg-5.col-md-6 {
      order: 2;
      flex: 0 0 50%;
      max-width: 50%;
      padding-left: 0;
    }
    
    /* Ajustement du conteneur d'image */
    .banner-img {
      height: 450px;
      justify-content: center;
      padding: 15px;
    }
    
    .banner-img img {
      max-height: 400px;
      max-width: 90%;
    }
    
    /* Ajustement du contenu texte */
    .banner-content {
      padding: 20px 10px 20px 20px;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .banner-content h3 {
      font-size: 22px;
      margin-bottom: 10px;
    }
    
    .banner-content p {
      font-size: 13px;
      line-height: 1.4;
      margin-bottom: 10px;
      max-height: 150px;
      overflow-y: auto;
    }
    
    /* Repositionnement des boutons de navigation */
    .owl-nav {
      bottom: 20px;
      right: 20px;
    }
    
    /* Animations adaptées à la nouvelle disposition */
    .carousel-slide.active .banner-content h3 {
      animation: fadeInRight 0.8s ease-out forwards;
    }
    
    .carousel-slide.active .banner-content p {
      animation: fadeInRight 0.8s ease-out forwards;
      animation-delay: 0.2s;
    }
    
    .carousel-slide.active .price-tag {
      animation: fadeInRight 0.8s ease-out forwards;
      animation-delay: 0.3s;
    }
    
    .carousel-slide.active .product-status {
      animation: fadeInRight 0.8s ease-out forwards;
      animation-delay: 0.4s;
    }
    
    .carousel-slide.active .add-bag {
      animation: fadeInRight 0.8s ease-out forwards;
      animation-delay: 0.5s;
    }
    
    .carousel-slide.active .banner-img img {
      animation: fadeInLeft 1s ease-out forwards;
    }
    
    @keyframes fadeInRight {
      from {
        opacity: 0;
        transform: translateX(20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    @keyframes fadeInLeft {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
  }
  
  .owl-prev, .owl-next {
    background: linear-gradient(90deg, var(--bs-secondary, #6c757d) 0%, var(--bs-primary, #007bff) 100%);
    cursor: pointer;
    margin: 10px;
    opacity: 0.8;
    transition: opacity 0.3s ease;
    z-index: 10;
  }
  
  .owl-prev:hover, .owl-next:hover {
    opacity: 1;
  }

  /* Conserver le background de la banner area */
  .banner-area {
    background: url(assets/img/banner/banner-bg.jpg) center no-repeat;
    background-size: cover;
    position: relative;
    width: 100%;
    height: 80vh;
    padding-top: 0px;
  }

  /* Améliorations pour la responsivité */
  .d-flex {
    display: flex !important;
  }
  
  .banner-area .banner-content {
    padding-left: 10px;
  }
  
  .banner-content h3 {
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 15px;
  }
  
  .banner-area .banner-content p {
    margin: 0;
    line-height: 1.6;
  }
  
  .price-tag {
    font-size: 24px;
    font-weight: 600;
    color: var(--bs-primary, #007bff);
    margin: 10px 0;
  }
  
  .product-status {
    display: inline-block;
    background-color: var(--bs-secondary, #6c757d);
    color: white;
    font-size: 12px;
    padding: 5px 10px;
    border-radius: 15px;
    margin-bottom: 10px;
  }
  
  .add-bag {
    margin-top: 30px;
  }
  
  .add-bag .add-btn {
    background: linear-gradient(90deg, var(--bs-secondary, #6c757d) 0%, var(--bs-primary, #007bff) 100%);
    height: 50px;
    width: 50px;
    line-height: 52px;
    text-align: center;
    border-radius: 50%;
    box-shadow: 0 10px 20px rgba(0, 123, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .text-uppercase {
    text-transform: uppercase !important;
  }
  
  .add-bag .add-text {
    padding-left: 15px;
    font-size: 12px;
    font-weight: 500;
    color: #222222;
  }

  /* Image container styling */
  .banner-img {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .banner-img img {
    transition: transform 0.5s ease;
    max-width: 100%;
    max-height: 400px;
    object-fit: contain;
  }

  /* Conserver les animations originales mais les rendre plus fluides */
  @keyframes slideInRight {
    from {
      opacity: 0;
      transform: translateX(100%);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }
  
  @keyframes slideInLeft {
    from {
      opacity: 0;
      transform: translateX(-100%);
    }
    to {
      opacity: 1;
      transform: translateX(0);
    }
  }
  
  .carousel-slide.active {
    animation: fadeInUp 2s ease-out;
  }
  
  .carousel-slide.prev {
    animation: slideInLeft 0.8s ease-out;
  }
  
  @keyframes zoomIn {
    from {
      transform: scale(0.9);
      opacity: 0.7;
    }
    to {
      transform: scale(1);
      opacity: 1;
    }
  }
  
  .carousel-slide.active .banner-img img {
    animation: zoomIn 1s ease-out;
  }
  
  .banner-content h3,
  .banner-content p {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  
  .carousel-slide.active .banner-content h3 {
    animation: fadeInUp 0.8s ease-out forwards;
  }
  
  .carousel-slide.active .banner-content p {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.2s;
  }
  
  .carousel-slide.active .price-tag {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.3s;
  }
  
  .carousel-slide.active .product-status {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.4s;
  }
  
  .carousel-slide.active .add-bag {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.5s;
  }
  
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive improvements using Bootstrap classes */
  @media (max-width: 992px) {
    .banner-img {
      margin-top: 20px;
    }
    
    .banner-img img {
      max-height: 350px;
    }
    
    .owl-nav {
      bottom: -100px;
    }
  }
  
  @media (max-width: 768px) {
    .banner-img img {
      max-height: 300px;
    }
    
    .owl-nav {
      bottom: -80px;
      justify-content: center;
      right: 0;
      left: 0;
    }
    
    .banner-content {
      text-align: center;
    }
    
    .add-bag {
      justify-content: center;
    }
  }
  
  @media (max-width: 576px) {
    .banner-img img {
      max-height: 250px;
    }
    
    .banner-content h3 {
      font-size: 22px;
    }
    
    .price-tag {
      font-size: 20px;
    }
  }
</style>