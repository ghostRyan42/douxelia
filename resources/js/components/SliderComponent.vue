<template>
    <div class="wrapper px-2">
        <div class="container d-none d-md-flex w-100 justify-content-center">
            <template v-for="(product, index) in products" :key="index">
                <input type="radio" name="slide" :id="'c' + (index + 1)" :checked="index === 0">
                <label :for="'c' + (index + 1)" class="card" :class="'card-' + (index + 1)">
                    <div @click="seeMore(product)" class="row d-flex justify-content-start">
                        <div class="icon">{{ index + 1 }}</div>
                        <div class="description px-0 text-white my-1 mx-1 d-flex justify-content-start text-truncate">
                            <div class="mx-2 rounded" style="background-color: rgba(0, 0, 0, 0.4); width:fit-content;">
                                <h4>{{ product.name }}</h4>
                                <p class="px-4">{{ product.description.length >= 50 ? product.description.substring(0, 50) + '...'  : product.description }}</p>
                            </div>
                        </div>
                    </div>
                </label>
            </template>
        </div>
    </div>

    <div class="mobile-carousel d-block d-sm-none">
        <div class="slides-container">
            <template v-for="(product, index) in products" :key="index">
                <div @click="goToSlide()" class="slide" :id="'slide' + (index + 1)">
<<<<<<< HEAD
                    <div class="slide-number-top">{{ index + 1 }}</div>
                    <div @click="seeMore(product)" class="slide-info-compact">
                        <h3>{{ product.name }}</h3>
                        <p>{{ product.description.length >= 50 ? product.description.substring(0, 50) + '...' : product.description }}</p>
=======
                    <div class="slide-content">
                        <div class="slide-number">{{ index + 1 }}</div>
                        <div @click="seeMore(product)" class="slide-info">
                            <h3>{{ product.name }}</h3>
                            <p>{{ product.description }}</p>
                        </div>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                    </div>
                </div>
            </template>
        </div>
        
        <div class="navigation">
            <div class="nav-btn prev-btn">&#10094;</div>
            <div class="indicators">
                <span v-for="(_, index) in products" :key="index" class="indicator" :class="{ active: index === 0 }" :data-slide="index"></span>
            </div>
            <div class="nav-btn next-btn">&#10095;</div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ProductSlider',
    props: {
        products: {
            type: Array,
            required: true,
            validator: function(value) {
                return value.length === 4 && value.every(product => 
                    product.hasOwnProperty('image_url') && 
                    product.hasOwnProperty('name') && 
                    product.hasOwnProperty('description')
                );
            }
        }
    },
    mounted() {
        this.$nextTick(() => {
            this.applyBackgroundImages();
            this.initSlider();
            const cardLabels = document.querySelectorAll('.card');

            cardLabels.forEach(label => {
                label.addEventListener('mouseenter', () => {
                    const inputId = label.getAttribute('for');
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.checked = true;
                    }
                });
            });
        });
    },
    methods: {
        applyBackgroundImages() {
            // Appliquer les images de fond pour les cartes du desktop slider
            this.products.forEach((product, index) => {
                const cardElements = document.querySelectorAll(`.card-${index + 1}`);
                cardElements.forEach(el => {
                    el.style.backgroundImage = `url(${product.image_url})`;
                });
                
                // Appliquer les images de fond pour les slides du mobile carousel
                const slideElement = document.getElementById(`slide${index + 1}`);
                if (slideElement) {
                    slideElement.style.backgroundImage = `url(${product.image_url})`;
                }
            });
        },
        seeMore(product) {
            window.location.href = 'product/detail/'+product.slug;
            
        },
        initSlider() {
            const slidesContainer = document.querySelector('.slides-container');
            const slides = document.querySelectorAll('.slide');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const indicators = document.querySelectorAll('.indicator');
            
            let currentIndex = 0;
            const totalSlides = slides.length;
            
            // Gestion des erreurs de chargement d'images
            slides.forEach(slide => {
                const bgImage = getComputedStyle(slide).backgroundImage;
                if (bgImage.includes('url')) {
                    const img = new Image();
                    const imgUrl = bgImage.slice(5, -2).replace(/"/g, "");
                    img.src = imgUrl;
                    
                    img.onerror = () => {
                        slide.classList.add('image-error');
                        console.warn(`Couldn't load image: ${imgUrl}`);
                    };
                }
            });
            
            // Afficher uniquement sur mobile ou desktop selon la taille de l'écran
            const checkViewport = () => {
                const mobileCarousel = document.querySelector('.mobile-carousel');
                const desktopSlider = document.querySelector('.wrapper');
                
                if (window.innerWidth <= 768) {
                    if (desktopSlider) desktopSlider.style.display = 'none';
                    if (mobileCarousel) mobileCarousel.style.display = 'block';
                } else {
                    if (desktopSlider) desktopSlider.style.display = 'flex';
                    if (mobileCarousel) mobileCarousel.style.display = 'none';
                }
            };
            
            // Initialisation de l'affichage responsive
            // checkViewport();
            window.addEventListener('resize', checkViewport);
            
            // Navigation
            const goToSlide = (index) => {
                if (index < 0) index = totalSlides - 1;
                if (index >= totalSlides) index = 0;
                
                currentIndex = index;
                slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
                
                // Mise à jour des indicateurs
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === currentIndex);
                });
            };
            
            // Écouteurs d'événements
            if (prevBtn) {
                prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
            }
            
            if (nextBtn) {
                nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));
            }
            
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => goToSlide(index));
            });
            
            // Gestion du swipe sur mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            if (slidesContainer) {
                slidesContainer.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                });
                
                slidesContainer.addEventListener('touchend', (e) => {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                });
            }
            
            
            const handleSwipe = () => {
                const swipeThreshold = 50;
                if (touchEndX < touchStartX - swipeThreshold) {
                    // Swipe gauche (suivant)
                    goToSlide(currentIndex + 1);
                } else if (touchEndX > touchStartX + swipeThreshold) {
                    // Swipe droite (précédent)
                    goToSlide(currentIndex - 1);
                }
            };
            
            // Défilement automatique
            let interval = setInterval(() => {
                goToSlide(currentIndex + 1);
            }, 5000);
            
            if (slidesContainer) {
                slidesContainer.addEventListener('mouseenter', () => {
                    clearInterval(interval);
                });
                
                slidesContainer.addEventListener('mouseleave', () => {
                    interval = setInterval(() => {
                        goToSlide(currentIndex + 1);
                    }, 5000);
                });
            }
        }
    }
}
</script>

<style scoped>
.wrapper {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    height: 400px;
    display: flex;
    flex-wrap: nowrap;
    justify-content: start;
}

.card {
    width: 80px;
    border-radius: .75rem;
    background-size: 600px 100%;
    background-position: center; /* Centrer l'image */
    cursor: pointer;
    overflow: hidden;
    border-radius: 2rem;
    margin: 0 10px;
    display: flex;
    align-items: flex-end;
    transition: .6s cubic-bezier(.28,-0.03,0,.99);
    box-shadow: 0px 10px 30px -5px rgba(0,0,0,0.8);
    background-repeat: no-repeat;
    transition: all .3s ease;
}

input:checked + label {
    width: 600px;
    background-size: 600px 100%; 
}

.card > .row {
    color: white;
    display: flex;
    flex-wrap: nowrap;
    margin-top: auto;
}

.card > .row > .icon {
    background: #223;
    color: white;
    border-radius: 100%;
    width: 50px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 15px;
}

.card > .row > .description {
    display: flex;
    justify-content: center;
    flex-direction: column;
    overflow: hidden;
    height: 80px;
    width: 520px;
    opacity: 0;
    transform: translateY(30px);
    transition-delay: .3s;
    transition: all .3s ease;
    margin-right: auto;
}

.description p {
    padding-top: 5px;
}

.description h4 {
    transition: all .1s ease;
}

.description h4:hover {
    font-weight: bold;
}

.description h4 {
    text-transform: uppercase;
}

input {
    display: none;
}

input:checked + label {
    width: 600px;
}

input:checked + label .description {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

.mobile-carousel {
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    position: relative;
    padding: 0;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.slides-container {
    display: flex;
    width: 100%;
    height: 100%;
    transition: transform 0.4s ease;
}

.slide {
    min-width: 100%;
    height: 250px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    background-size: cover;
    background-position: center;
    position: relative;
}

/* Fallback en cas de problème de chargement des images */
#slide1.image-error { background-color: #3498db; }
#slide2.image-error { background-color: #e74c3c; }
#slide3.image-error { background-color: #2ecc71; }
#slide4.image-error { background-color: #9b59b6; }

<<<<<<< HEAD
/* Nouveau style pour le numéro en haut */
.slide-number-top {
    position: absolute;
    top: 15px;
    left: 15px;
=======
.slide-content {
    width: 90%;
    display: flex;
    align-items: center;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 10px;
    padding: 15px;
    color: white;
    margin-bottom: 50px;
    backdrop-filter: blur(3px);
}

.slide-number {
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #fff;
    color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
<<<<<<< HEAD
    font-size: 18px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

/* Nouveau style compact pour la description */
.slide-info-compact {
    position: absolute;
    bottom: 65px;
    right: 15px;
    width: auto;
    max-width: 65%;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 8px;
    padding: 10px 15px;
    color: white;
    backdrop-filter: blur(2px);
    transition: all 0.3s ease;
}

.slide-info-compact h3 {
    margin: 0 0 3px 0;
    font-size: 16px;
    text-transform: uppercase;
    font-weight: bold;
}

.slide-info-compact p {
    margin: 0;
    font-size: 12px;
    opacity: 0.9;
    line-height: 1.3;
=======
    margin-right: 15px;
    font-size: 18px;
}

.slide-info {
    flex: 1;
}

.slide-info h3 {
    margin: 0 0 5px 0;
    font-size: 18px;
}

.slide-info p {
    margin: 0;
    font-size: 14px;
    opacity: 0.9;
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
}

.navigation {
    position: absolute;
    bottom: 10px;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px 0;
}

.nav-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.7);
    color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    margin: 0 10px;
    font-weight: bold;
    font-size: 18px;
    user-select: none;
    transition: background 0.3s;
}

.nav-btn:hover {
    background: rgba(255, 255, 255, 0.9);
}

.indicators {
    display: flex;
    justify-content: center;
    flex: 1;
}

.indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    margin: 0 4px;
    cursor: pointer;
    transition: background 0.3s;
}

.indicator.active {
    background: white;
}
<<<<<<< HEAD

/* Ajouts spécifiques pour tablette */
@media (min-width: 768px) and (max-width: 991px) {
  .container {
    height: 350px; /* Hauteur légèrement réduite pour les tablettes */
  }
  
  .card {
    width: 70px; /* Largeur initiale réduite */
    margin: 0 5px; /* Marges latérales réduites */
    display: flex;
    justify-content: flex-start;
  }
  
  input:checked + label {
    width: 450px; /* Largeur maximale adaptée aux tablettes */
  }

  .card > .row {
    width: 100%;
  }
  .card > .row > .description {
    width: 350px; /* Largeur de la description adaptée */
    padding-right: 30px;
  }
  
  .description p {
    font-size: 14px; /* Taille de texte légèrement réduite */
  }
  
  /* Assurer que la description est bien visible sur tablette */
  input:checked + label .description {
    opacity: 1 !important;
    transform: translateY(0) !important;
    display: block !important;
  }
  
  /* Ajuster la taille de l'icône numérotée */
  .card > .row > .icon {
    width: 40px;
    height: 40px;
    margin: 10px;
  }
}

/* Pour assurer la transition entre les affichages */
@media (min-width: 769px) and (max-width: 991px) {
  .wrapper {
    display: flex !important;
  }
  
  .mobile-carousel {
    display: none !important;
  }
}
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
</style>