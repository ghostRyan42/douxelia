<template>
  <section class="banner-area py-0">
    <div class="container">
      <div class="row fullscreen align-items-center justify-content-start">
        <div class="col-lg-12">
          <div class="active-banner-slider">
            <div class="carousel-container" ref="carouselContainer">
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
                      <h1>{{ product.name }}</h1>
                      <p>{{ product.description }}</p>
                      <div class="price-tag">{{ formatPrice(product.price) }}</div>
                      <div class="product-status" v-if="product.product_status">
                        {{ getStatusLabel(product.product_status) }}
                      </div>
                      <div class="add-bag d-flex align-items-center">
                        <a class="add-btn" href="#" @click.prevent="addToCart(product)">
                          <i class="fas fa-plus text-white"></i>
                        </a>
                        <span class="add-text text-uppercase">Consulter</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-7">
                    <div class="banner-img">
                      <img class="img-fluid" :src="product.image_url || product.image" :alt="product.name">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="owl-nav">
              <div class="owl-prev" @click="prevSlide">
                <img src="http://127.0.0.1:8000/karma-master/img/banner/prev.png" alt="Previous">
              </div>
              <div class="owl-next" @click="nextSlide">
                <img src="http://127.0.0.1:8000/karma-master/img/banner/next.png" alt="Next">
              </div>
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

  // Methods
  const nextSlide = () => {
    previousSlide.value = currentSlide.value
    currentSlide.value = (currentSlide.value + 1) % props.products.length
  }

  const prevSlide = () => {
    previousSlide.value = currentSlide.value
    currentSlide.value = (currentSlide.value - 1 + props.products.length) % props.products.length
  }

  const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', { 
      style: 'currency', 
      currency: 'EUR' 
    }).format(parseFloat(price))
  }

  const getStatusLabel = (status) => {
      const statusmap = props.statusMap;
      
      return statusmap[status] || status;
  };

  const addToCart = (product) => {
    window.location.href = 'product/detail/'+product.slug;
  }

  // Auto-slide functionality
  const autoSlideInterval = ref(null)

  const startAutoSlide = () => {
    autoSlideInterval.value = setInterval(nextSlide, 10000)
  }

  const stopAutoSlide = () => {
    if (autoSlideInterval.value) {
      clearInterval(autoSlideInterval.value)
    }
  }

  // Lifecycle hooks
  onMounted(() => {
    startAutoSlide()
  })

  onUnmounted(() => {
    stopAutoSlide()
  })
  </script>
  
  <style scoped>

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
    position: absolute;
    top: 0px;
    right: 0px;
    display: flex;
    justify-content: flex-end;
  }
  
  .owl-prev, .owl-next {
    cursor: pointer;
    margin: 10px;
    opacity: 0.5;
    transition: opacity 0.3s ease;
  }
  
  .owl-prev:hover, .owl-next:hover {
    opacity: 1;
  }

  *,:after,:before { 
    box-sizing: border-box;
} 

.container { 
    width: 100%; 
    padding-right: 15px; 
    padding-left: 15px; 
    margin-right: auto; 
    margin-left: auto;
} 

@media (min-width: 576px){ 
  .container { 
    max-width: 540px;
  } 
}     

@media (min-width: 768px){ 
  .container { 
    max-width: 720px;
  } 
}     

@media (min-width: 992px){ 
  .container { 
    max-width: 960px;
  } 
}     

@media (min-width: 1200px){ 
  .container { 
    max-width: 1140px;
  } 
}     

.container  { 
    display: -ms-flexbox; 
    display: flex; 
    -ms-flex-wrap: wrap; 
    flex-wrap: wrap; 
    -ms-flex-align: center; 
    align-items: center; 
    -ms-flex-pack: justify; 
    justify-content: space-between;
} 

@media (min-width: 992px){ 
  .container  { 
    -ms-flex-wrap: nowrap; 
    flex-wrap: nowrap;
  } 
}     

a { 
    color: #007bff; 
    text-decoration: none; 
    background-color: transparent; 
    -webkit-text-decoration-skip: objects;
} 

a { 
    text-decoration: none; 
    transition: all 0.3s ease-in-out;
} 

a:hover { 
    color: #0056b3; 
    text-decoration: underline;
} 

a:hover { 
    text-decoration: none; 
    outline: none;
} 

.navbar-brand:hover { 
    text-decoration: none;
} 

 .navbar-light .navbar-brand:hover { 
    color: rgba(0, 0, 0, .9);
} 

img { 
    vertical-align: middle; 
    border-style: none;
} 

.col-lg-12 { 
    position: relative; 
    width: 100%; 
    min-height: 1px; 
    padding-right: 15px; 
    padding-left: 15px;
} 

@media (min-width: 992px){ 
  .col-lg-12 { 
    -ms-flex: 0 0 100%; 
    flex: 0 0 100%; 
    max-width: 100%;
  } 
}     

.row { 
    display: -ms-flexbox; 
    display: flex; 
    -ms-flex-wrap: wrap; 
    flex-wrap: wrap; 
    margin-right: -15px; 
    margin-left: -15px;
} 

.justify-content-start { 
    -ms-flex-pack: start !important; 
    justify-content: flex-start !important;
} 

.align-items-center { 
    -ms-flex-align: center !important; 
    align-items: center !important;
} 

section { 
    display: block;
} 

.banner-area { 
    background: url(http://127.0.0.1:8000/assets/img/banner/banner-bg.jpg) center no-repeat; 
    background-size: cover; 
    position: relative;
    width: 100%;
    height: 80vh;
    padding-top: 0px;
} 



.banner-area .active-banner-slider .owl-nav  { 
    position: absolute; 
    right: 0; 
    bottom: -200px;
} 

@media (max-width: 1920px){ 
  .banner-area .active-banner-slider .owl-nav  { 
    right: -115px;
  } 
}     

@media (max-width: 1680px){ 
  .banner-area .active-banner-slider .owl-nav  { 
    right: 0px;
  } 
}     



.d-flex { 
    display: -ms-flexbox !important; 
    display: flex !important;
} 

.col-lg-5,.col-md-6 { 
    position: relative; 
    width: 100%; 
    min-height: 1px; 
    padding-right: 15px; 
    padding-left: 15px;
} 

@media (min-width: 768px){ 
  .col-md-6 { 
    -ms-flex: 0 0 50%; 
    flex: 0 0 50%; 
    max-width: 50%;
  } 
}     

@media (min-width: 992px){ 
  .col-lg-5 { 
    -ms-flex: 0 0 41.666667%; 
    flex: 0 0 41.666667%; 
    max-width: 41.666667%;
  } 
}     

.col-lg-7 { 
    position: relative; 
    width: 100%; 
    min-height: 1px; 
    padding-right: 15px; 
    padding-left: 15px;
} 

@media (min-width: 992px){ 
  .col-lg-7 { 
    -ms-flex: 0 0 58.333333%; 
    flex: 0 0 58.333333%; 
    max-width: 58.333333%;
  } 
}     

.col-lg-5 { 
    position: relative; 
    width: 100%; 
    min-height: 1px; 
    padding-right: 15px; 
    padding-left: 15px;
} 

.banner-area .banner-content  { 
    padding-left: 10px;
} 

h1 { 
    margin-top: 0; 
    margin-bottom: .5rem;
} 

h1 { 
    margin-bottom: .5rem; 
    font-family: inherit; 
    font-weight: 500; 
    line-height: 1.2; 
    color: inherit;
} 

h1 { 
    font-size: 2.5rem;
} 

h1 { 
    font-family: "Poppins", sans-serif; 
    color: #222222; 
    font-weight: 500; 
    line-height: 1.2 !important;
} 

h1 { 
    font-size: 36px;
} 

h1 { 
    line-height: 1.5em;
} 

.banner-area .banner-content h1  { 
    font-size: 60px; 
    line-height: 66px; 
    font-weight: 700; 
    margin-bottom: 30px;
} 

p { 
    margin-top: 0; 
    margin-bottom: 1rem;
} 

.banner-area .banner-content p  { 
    margin: 0;
} 

.add-bag { 
    margin-top: 30px;
} 


.add-bag .add-btn  { 
    background: -webkit-linear-gradient(90deg, var(--bs-secondary) 0%, var(--bs-primary) 100%); 
    background: -moz-linear-gradient(90deg, var(--bs-secondary) 0%, var(--bs-primary) 100%); 
    background: -o-linear-gradient(90deg, var(--bs-secondary) 0%, var(--bs-primary) 100%); 
    background: linear-gradient(90deg, var(--bs-secondary) 0%, var(--bs-primary) 100%);
} 

.add-bag .add-btn  { 
    height: 50px; 
    width: 50px; 
    line-height: 52px; 
    text-align: center; 
    border-radius: 50%; 
    box-shadow: 0 10px 20px rgba(var(--bs-primary-rgb), 0.2);
} 

.text-uppercase { 
    text-transform: uppercase !important;
} 

.add-bag .add-text  { 
    padding-left: 15px; 
    font-size: 12px; 
    font-family: "Poppins", sans-serif; 
    font-weight: 500; 
    color: #222222;
} 



.add-bag .add-btn span  { 
    -webkit-transform: rotate(45deg); 
    -moz-transform: rotate(45deg); 
    -ms-transform: rotate(45deg); 
    -o-transform: rotate(45deg); 
    transform: rotate(45deg); 
    display: inline-block; 
    color: #fff;
} 

.lnr-cross:before { 
    content: "\e870";
} 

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
  
  /* Optional: Add a subtle zoom effect */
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
  
  .banner-img img {
    transition: transform 0.5s ease;
  }
  
  .carousel-slide.active .banner-img img {
    animation: zoomIn 1s ease-out;
  }
  
  .banner-content h1,
  .banner-content p {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  
  .carousel-slide.active .banner-content h1 {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.3s;
  }
  
  .carousel-slide.active .banner-content p {
    animation: fadeInUp 0.8s ease-out forwards;
    animation-delay: 0.6s;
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

  </style>