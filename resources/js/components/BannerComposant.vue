<template>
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
    height: 100vh;
    margin-top: -50px;
    width: 100%;
    overflow: hidden;
    position: relative;
}
.slider .list .item{
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0 0 0 0;
}
.slider .list .item img{
    width: 100%;
    height: 100%;
    object-fit: fill;
}
.slider .list .item .content{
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
    display: grid;
    grid-template-columns: repeat(2, 130px);
    grid-template-rows: 40px;
    gap: 5px;
    margin-top: 20px;
}
.slider .list .item .button button{
    border: none;
    background-color: #eee;
    font-family: Poppins;
    font-weight: 500;
    cursor: pointer;
    transition: 0.4s;
    letter-spacing: 2px;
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
    position: absolute;
    bottom: 50px;
    left: 50%;
    width: max-content;
    z-index: 100;
    display: flex;
    gap: 20px;
}

.thumbnail .item{
    width: 150px;
    height: 220px;
    flex-shrink: 0;
    position: relative;
}

.thumbnail .item img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 5px 0 15px rgba(0, 0, 0, 0.3);
}


/* nextPrevArrows Section  */
.nextPrevArrows{
    position: absolute;
    top: 80%;
    right: 52%;
    z-index: 100;
    width: 300px;
    max-width: 30%;
    display: flex;
    gap: 10px;
    align-items: center;
}
.nextPrevArrows button{
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #14ff72cb;
    border: none;
    color: #fff;
    font-family: monospace;
    font-weight: bold;
    transition: .5s;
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
    transform: translateY(50px);
    filter: blur(20px);
    opacity: 0;
    animation: showContent .5s 1s linear 1 forwards;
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
    width: 150px;
    height: 220px;
    position: absolute;
    bottom: 50px;
    left: 50%;
    border-radius: 30px;
    animation: showImage .5s linear 1 forwards;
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
    animation: outFrame 0.5s linear 1 forwards;
    position: absolute;
    bottom: 0;
    left: 0;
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