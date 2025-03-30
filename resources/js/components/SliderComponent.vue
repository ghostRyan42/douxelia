<template>
    <div class="wrapper px-2">
        <div class="container w-100 d-flex justify-content-center">
            <input type="radio" name="slide" id="c1" checked>
            <label for="c1" class="card">
                <div class="row">
                    <div class="icon">1</div>
                    <div class="description">
                        <h4>Winter</h4>
                        <p>Winter has so much to offer -
                         creative activities</p>
                    </div>
                </div>
            </label>
            <input type="radio" name="slide" id="c2" >
            <label for="c2" class="card">
                <div class="row">
                    <div class="icon">2</div>
                    <div class="description">
                        <h4>Digital Technology</h4>
                        <p>Gets better every day -
                         stay tuned</p>
                    </div>
                </div>
            </label>
            <input type="radio" name="slide" id="c3" >
            <label for="c3" class="card">
                <div class="row">
                    <div class="icon">3</div>
                    <div class="description">
                        <h4>Globalization</h4>
                        <p>Help people all over the world</p>
                    </div>
                </div>
            </label>
            <input type="radio" name="slide" id="c4" >
            <label for="c4" class="card">
                <div class="row">
                    <div class="icon">4</div>
                    <div class="description">
                        <h4>New technologies</h4>
                        <p>Space engineering becomes
                         more and more advanced</p>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <div class="mobile-carousel">
        <div class="slides-container">
            <div class="slide" id="slide1">
                <div class="slide-content">
                    <div class="slide-number">1</div>
                    <div class="slide-info">
                        <h3>Winter</h3>
                        <p>Winter has so much to offer - creative activities</p>
                    </div>
                </div>
            </div>
            <div class="slide" id="slide2">
                <div class="slide-content">
                    <div class="slide-number">2</div>
                    <div class="slide-info">
                        <h3>Digital Technology</h3>
                        <p>Gets better every day - stay tuned</p>
                    </div>
                </div>
            </div>
            <div class="slide" id="slide3">
                <div class="slide-content">
                    <div class="slide-number">3</div>
                    <div class="slide-info">
                        <h3>Globalization</h3>
                        <p>Help people all over the world</p>
                    </div>
                </div>
            </div>
            <div class="slide" id="slide4">
                <div class="slide-content">
                    <div class="slide-number">4</div>
                    <div class="slide-info">
                        <h3>New technologies</h3>
                        <p>Space engineering becomes more and more advanced</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="navigation">
            <div class="nav-btn prev-btn">&#10094;</div>
            <div class="indicators">
                <span class="indicator active" data-slide="0"></span>
                <span class="indicator" data-slide="1"></span>
                <span class="indicator" data-slide="2"></span>
                <span class="indicator" data-slide="3"></span>
            </div>
            <div class="nav-btn next-btn">&#10095;</div>
        </div>
    </div>
</template>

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
    background-size: cover;
    cursor: pointer;
    overflow: hidden;
    border-radius: 2rem;
    margin: 0 10px;
    display: flex;
    align-items: flex-end;
    transition: .6s cubic-bezier(.28,-0.03,0,.99);
    box-shadow: 0px 10px 30px -5px rgba(0,0,0,0.8);
}

.card > .row {
    color: white;
    display: flex;
    flex-wrap: nowrap;
}

.card > .row > .icon {
    background: #223;
    color: white;
    border-radius: 50%;
    width: 50px;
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
}

.description p {
    color: #b0b0ba;
    padding-top: 5px;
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

.card[for="c1"] {
    background-image: url('assets/img/banner/img1.jpg');
}
.card[for="c2"] {
    background-image: url('assets/img/banner/img2.jpg');
}
.card[for="c3"] {
    background-image: url('assets/img/banner/img3.jpg');
}
.card[for="c4"] {
    background-image: url('assets/img/banner/img4.jpg');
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

/* Images de fond des slides - utilisez les mêmes chemins que dans votre slider original */
#slide1 {
    background-image: url('assets/img/banner/img1.jpg');
}
#slide2 {
    background-image: url('assets/img/banner/img2.jpg');
}
#slide3 {
    background-image: url('assets/img/banner/img3.jpg');
}
#slide4 {
    background-image: url('assets/img/banner/img4.jpg');
}

/* Fallback en cas de problème de chargement des images */
#slide1.image-error { background-color: #3498db; }
#slide2.image-error { background-color: #e74c3c; }
#slide3.image-error { background-color: #2ecc71; }
#slide4.image-error { background-color: #9b59b6; }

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
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #fff;
    color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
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
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
            const imgUrl = bgImage.slice(4, -1).replace(/"/g, "");
            img.src = imgUrl;
            
            img.onerror = () => {
                slide.classList.add('image-error');
                console.warn(`Couldn't load image: ${imgUrl}`);
            };
        }
    });
    
    // Afficher uniquement sur mobile
    function checkViewport() {
        const mobileCarousel = document.querySelector('.mobile-carousel');
        const desktopSlider = document.querySelector('.wrapper'); // sélecteur de votre slider original
        
        if (window.innerWidth <= 768) {
            if (desktopSlider) desktopSlider.style.display = 'none';
            if (mobileCarousel) mobileCarousel.style.display = 'block';
        } else {
            if (desktopSlider) desktopSlider.style.display = 'flex';
            if (mobileCarousel) mobileCarousel.style.display = 'none';
        }
    }
    
    // Initialisation
    checkViewport();
    window.addEventListener('resize', checkViewport);
    
    // Navigation
    function goToSlide(index) {
        if (index < 0) index = totalSlides - 1;
        if (index >= totalSlides) index = 0;
        
        currentIndex = index;
        slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        // Mise à jour des indicateurs
        indicators.forEach((indicator, i) => {
            indicator.classList.toggle('active', i === currentIndex);
        });
    }
    
    // Écouteurs d'événements
    prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
    nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));
    
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => goToSlide(index));
    });
    
    // Gestion du swipe sur mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    slidesContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    });
    
    slidesContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        if (touchEndX < touchStartX - swipeThreshold) {
            // Swipe gauche (suivant)
            goToSlide(currentIndex + 1);
        } else if (touchEndX > touchStartX + swipeThreshold) {
            // Swipe droite (précédent)
            goToSlide(currentIndex - 1);
        }
    }
    let interval = setInterval(() => {
        goToSlide(currentIndex + 1);
    }, 5000);
    
    slidesContainer.addEventListener('mouseenter', () => {
        clearInterval(interval);
    });
    
    slidesContainer.addEventListener('mouseleave', () => {
        interval = setInterval(() => {
            goToSlide(currentIndex + 1);
        }, 5000);
    });
    
});
</script>